# Week 3 — Multidimensional Arrays in PHP

**Student:** Mohamed Aden Abukar  
**Course:** Web Application Development — PHP & MySQL  
**Practice file:** `multiDimensional.php`

This week I practiced storing **more than one piece of data per person** using a multidimensional array, then reading, checking, counting, sorting, and merging that data.

---

## What I Practiced

In `multiDimensional.php` I stored a small list of students. Each student has three values: **name**, **ID**, and **year**. That list is one array, and each student inside it is another array. After creating the list, I printed values, checked if a variable is an array, searched for a name, counted the students, sorted the list, and merged more students into it.

Screenshots of this practice are in the `Shots/` folder.

---

## Major Concepts

### 1. Multidimensional array

A normal array (Week 2) holds a list of single values. A **multidimensional array** holds arrays inside an array, like a table with rows and columns.

In this file, `$student` is the outer list (rows). Each inner array is one student (columns: name, ID, year). This is useful when one item needs several related details.

Related idea: this example is a **two-dimensional** array (array of arrays). PHP can go deeper (three levels or more), but two levels is enough for a student table.

### 2. Reading values with two indexes

To reach one field, PHP needs **two positions**:

- First index = which student (row)
- Second index = which field (column)

For example, the first student’s name is row `0`, column `0`. The first student’s ID is row `0`, column `1`. Indexes start at **0**, not 1.

Related idea: if this were an **associative** inner array (keys like `"name"` and `"id"`), the code would be easier to read than using `0`, `1`, and `2`. This practice uses numeric indexes, same style as Week 2 numeric arrays.

### 3. Printing with echo and foreach

I printed some students **by hand** using `echo` and exact indexes. That is clear for one or two people, but it does not scale.

Then I used **`foreach`** to walk through every student row. In each round, `$s` is one inner array, so `$s[0]` is that student’s name. A loop is the normal way to display a whole list.

Related idea: a nested loop can print **every column** of every row (name, ID, and year), not only the name. `foreach` can also give both the key and the value, as I did with associative arrays in Week 2.

### 4. `is_array()` — is this variable an array?

`is_array()` returns true if the variable is an array, and false if it is a string, number, or something else.

I used it on `$student` so the program only treats it as a list when it really is a list. This is a simple **type check** and helps avoid errors before using array functions.

Related idea: PHP also has `isset()` (does the variable exist?) and `empty()` (is it empty?). Those answer different questions from “is it an array?”

### 5. `in_array()` — does this value exist?

`in_array()` searches for a value **inside one array**. I searched for `"Ahmed"` inside the **second student row** (`$student[1]`), not inside the whole `$student` list.

That matters: `in_array("Ahmed", $student)` would look at the **inner arrays as items**, not at the names inside them. To search the full table, you normally loop through each row and then use `in_array()` on that row.

Related idea: `in_array()` can do a **strict** search (same value and same type). By default `"2026"` (string) and `2026` (number) can be treated as equal. Strict mode would treat them as different.

### 6. `count()` — how many items?

`count()` returns how many elements are in an array. On `$student` it counts **rows** (how many students), not every name/ID/year cell.

So three students give the number **3**.

Related idea: `count($student, COUNT_RECURSIVE)` also counts inner elements. For this table that would be higher than 3, because it includes each inner array’s values. For “how many students?” the normal `count()` is the right choice.

### 7. `sort()` — ascending order

`sort()` rearranges an array from **low to high** (A to Z for text). It changes the original array; it does not create a new copy.

On a multidimensional array, `sort()` compares each **row** using the first value of that row (the name). So the student list is ordered by name, not by year.

Related idea: `sort()` **resets numeric keys** to 0, 1, 2. Other functions keep keys: `asort()` sorts by value and keeps keys, `ksort()` sorts by key. Those are more useful for associative arrays.

### 8. `rsort()` — descending order

`rsort()` is the reverse of `sort()`: **high to low** (Z to A for names). It also changes the original array and resets numeric keys.

In this file I sort first, then reverse-sort. The last sort is the one that remains in `$student`.

Related idea: `arsort()` reverse-sorts while keeping keys. `krsort()` reverse-sorts by key.

### 9. `array_merge()` — join two lists

I created a second list, `$newStudents` (Fatima and Hassan), then combined it with `$student` using `array_merge()`. The result is stored in `$mergedStudents`.

The original `$student` array is not replaced unless you assign the merge back to the same variable. Merge **adds** the second list after the first.

Related idea: for associative arrays, later keys with the **same name** overwrite earlier ones. For numeric arrays like this one, items are simply appended and re-indexed.

---

## How the Student Table Is Organized

Think of `$student` as a table:

| Row | Name | ID | Year |
| --- | --- | --- | --- |
| 0 | Mohamed | CA2313 | 2026 |
| 1 | Ahmed | CA237 | 2027 |
| 2 | Aisha | CA2315 | 2028 |

After merge, Fatima and Hassan become extra rows.

---

## What I Learned This Week

- One array can hold **many records**, and each record can hold **many fields**.
- Two indexes mean **row then column**.
- `foreach` is better than writing every `echo` by hand.
- `is_array()`, `in_array()`, and `count()` answer three different questions: type, search, and size.
- `sort()` and `rsort()` change the list in place; on this data they sort by **name**.
- `array_merge()` builds a longer list from two arrays.

---

## How to Run

1. Start **Apache** in XAMPP.
2. Open:

```
http://localhost/CA2313/WEEK%203/multiDimensional.php
```

---

## Folder

```
WEEK 3/
├── README.md
├── multiDimensional.php
└── Shots/
    └── (screenshots + screenshot README)
```

---

*Mohamed Aden Abukar · Week 3 · Multidimensional Arrays*
