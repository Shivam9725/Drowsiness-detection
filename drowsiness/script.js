let camera = null;

const video = document.getElementById("video");
const statusText = document.getElementById("status");

const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

let stream;
let alarm = new Audio("alarm.mp3.wav");

let isAlarmPlaying = false;
let faceMesh = null;
let counter = 0;

// Throttle alert saves – don't spam the server
let lastAlertSaved = 0;
const ALERT_COOLDOWN_MS = 10000; // save at most once every 10 seconds

// SESSION_USER_ID is injected by index.php
function saveAlertToDb() {
    const now = Date.now();
    if (now - lastAlertSaved < ALERT_COOLDOWN_MS) return;
    lastAlertSaved = now;

    fetch('save_alert.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: SESSION_USER_ID })
    }).catch(err => console.warn('Alert save failed:', err));
}

async function startCamera() {
    statusText.innerText = "Starting Camera...";

    stream = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = stream;

    video.onloadedmetadata = () => {
        detect();
    };
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }

    if (camera) {
        camera.stop();
        camera = null;
    }

    statusText.innerHTML = "<span style='color:white'>Status: Stopped</span>";
    document.body.style.background = "linear-gradient(to right, #0f2027, #2c5364)";

    const earText = document.getElementById("earValue");
    if (earText) earText.innerText = "Eye Distance: 0";

    alarm.pause();
    alarm.currentTime = 0;
    isAlarmPlaying = false;
    counter = 0;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
}

function detect() {
    faceMesh = new FaceMesh({
        locateFile: (file) => {
            return `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`;
        }
    });

    faceMesh.setOptions({
        maxNumFaces: 1,
        refineLandmarks: true,
        minDetectionConfidence: 0.5,
        minTrackingConfidence: 0.5
    });

    faceMesh.onResults(onResults);

    camera = new Camera(video, {
        onFrame: async () => {
            await faceMesh.send({ image: video });
        },
        width: 640,
        height: 480
    });

    camera.start();
}

function onResults(results) {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (!results.multiFaceLandmarks) {
        statusText.innerHTML = "<span style='color:orange'>No Face Detected</span>";
        return;
    }

    const landmarks = results.multiFaceLandmarks[0];

    // Draw mesh
    for (let point of landmarks) {
        ctx.beginPath();
        ctx.arc(point.x * canvas.width, point.y * canvas.height, 2, 0, 2 * Math.PI);
        ctx.fillStyle = "lime";
        ctx.fill();
    }

    // Eye detection
    const leftEyeTop    = landmarks[159];
    const leftEyeBottom = landmarks[145];
    let eyeDistance = Math.abs(leftEyeTop.y - leftEyeBottom.y);

    const earText = document.getElementById("earValue");
    if (earText) earText.innerText = "Eye Distance: " + eyeDistance.toFixed(4);

    if (eyeDistance < 0.01) {
        counter++;
    } else {
        counter = 0;
        alarm.pause();
        alarm.currentTime = 0;
        isAlarmPlaying = false;
    }

    // Drowsy alert
    if (counter > 15) {
        statusText.innerHTML = "<span style='color:red'>😴 DROWSY ALERT!</span>";
        document.body.style.background = "darkred";

        if (!isAlarmPlaying) {
            alarm.play();
            isAlarmPlaying = true;
        }

        // 💾 Save alert to database
        saveAlertToDb();

    } else {
        statusText.innerHTML = "<span style='color:lime'>😃 Awake</span>";
        document.body.style.background = "linear-gradient(to right, #0f2027, #2c5364)";
    }
}
