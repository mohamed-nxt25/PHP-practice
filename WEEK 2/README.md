# Week 2 — Loops and Arrays in PHP

**Student:** Mohamed Aden Abukar  
**Course:** Web Application Development — PHP & MySQL

This week I practiced **repeating work with loops** and **storing many values in arrays**. One README covers every PHP file in this folder.

| File | What it is about |
| --- | --- |
| `loops.php` | `for`, `while`, `do-while`, break, continue, nested loops |
| `test-ass1_multiply.php` | Nested loops as a small assignment (row × column) |
| `numericArray.php` | Indexed array, adding items, `var_dump`, `foreach` |
| `associativeArray.php` | Named keys, reading by key, `foreach` with key and value |

Screenshots are in the `Shots/` folder.

---

## What I Practiced

In `loops.php` I counted numbers, calculated a factorial, printed the 12 times table, skipped and stopped a loop, and built a small multiplication table with two loops.

In `test-ass1_multiply.php` I used the same nested-loop idea and printed row, column, and the product.

In `numericArray.php` I stored mixed values (a number, my name, a decimal, and a sentence) and displayed them in several ways.

In `associativeArray.php` I stored a person with **name**, **age**, and **city**, then printed the values alone and with their keys.

---

## Major Concepts — Loops (`loops.php`)

### 1. For loop

A `for` loop is best when you already know **how many times** to repeat. It has three parts in one place: start, condition, and increase.

I used it to print numbers from 1 to 5. The counter starts at 1, continues while it is less than or equal to 5, then goes up by 1.

Related idea: you can count **down** by decreasing the counter, or jump by 2 (odd/even numbers). The increase step does not have to be `+1`.

### 2. While loop

A `while` loop checks the condition **before** each run. If the condition is already false, the body never runs.

I used it to print 1 to 5, and again to print **1 times 12** up to **12 times 12**. The counter must change inside the loop, or the loop never ends.

Related idea: `while` is useful when you do not know the count in advance (for example, keep reading until there is no more data). In this practice the count was known; `for` would also work.

### 3. Do-while loop

A `do-while` loop runs the body **first**, then checks the condition. It always runs **at least once**.

I printed numbers from 0 to 5 this way. I also used `do-while` to find the **factorial of 5** (5 × 4 × 3 × 2 × 1 = 120) by multiplying and decreasing `n` until it reaches 0.

Related idea: factorial grows very fast. For a teaching example, a small number like 5 is enough. The same idea can be written with `for` or `while`; `do-while` was the loop I practiced here.

### 4. Increment: `$count++` vs `++$count`

Both add 1. **Post-increment** (`$count++`) uses the value first, then adds 1. **Pre-increment** (`++$count`) adds 1 first, then uses the value.

In my times-table loop I used `++$count` only as a standalone step at the end of the loop, so the result is the same as `$count++`. The difference matters when the increment is **inside** a larger expression.

### 5. Break and continue

Inside a `for` loop from 1 to 10:

- At **3**, `continue` **skips** the rest of that round (the number 3 is not printed as a normal line).
- At **5**, `break` **stops** the whole loop. Numbers after 5 never run.

So the loop does not actually go all the way to 10.

Related idea: `break` and `continue` also work in `while` and `do-while`. In nested loops, `break` only leaves the **inner** loop unless you use a loop label (advanced). I did not need labels in this practice.

### 6. Nested loops

A nested loop is a loop **inside** another loop. The inner loop finishes a full cycle for **each** step of the outer loop.

I used an outer loop for 1 to 3 and an inner loop for 1 to 5 to print a small **multiplication table** (1×1 through 3×5). After each inner cycle I printed a blank line so the groups are easier to read.

Related idea: this is the same pattern used for tables, grids, and later for walking through **rows and columns** of a multidimensional array (Week 3).

---

## Assignment File (`test-ass1_multiply.php`)

This file is a short extra practice of nested loops. For every row 1–3 and every column 1–5 it prints the row number, the column number, and **row × column**.

It is the same idea as the nested loop in `loops.php`, with a clearer sentence instead of the `i x j =` format.

---

## Major Concepts — Numeric Arrays (`numericArray.php`)

### 7. What an array is

An array stores **many values in one variable**. Instead of `$a`, `$b`, `$c`, you keep a list and pick items by position.

### 8. Numeric (indexed) array

A numeric array uses **numbers as keys**: 0, 1, 2, …  
Indexes start at **0**. The first item is index 0, the second is index 1.

I stored:

- index 0 → 10 (integer)
- index 1 → my name (string)
- index 2 → 3.14 (float)

PHP arrays can mix types in one list. That is allowed; it is not like a strictly typed language.

Related idea: you can create an empty array first and fill indexes one by one, or create and fill it in one step. I practiced both. The second assignment **replaces** the first list unless you add to it.

### 9. Adding a new element

Writing `$collection[] = ...` appends a value at the **next free index**. I added the sentence “I am a student at JUST”, which becomes index 3.

Related idea: you can also set a specific index (for example index 10). That can leave **gaps**. Empty `[]` is the usual way to add at the end.

### 10. Reading one item vs looping

I printed the first and second items by index. That is fine for one or two values.

To print **everything**, I used `foreach`. In each round, one value is copied into a loop variable and printed. You do not need to know the length in advance.

Related idea: a `for` loop with `count()` can also walk numeric indexes. `foreach` is simpler and also works for associative arrays.

### 11. `var_dump()` and the `<pre>` tag

`var_dump()` is a debugging tool. It shows the **type**, **length**, and **value** of each item (for example string length, integer, float).

Without formatting, the browser may squash the output onto messy lines. Wrapping it in `<pre>` keeps the line breaks so the dump is readable.

Related idea: `print_r()` is another display function. It is shorter and easier to read for humans, but `var_dump()` shows types more clearly. I used `var_dump()` in this practice.

---

## Major Concepts — Associative Arrays (`associativeArray.php`)

### 12. Named keys

An associative array uses **words as keys**, not only numbers. I stored a person as:

- `name` → Mohamed A. Abukar  
- `age` → 30  
- `city` → Mogadishu  

Reading `$person["name"]` is clearer than remembering that name is index 0.

Related idea: keys are case-sensitive. `"Name"` and `"name"` are different. Always use the same spelling.

### 13. Two ways to loop an associative array

First `foreach`: values only (name, 30, Mogadishu).  
Second `foreach`: **key and value** together (`name: Mohamed A. Abukar`).

The second form is better when you need labels on the screen.

Related idea: `=>` links a key to a value when you **create** the array, and also when you **loop** with key and value. Same symbol, two uses.

### 14. Numeric vs associative (how they differ)

| | Numeric | Associative |
| --- | --- | --- |
| Keys | 0, 1, 2, … | words such as `name` |
| Best for | ordered lists | labeled records |
| Access | by number | by name |

Week 3 builds on this: a **multidimensional** array is a list of records (arrays inside an array).

---

## Extra Notes Linked to This Topic

- **Infinite loops:** if the condition never becomes false (you forget to increase the counter), the page hangs. Always change the loop variable.
- **Off-by-one:** `<= 5` includes 5; `< 5` stops at 4. Small differences change the output.
- **`$i++` at the end of `for`:** the third part of `for` runs after each body, so you usually do not also increase `$i` inside the body.
- **Arrays are ordered maps in PHP:** even “numeric” arrays are lists of key → value. Associative arrays make the keys obvious.
- **`foreach` does not need `count()`:** it stops when the list is finished.

---

## What I Learned This Week

- Choose `for` when the count is known, `while` when you check first, `do-while` when you must run at least once.
- `continue` skips one round; `break` ends the loop.
- Nested loops can build tables (rows × columns).
- Numeric arrays store a list by position; associative arrays store a record by name.
- `foreach` is the clean way to print a whole array; `var_dump()` is for inspecting types.

---

## How to Run

Start **Apache** in XAMPP, then open:

```
http://localhost/CA2313/WEEK%202/loops.php
http://localhost/CA2313/WEEK%202/test-ass1_multiply.php
http://localhost/CA2313/WEEK%202/numericArray.php
http://localhost/CA2313/WEEK%202/associativeArray.php
```

---

## Folder

```
WEEK 2/
├── README.md
├── loops.php
├── test-ass1_multiply.php
├── numericArray.php
├── associativeArray.php
└── Shots/
```

---

*Mohamed Aden Abukar · Week 2 · Loops & Arrays*
