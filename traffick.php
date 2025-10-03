<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Traffic Light Simulator</title>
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
    </style>
</head>
<body>
    <h1>PHP Traffic Light Programming</h1>
    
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
    
    <div class="cycle-info">
        
    </div>

    <script>
        // Auto-refresh every second to update the timer and light changes
        setTimeout(function() {
            location.reload();
        }, 1000);
    </script>
</body>
</html>