# PHP Programming Screenshots

This folder contains screenshots of my Week 3 PHP practice in the course **Web Application Development - PHP & MySQL**.

**Student:** Mohamed Aden Abukar  
**Practice file:** `WEEK 3/multiDimensional.php`

---

# PHP Multidimensional Arrays Screenshots

This folder contains screenshots explaining the PHP tasks I solved in Week 3:

**Web Application Development - PHP & MySQL**

---

# 1. Multi Dimensional Array

## Screenshot Name

`01 - Multi Dimensional Array.png`

## Description

This screenshot shows how I created a multidimensional array in `multiDimensional.php`.

Task solved:

- Store three students in `$student`
- Each inner array has **name**, **ID**, and **year**
  - Mohamed, CA2313, 2026
  - Ahmed, CA237, 2027
  - Aisha, CA2315, 2028

```php
// Creating a multidimensional array
$student = array(
    array("Mohamed", "CA2313", 2026),
    array("Ahmed", "CA237", 2027),
    array("Aisha", "CA2315", 2028)
);
```

Main concepts covered:

- A multidimensional array is an array inside another array.
- `$student[0]` is the first student row.
- `$student[0][0]` is the first student’s name.

## Screenshot

![Multi Dimensional Array](01%20-%20Multi%20Dimensional%20Array.png)

---

# 2. Print with Loop

## Screenshot Name

`02 - Print with Loop.png`

## Description

This screenshot shows how I printed array values with `echo` and `foreach`.

Task solved:

- Print the first student’s name, ID, and year using indexes
- Print the second student’s name
- Loop through all students and print each **Student Name**

```php
// Print using echo
echo "Student Name: " . $student[0][0] . "<br>";
echo "Student ID: " . $student[0][1] . "<br>";
echo "Student Year: " . $student[0][2] . "<br><br>";
echo "Student Name: " . $student[1][0] . "<br>";

// Print using foreach loop
foreach ($student as $s) {
    echo "Student Name: " . $s[0] . "<br>";
}
```

## Screenshot

![Print with Loop](02%20-%20Print%20with%20Loop.png)

---

# 3. is_array

## Screenshot Name

`03 - isArray.png`

## Description

This screenshot shows `is_array()` used to check if `$student` is an array.

Task solved:

- If `$student` is an array, print that it **is an array**
- Otherwise print that it is **not** an array

Because `$student` is an array, the output is: **The variable 'student' is an array.**

```php
// isArray() function to check if a variable is an array
if (is_array($student)) {
    echo "<br>The variable 'student' is an array.";
} else {
    echo "<br>The variable 'student' is not an array.";
}
```

## Screenshot

![isArray](03%20-%20isArray.png)

---

# 4. in_array

## Screenshot Name

`04 - inArray.png`

## Description

This screenshot shows `in_array()` used to search for a value inside a row.

Task solved:

- Look for **"Ahmed"** inside `$student[1]`
- If found, print **Ahmed is found in the array.**

`$student[1]` is `array("Ahmed", "CA237", 2027)`, so Ahmed is found.

```php
// inArray() function to check if a value exists in an array
if (in_array("Ahmed", $student[1])) {
    echo "<br>Ahmed is found in the array.";
} else {
    echo "<br>Ahmed is not found in the array.";
}
```

## Screenshot

![inArray](04%20-%20inArray.png)

---

# 5. count

## Screenshot Name

`05 - count.png`

## Description

This screenshot shows `count()` used to count how many students are in the array.

Task solved:

- Count the rows in `$student`
- Print the number of students

There are **3** students, so the output is: **The number of students in the array is: 3**

```php
// count() function to count the number of elements in an array
$count = count($student);
echo "<br>The number of students in the array is: " . $count;
```

## Screenshot

![count](05%20-%20count.png)

---

# 6. sort

## Screenshot Name

`06 - sort.png`

## Description

This screenshot shows `sort()` used to sort the student array.

Task solved:

- Sort `$student` in **ascending** order
- Print the heading **Sorted Student Names:**

`sort()` rearranges the array from A to Z using the first value of each inner array (the names).

```php
// sort() function to sort the array
sort($student);
echo "<br><br>Sorted Student Names:<br>";
```

## Screenshot

![sort](06%20-%20sort.png)

---

# 7. rsort

## Screenshot Name

`07 - rsort.png`

## Description

This screenshot shows `rsort()` used to sort the student array in reverse.

Task solved:

- Sort `$student` in **descending** order
- Print the heading **Reverse Sorted Student Names:**

`rsort()` is the opposite of `sort()` (Z to A).

```php
// rsort() function to sort the array in reverse order
rsort($student);
echo "<br>Reverse Sorted Student Names:<br>";
```

## Screenshot

![rsort](07%20-%20rsort.png)

---

# 8. Merge

## Screenshot Name

`08 - Merge.png`

## Description

This screenshot shows `array_merge()` used to join two arrays.

Task solved:

- Create `$newStudents` with Fatima and Hassan
- Merge `$student` and `$newStudents` into `$mergedStudents`

After the merge, the list has the original students plus Fatima (CA2316, 2029) and Hassan (CA2317, 2030).

```php
// merge() function to merge two arrays
$newStudents = array(
    array("Fatima", "CA2316", 2029),
    array("Hassan", "CA2317", 2030)
);
$mergedStudents = array_merge($student, $newStudents);
```

## Screenshot

![Merge](08%20-%20Merge.png)

---

# Screenshot List

| File Name | Task Solved |
| --- | --- |
| `01 - Multi Dimensional Array.png` | Create a student multidimensional array |
| `02 - Print with Loop.png` | Print with indexes and `foreach` |
| `03 - isArray.png` | Check `$student` with `is_array()` |
| `04 - inArray.png` | Search for Ahmed with `in_array()` |
| `05 - count.png` | Count students with `count()` |
| `06 - sort.png` | Sort the array with `sort()` |
| `07 - rsort.png` | Reverse sort with `rsort()` |
| `08 - Merge.png` | Join two arrays with `array_merge()` |

---

*Mohamed Aden Abukar · Week 3 · `multiDimensional.php`*
