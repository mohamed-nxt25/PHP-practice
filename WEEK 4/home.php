<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Creating local variables
    function sums() {
        static $x = 0; // Static variable
        $x++;
        echo $x;
    }
    // Calling the function 3 times
    sums();
    sums();
    sums();
    ?>
    
</body>
</html>