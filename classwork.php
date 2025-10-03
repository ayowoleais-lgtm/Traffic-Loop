<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Traffic Light with Camera</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        
        .traffic-light-container {
            background-color: #333;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .traffic-light {
            width: 120px;
            height: 320px;
            background-color: #222;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-around;
            padding: 20px 0;
        }
        
        .light {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #444;
            transition: background-color 0.5s;
        }
        
        .red.active {
            background-color: #ff0000;
            box-shadow: 0 0 20px #ff0000;
        }
        
        .yellow.active {
            background-color: #ffff00;
            box-shadow: 0 0 20px #ffff00;
        }
        
        .green.active {
            background-color: #00ff00;
            box-shadow: 0 0 20px #00ff00;
        }
        
        .status {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            text-align: center;
            height: 30px;
        }
        
        .timer {
            margin-top: 10px;
            font-size: 16px;
            color: #666;
        }
        
        .cycle-info {
            margin-top: 20px;
            padding: 10px;
            background-color: #e0e0e0;
            border-radius: 5px;
            text-align: center;
        }
        
        .camera-container {
            margin-top: 30px;
            width: 100%;
            max-width: 640px;
            text-align: center;
        }
        
        #camera-feed {
            width: 100%;
            max-width: 640px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            display: none;
        }
        
        .camera-status {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
        }
        
        .recording-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            background-color: red;
            border-radius: 50%;
            margin-right: 8px;
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
        
        .motion-detected {
            color: #ff0000;
            font-weight: bold;
        }

        .snapshots-container {
            margin-top: 20px;
            width: 100%;
            max-width: 640px;
        }

        .snapshots-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }

        .snapshots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .snapshot {
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <h1>PHP Traffic Light with Camera</h1>
    
    <div class="camera-container">
        <video id="camera-feed" autoplay playsinline></video>
        <div class="camera-status" id="camera-status">
            Camera is currently off
        </div>
        <div id="motion-status"></div>
    </div>

    <div class="snapshots-container">
        <div class="snapshots-title">Captured Snapshots</div>
        <div id="snapshots-grid" class="snapshots-grid">
            <!-- Snapshots will appear here -->
        </div>
    </div>

    <div class="traffic-light-container">
        <div class="traffic-light">
            <?php
            $total_cycle_time = 60;
            $light_sequence = [
                ['light' => 'red', 'duration' => 30, 'message' => 'STOP - Red Light'],
                ['light' => 'green', 'duration' => 25, 'message' => 'GO - Green Light'],
                ['light' => 'yellow', 'duration' => 5, 'message' => 'CAUTION - Yellow Light']
            ];
            
            $current_time = time();
            $cycle_position = $current_time % $total_cycle_time;
            
            $elapsed_time = 0;
            $current_light = '';
            $current_message = '';
            $time_remaining = 0;
            
            foreach ($light_sequence as $light_data) {
                $light_end_time = $elapsed_time + $light_data['duration'];
                if ($cycle_position >= $elapsed_time && $cycle_position < $light_end_time) {
                    $current_light = $light_data['light'];
                    $current_message = $light_data['message'];
                    $time_remaining = $light_end_time - $cycle_position;
                    break;
                }
                $elapsed_time = $light_end_time;
            }
            
            if (empty($current_light)) {
                $current_light = 'red';
                $current_message = 'STOP - Red Light';
                $time_remaining = $light_sequence[0]['duration'];
            }
            
            foreach (['red', 'yellow', 'green'] as $light) {
                $active_class = ($light === $current_light) ? 'active' : '';
                echo "<div class='light $light $active_class'></div>";
            }
            ?>
        </div>
    </div>
    
    <div class="status"><?php echo $current_message; ?></div>
    <div class="timer">Time remaining: <?php echo $time_remaining; ?> seconds</div>
    <div class="cycle-info">Camera will activate when the red light is on</div>
    
    <script>
        let motionSnapshotInterval = null;
        let cameraStream = null;
        let videoElement = document.getElementById('camera-feed');
        let cameraStatus = document.getElementById('camera-status');
        let motionStatus = document.getElementById('motion-status');
        let snapshotsGrid = document.getElementById('snapshots-grid');
        let isRecording = false;
        let motionDetected = false;
        let previousFrame = null;
        let motionThreshold = 0.15; // ~2% pixel change counts as motion
        let motionCheckInterval;

        async function startCamera() {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } });
                videoElement.srcObject = cameraStream;
                videoElement.style.display = 'block';
                cameraStatus.innerHTML = '<span class="recording-indicator"></span>Camera is recording';
                isRecording = true;
                startMotionDetection();
            } catch (error) {
                console.error('Error accessing camera:', error);
                cameraStatus.textContent = 'Error accessing camera: ' + error.message;
            }
        }

        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            videoElement.style.display = 'none';
            cameraStatus.textContent = 'Camera is currently off';
            isRecording = false;
            motionStatus.textContent = '';
            stopMotionDetection();
        }

        function startMotionDetection() {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            motionCheckInterval = setInterval(() => {
                if (videoElement.readyState === videoElement.HAVE_ENOUGH_DATA) {
                    canvas.width = videoElement.videoWidth;
                    canvas.height = videoElement.videoHeight;
                    ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                    const currentFrame = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    
                    if (previousFrame) {
                        const motion = detectMotion(previousFrame, currentFrame);
                        if (motion > motionThreshold) {
                            motionStatus.innerHTML = '<span class="motion-detected">Motion detected!</span>';

                            if (!motionDetected) {
                                motionDetected = true;
                                console.log('Motion started at ' + new Date().toLocaleTimeString());

                                // Take the first snapshot immediately
                                captureSnapshot();

                                // Keep snapping every 2 seconds while motion continues
                                motionSnapshotInterval = setInterval(() => {
                                    if (motionDetected) {
                                        captureSnapshot();
                                    }
                                }, 2000);
                            }
                        } else {
                            if (motionDetected) {
                                console.log('Motion ended at ' + new Date().toLocaleTimeString());
                            }
                            motionDetected = false;
                            motionStatus.textContent = '';

                            // Stop continuous snapshots when motion ends
                            clearInterval(motionSnapshotInterval);
                            motionSnapshotInterval = null;
                        }

                    }
                    previousFrame = currentFrame;
                }
            }, 500);
        }

        function stopMotionDetection() {
            if (motionCheckInterval) {
                clearInterval(motionCheckInterval);
                motionCheckInterval = null;
            }
            previousFrame = null;
            motionDetected = false;
        }

        function detectMotion(frame1, frame2) {
            let diff = 0;
            const data1 = frame1.data;
            const data2 = frame2.data;
            
            for (let i = 0; i < data1.length; i += 4) {
                const r1 = data1[i], g1 = data1[i + 1], b1 = data1[i + 2];
                const r2 = data2[i], g2 = data2[i + 1], b2 = data2[i + 2];
                const colorDiff = Math.abs(r1 - r2) + Math.abs(g1 - g2) + Math.abs(b1 - b2);
                if (colorDiff > 60) diff++;
            }
            return diff / (frame1.width * frame1.height);
        }

        let lastSnapshotTime = 0; // ⬅️ put this near your other "let" variables at the top
                        function captureSnapshot() {
                if (!videoElement) return;
                const canvas = document.createElement("canvas");
                canvas.width = videoElement.videoWidth;
                canvas.height = videoElement.videoHeight;
                const ctx = canvas.getContext("2d");
                ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                const imageData = canvas.toDataURL("image/png");

                // Show in grid
                const img = document.createElement("img");
                img.src = imageData;
                img.className = "snapshot";
                snapshotsGrid.prepend(img);

                // 🔹 Force Save As dialog
                const link = document.createElement("a");
                link.href = imageData;
                link.download = "snapshot_" + Date.now() + ".png";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }


        const lightSequence = [
            { light: "red", duration: 30, message: "STOP - Red Light" },
            { light: "green", duration: 25, message: "GO - Green Light" },
            { light: "yellow", duration: 5, message: "CAUTION - Yellow Light" }
        ];

        let currentIndex = 0;
        let timeRemaining = lightSequence[currentIndex].duration;

        function updateTrafficLight() {
            document.querySelectorAll(".light").forEach(light => light.classList.remove("active"));
            const currentLight = lightSequence[currentIndex];
            document.querySelector("." + currentLight.light).classList.add("active");

            document.querySelector(".status").textContent = currentLight.message;
            document.querySelector(".timer").textContent = "Time remaining: " + timeRemaining + " seconds";

            if (currentLight.light === "red") {
                if (!isRecording) startCamera();
            } else {
                if (isRecording) stopCamera();
            }

            timeRemaining--;
            if (timeRemaining < 0) {
                currentIndex = (currentIndex + 1) % lightSequence.length;
                timeRemaining = lightSequence[currentIndex].duration;
            }
        }

        setInterval(updateTrafficLight, 1000);
        updateTrafficLight();
    </script>
</body>
</html>
