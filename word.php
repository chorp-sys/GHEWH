<?php
    
    if(isset($_POST['counter'])) {
        $word = $_POST['word'];
        $length = strlen($word);
        $wordcount = str_word_count($word);
        echo "<h2>The length of the word '$word' is: $length characters.</h2>";
        echo "<h2>The word '$word' contains: $wordcount words.</h2>";
    } else {
        echo "<h2>Please enter a word to count its length.</h2>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Counter</title>
</head>
<style>
        body {
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f9f9f9;
            text-align: center;
        }

        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 10px;
        }

        button {
            padding: 10px 20px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #555;
        }

        h2 {
            font-size: 1.2rem;
            color: #333;
        }
    </style>
</head>
<body>
        <form method="post" action="">
            <label>• Enter a Word •</label>
            <br>
            <input type="text" name="word" required placeholder="Type something...">
            <br><br>
            <button type="submit" name="counter">Analyze Word</button>
        </form>
</body>
</html>