<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Creating a multidimensional array
    $student = array(
        array("Mohamed", "CA2313", 2026),
        array("Ahmed", "CA237", 2027),
        array("Aisha", "CA2315", 2028)
    );

    // Print using echo
    echo "Student Name: " . $student[0][0] . "<br>";
    echo "Student ID: " . $student[0][1] . "<br>";
    echo "Student Year: " . $student[0][2] . "<br><br>";
    echo "Student Name: " . $student[1][0] . "<br>";
    // Print using foreach loop
    foreach ($student as $s) {
        echo "Student Name: " . $s[0] . "<br>";
    }

    // isArray() function to check if a variable is an array
    if (is_array($student)) {
        echo "<br>The variable 'student' is an array.";
    } else {
        echo "<br>The variable 'student' is not an array.";
    }

    // inArray() function to check if a value exists in an array
    if (in_array("Ahmed", $student[1])) {
        echo "<br>Ahmed is found in the array.";
    } else {
        echo "<br>Ahmed is not found in the array.";
    }

    // count() function to count the number of elements in an array
    $count = count($student);
    echo "<br>The number of students in the array is: " . $count;

    // sort() function to sort the array
    sort($student);
    echo "<br><br>Sorted Student Names:<br>";

    // rsort() function to sort the array in reverse order
    rsort($student);
    echo "<br>Reverse Sorted Student Names:<br>";
    
    // merge() function to merge two arrays
    $newStudents = array(
        array("Fatima", "CA2316", 2029),
        array("Hassan", "CA2317", 2030)
    );
    $mergedStudents = array_merge($student, $newStudents);
    
    ?>
</body>
</html>