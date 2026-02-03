<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circle Area Calculator</title>
</head>
<style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 50px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
            margin-bottom: 20px;
        }
        input[type="number"] {
            padding: 10px;
            width: 150px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            padding: 10px 20px;
            background-color: #31363b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background-color: #5e656d; }
        

        .circle-preview {
            background-color: #a5a3a0;  
            border-radius: 50%;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            transition: all 0.5s ease;
        }
        .stats { margin-top: 15px; font-size: 1.1rem; }
    </style>
<body>
    <div class="container">
    <h2>Circle Calculator</h2>
    <form method="post">
        <input type="number" step="any" name="area_input" placeholder="Enter Area" required>
        <button type="submit" name="calculate">Visualize</button>
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        define('MY_PI', pi());

        $area = $_POST['area_input'];

        $radius = sqrt($area / MY_PI);

        $displayRadius = round($radius, 2);

        $visualSize = $radius * 10; 

        echo "<div class='stats'>";
        echo "<strong>Area:</strong> " . $area . "<br>";
        echo "<strong>Calculated Radius:</strong> " . $displayRadius;
        echo "</div>";
        
        echo "<div class='circle-preview' style='width: {$visualSize}px; height: {$visualSize}px;'>";

        if ($visualSize > 40) echo "R: " . $displayRadius;
        echo "</div>";
    }
    ?>
</div>
</body>
</html>