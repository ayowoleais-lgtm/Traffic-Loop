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
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
            background-color: #e0e0e0;
            border-radius: 5px;
        }
        
        .snapshot {
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }
        
        .snapshot:hover {
            transform: scale(1.05);
        }
        
        .snapshot-info {
            font-size: 12px;
            text-align: center;
            margin-top: 5px;
        }
        
        .empty-snapshots {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <h1>PHP Traffic Light with Camera</h1>
    
    <div class="traffic-light-container">
        <div class="traffic-light">
            <?php
            // Total cycle time: 60 seconds (1 minute)
            $total_cycle_time = 60;
            
            // Light sequence with proportional timing within 1 minute
            // Red: 30 seconds, Green: 25 seconds, Yellow: 5 seconds
            $light_sequence = [
                ['light' => 'red', 'duration' => 30, 'message' => 'STOP - Red Light'],
                ['light' => 'green', 'duration' => 25, 'message' => 'GO - Green Light'],
                ['light' => 'yellow', 'duration' => 5, 'message' => 'CAUTION - Yellow Light']
            ];
            
            // Get current timestamp and calculate position in cycle
            $current_time = time();
            $cycle_position = $current_time % $total_cycle_time;
            
            // Determine current light based on cycle position
            $elapsed_time = 0;
            $current_light = '';
            $current_message = '';
            $time_remaining = 0;
            $current_duration = 0;
            
            // Loop through light sequence to find current light
            foreach ($light_sequence as $light_data) {
                $light_end_time = $elapsed_time + $light_data['duration'];
                
                if ($cycle_position >= $elapsed_time && $cycle_position < $light_end_time) {
                    $current_light = $light_data['light'];
                    $current_message = $light_data['message'];
                    $current_duration = $light_data['duration'];
                    $time_remaining = $light_end_time - $cycle_position;
                    break;
                }
                $elapsed_time = $light_end_time;
            }
            
            // If no light found (shouldn't happen with proper timing), default to red
            if (empty($current_light)) {
                $current_light = 'red';
                $current_message = 'STOP - Red Light';
                $time_remaining = $light_sequence[0]['duration'];
                $current_duration = $light_sequence[0]['duration'];
            }
            
            // Display all lights with active class on current light
            foreach (['red', 'yellow', 'green'] as $light) {
                $active_class = ($light === $current_light) ? 'active' : '';
                echo "<div class='light $light $active_class'></div>";
            }
            ?>
        </div>
    </div>
    
    <div class="status">
        <?php echo $current_message; ?>
    </div>
    
    <div class="timer">
        Time remaining: <?php echo $time_remaining; ?> seconds
    </div>
    
    <div class="camera-container">
        <video id="camera-feed" autoplay playsinline></video>
        <div class="camera-status" id="camera-status">
            Camera is currently off
        </div>
        <div id="motion-status"></div>
    </div>
    
    <div class="snapshots-container">
        <div class="snapshots-title">Motion Snapshots</div>
        <div class="snapshots-grid" id="snapshots-grid">
            <div class="empty-snapshots">No snapshots captured yet</div>
        </div>
    </div>

    <script>
        // Camera and motion detection variables
        let cameraStream = null;
        let videoElement = document.getElementById('camera-feed');
        let cameraStatus = document.getElementById('camera-status');
        let motionStatus = document.getElementById('motion-status');
        let snapshotsGrid = document.getElementById('snapshots-grid');
        let isRecording = false;
        let motionDetected = false;
        let previousFrame = null;
        let motionThreshold = 30; // Adjust this value for sensitivity
        let motionCheckInterval;
        let snapshotCooldown = false;
        let snapshots = [];
        
        // Function to start camera
        async function startCamera() {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ 
                    video: { width: 640, height: 480 } 
                });
                videoElement.srcObject = cameraStream;
                videoElement.style.display = 'block';
                cameraStatus.innerHTML = '<span class="recording-indicator"></span>Camera is recording';
                isRecording = true;
                
                // Start motion detection
                startMotionDetection();
            } catch (error) {
                console.error('Error accessing camera:', error);
                cameraStatus.textContent = 'Error accessing camera: ' + error.message;
            }
        }
        
        // Function to stop camera
        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            videoElement.style.display = 'none';
            cameraStatus.textContent = 'Camera is currently off';
            isRecording = false;
            motionStatus.textContent = '';
            
            // Stop motion detection
            stopMotionDetection();
        }
        
        // Function to start motion detection
        function startMotionDetection() {
            // Create a canvas to process video frames
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            motionCheckInterval = setInterval(() => {
                if (videoElement.readyState === videoElement.HAVE_ENOUGH_DATA) {
                    canvas.width = videoElement.videoWidth;
                    canvas.height = videoElement.videoHeight;
                    
                    // Draw current frame
                    ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                    const currentFrame = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    
                    // Compare with previous frame
                    if (previousFrame) {
                        const motion = detectMotion(previousFrame, currentFrame);
                        if (motion > motionThreshold) {
                            if (!motionDetected) {
                                motionDetected = true;
                                motionStatus.innerHTML = '<span class="motion-detected">Motion detected!</span>';
                                console.log('Motion detected at ' + new Date().toLocaleTimeString());
                                
                                // Take snapshot when motion is detected
                                if (!snapshotCooldown) {
                                    takeSnapshot();
                                    snapshotCooldown = true;
                                    setTimeout(() => {
                                        snapshotCooldown = false;
                                    }, 2000); // 2 second cooldown between snapshots
                                }
                            }
                        } else {
                            motionDetected = false;
                            motionStatus.textContent = '';
                        }
                    }
                    
                    // Store current frame for next comparison
                    previousFrame = currentFrame;
                }
            }, 500); // Check for motion every 500ms
        }
        
        // Function to stop motion detection
        function stopMotionDetection() {
            if (motionCheckInterval) {
                clearInterval(motionCheckInterval);
                motionCheckInterval = null;
            }
            previousFrame = null;
            motionDetected = false;
        }
        
        // Function to detect motion between two frames
        function detectMotion(frame1, frame2) {
            let diff = 0;
            const data1 = frame1.data;
            const data2 = frame2.data;
            
            // Compare pixel data (simplified approach)
            for (let i = 0; i < data1.length; i += 4) {
                const r1 = data1[i];
                const g1 = data1[i + 1];
                const b1 = data1[i + 2];
                
                const r2 = data2[i];
                const g2 = data2[i + 1];
                const b2 = data2[i + 2];
                
                // Calculate color difference
                const colorDiff = Math.abs(r1 - r2) + Math.abs(g1 - g2) + Math.abs(b1 - b2);
                if (colorDiff > 30) { // Threshold for significant color change
                    diff++;
                }
            }
            
            // Normalize the difference
            return diff / (frame1.width * frame1.height);
        }
        
        // Function to take a snapshot
        function takeSnapshot() {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            canvas.width = videoElement.videoWidth;
            canvas.height = videoElement.videoHeight;
            
            // Draw current video frame to canvas
            ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
            
            // Convert to data URL
            const dataURL = canvas.toDataURL('image/jpeg');
            
            // Create snapshot object
            const snapshot = {
                id: Date.now(),
                timestamp: new Date().toLocaleTimeString(),
                dataURL: dataURL
            };
            
            // Add to snapshots array
            snapshots.unshift(snapshot); // Add to beginning to show newest first
            
            // Update the display
            updateSnapshotsDisplay();
            
            console.log('Snapshot taken at ' + snapshot.timestamp);
        }
        
        // Function to update the snapshots display
        function updateSnapshotsDisplay() {
            // Clear the grid
            snapshotsGrid.innerHTML = '';
            
            if (snapshots.length === 0) {
                snapshotsGrid.innerHTML = '<div class="empty-snapshots">No snapshots captured yet</div>';
                return;
            }
            
            // Add each snapshot to the grid
            snapshots.forEach(snapshot => {
                const snapshotElement = document.createElement('div');
                snapshotElement.className = 'snapshot-item';
                
                const img = document.createElement('img');
                img.src = snapshot.dataURL;
                img.alt = 'Motion snapshot';
                img.className = 'snapshot';
                
                const info = document.createElement('div');
                info.className = 'snapshot-info';
                info.textContent = snapshot.timestamp;
                
                snapshotElement.appendChild(img);
                snapshotElement.appendChild(info);
                snapshotsGrid.appendChild(snapshotElement);
            });
        }
        
        // Function to check current light status and control camera
        function checkLightStatus() {
            const redLight = document.querySelector('.red');
            const isRedActive = redLight.classList.contains('active');
            
            if (isRedActive && !isRecording) {
                // Red light is on, start camera
                startCamera();
            } else if (!isRedActive && isRecording) {
                // Red light is off, stop camera
                stopCamera();
            }
        }
        
        // Auto-refresh every second to update the timer and light changes
        setTimeout(function() {
            location.reload();
        }, 1000);
        
        // Check light status when page loads
        window.addEventListener('load', checkLightStatus);
    </script>
</body>
</html>