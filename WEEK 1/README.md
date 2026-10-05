# Week 1 — PHP Basics

**Student:** Mohamed Aden Abukar  
**Course:** Web Application Development — PHP & MySQL  
**Practice file:** `home.php`

This is my **first PHP practice**. I learned how a PHP file runs on the server, how to print text, how to store values, and how to make decisions with `if` and `switch`.

Screenshots of this practice are in the `Shots/` folder.

---

## What I Practiced

In `home.php` I mixed HTML with PHP. Inside the PHP tags I:

- Printed **Hello World** and **Welcome to PHP**
- Stored my name in a variable and displayed it
- Created a constant for age (`22`) and displayed it
- Graded marks `87` with if-elseif-else (**Very Good!**)
- Graded marks `10` with switch (**You're Failed!**)

---

## Major Concepts

### 1. PHP inside an HTML page

`home.php` is a normal HTML page, but the server runs the parts between `<?php` and `?>`. The browser only receives the **result** (text and HTML), not the PHP instructions.

The file must use the `.php` extension and live in the web root (for XAMPP: `htdocs`). Opening it as a file on disk will not run PHP; it must go through Apache, for example `http://localhost/...`.

Related idea: PHP is a **server-side** language. HTML, CSS, and JavaScript can run in the browser; PHP runs **before** the page is sent.

### 2. PHP tags

`<?php` starts the script. `?>` ends it. Everything between them is processed by PHP.

Related idea: a file can open PHP, close it, write HTML, then open PHP again. In this practice all PHP is in one block inside `<body>`.

### 3. `echo` and `print`

Both send text from the server to the browser.

I used `echo` for Hello World and line breaks, and `print` for Welcome to PHP. For simple output they look the same.

Extra differences that belong with this topic:

- `echo` can print **more than one** value, separated by commas. I used that later for the age line.
- `print` takes **one** value and returns a result, so it can be used in some expressions where `echo` cannot.
- Parentheses are optional for both.
- `"<br>"` is HTML. PHP prints it, and the browser shows a **new line**. `\n` would only be a line break in the page source, not on the screen.

Related idea: double quotes can include variable names inside the string. Single quotes print the text almost as written, so `$name` would not be replaced. I used double quotes for the name sentence and single quotes for Welcome to PHP.

### 4. Variables

A variable is a named box for a value. In PHP the name starts with `$`.

I stored `"Mohamed Aden"` in `$name` and printed **My name is Mohamed Aden**. The value can change later; that is the point of a variable.

Related idea:

- Names are **case-sensitive**: `$name` and `$Name` are different.
- PHP does not require you to declare the type. A variable can hold text, a number, and so on.
- Common types you will see soon: string, integer, float, boolean, array, null.

### 5. Constants

A constant is a value that should **not change** after it is set. It does **not** use `$`.

I created `AGE` with the value `22` using `define()`, then printed **My age is 22**. `echo` listed two pieces: the text `"My age is "` and the constant `AGE`.

Related idea:

- By convention, constant names are **UPPERCASE**.
- After `define()`, you normally cannot redefine the same name.
- PHP also allows `const NAME = value;` (often used in classes). `define()` is what I used in this file.
- Constants are good for values that stay the same everywhere, such as a tax rate, a site name, or a fixed age in a demo.

### 6. If, elseif, and else

This is a **decision**. PHP checks conditions from the top and runs the **first** one that is true.

My rules for `$marks = 87`:

| Marks | Message |
| --- | --- |
| 90 or more | Excellent |
| 80 or more | Very Good! |
| 50 or more | Make a perfect |
| Below 50 | You're Failed! |

87 is not 90 or more, but it is 80 or more, so the output is **Very Good!**. The later conditions are not tested after a match.

Related idea:

- Order matters. If you checked `>= 50` first, a score of 87 would never reach “Very Good”.
- `>=` means greater than or equal. `>` would exclude the exact number.
- One-line `if` without braces is allowed for a single statement. The `else` in this file uses braces. Using braces for every branch is safer as the program grows.
- Comparison operators you will reuse: `==` (equal value), `===` (equal value **and** type), `!=`, `<`, `>`, `<=`, `>=`.

### 7. Switch

`switch` chooses among several **cases**. I used `switch (true)` so each case can be a **condition** (the same grade rules as if-else), not only an exact value like 87 or 10.

For `$marks_switch = 10`, none of the 90 / 80 / 50 cases match, so **`default`** runs: **You're Failed!**.

`break` stops the switch after a matching case. Without `break`, PHP would continue into the next case (**fall-through**).

Related idea:

- A classic `switch ($marks)` is better when you compare **one exact value** (1, 2, 3…).
- `switch (true)` is a way to write **ranges**, similar to if-elseif. If-else is often clearer for ranges; I practiced both so I can see they can solve the same grading problem.
- `default` is the backup when nothing else matches, like `else`.

---

## Extra Notes Linked to This Topic

- **Comments:** lines starting with `//` are for humans. PHP ignores them. I used comments to label each task.
- **Concatenation:** the dot `.` joins strings. Commas in `echo` print several arguments. Both appeared in this week’s ideas (`echo` with comma for age).
- **Client vs server errors:** a missing semicolon or a wrong tag shows as a PHP error. A missing `<br>` only affects layout.
- **Security (preview):** never trust data from a form without checking it. Next modules cover forms and validation; this week’s values are written in the file itself.

---

## What I Learned This Week

- PHP runs on the server between `<?php` and `?>`.
- `echo` and `print` show output in the browser.
- Variables (`$name`) can change; constants (`AGE`) stay fixed.
- `if` / `elseif` / `else` pick the first true condition.
- `switch` with `break` and `default` can follow the same grade rules.
- The same idea (grading) can be written in more than one way.

---

## How to Run

1. Start **Apache** in XAMPP.
2. Open:

```
http://localhost/CA2313/WEEK%201/home.php
```

---

## Folder

```
WEEK 1/
├── README.md
├── home.php
└── Shots/
    └── (screenshots + screenshot README)
```

---

*Mohamed Aden Abukar · Week 1 · PHP Basics*
