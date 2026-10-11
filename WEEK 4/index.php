<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Include
    include 'home.php'; // Including the home.php file
    echo "<br>";
    echo "Calling function 4" . "<br>";
    sums(); // Calling the function from home.php
    
    // Checking if function exists
    echo "<br>";
    if (function_exists('sums')) {
        echo "<h1>Function exists</h1>" . "<br>";
    } else {
        echo "<h1>Function does not exist</h1>" . "<br>";
    }
    ?>

    
</body>
</html>