# Week 4 — PHP Forms, Functions, and `include`

**Student:** Mohamed Aden Abukar  
**Course:** Web Application Development — PHP & MySQL  
**Practice files:** `form.php`, `home.php`, and `index.php`

This week I practiced creating a form with PHP-generated HTML, reading submitted form values, defining a function, and sharing that function between PHP files with `include`.

---

## What I Practiced

- Building a form with text, password, textarea, radio, reset, and submit controls.
- Receiving submitted values through PHP's `$_POST` array.
- Checking whether an input is empty.
- Creating and calling a function with a `static` local variable.
- Including another PHP file and checking whether a function exists.

---

## Major Concepts

### 1. Creating a form with `echo`

In `form.php`, PHP's `echo` statements write HTML markup to the page. The form uses `method='post'`, so the browser sends its submitted values in the HTTP POST request rather than putting them in the URL.

Each control has a `name` attribute. That name is used as the key in `$_POST` after submission: for example, `name='user'` corresponds to `$_POST['user']`. The `id` attribute identifies an HTML element, and labels use `for` to associate with an element's `id`.

The form includes:

- A text input for the username.
- A password input for the password.
- A textarea for longer text.
- Two radio buttons that share the `gender` name, so the user can choose one value.
- A reset button that clears the form controls, and a submit button that sends the form.

The CSS in the `<style>` section controls the page and form appearance, including spacing, input sizes, and button hover colors. CSS styles the form but does not perform PHP validation.

### 2. Reading values with `$_POST`

After the form is submitted, `form.php` reads the values with expressions such as `$_POST['user']` and displays them with `echo`. The keys match the controls' `name` attributes.

Because the form and its processing code are in the same file and no `action` is specified, the browser submits the form to the current page by default. The initial page load, however, is not a POST submission. In the current example, directly reading `$_POST` keys before they have been submitted can produce PHP warnings. A more complete form handler checks that the request is a POST and that each key is set before reading it.

### 3. Basic validation with `empty()`

The code uses `empty($_POST['user'])` to check whether the username is missing or empty, then prints `"User is required"` when the check is true.

This is only a basic server-side check for the username. The password control's HTML `required` attribute asks the browser to require a value, but browser checks can be bypassed; important validation must also happen on the server. The gender radio buttons are not required, and the current PHP validation does not check them.

**Safety note:** This is a form-handling practice example, not a secure login or registration system. It prints the password back onto the page and echoes submitted text without escaping it. Real applications must never display a user's password, should escape untrusted output (for example, with `htmlspecialchars()`), and should validate submitted data on the server.

### 4. Defining and calling `sums()` with a `static` variable

`home.php` defines the `sums()` function. Inside it, `$x` is declared as `static` and initialized to `0`. A static local variable keeps its value between calls to that function during the same PHP request.

Each call increments `$x` and prints it. `home.php` calls `sums()` three times, so including this file outputs `123`. If the function were called again in that same request, it would continue with the next value. A new web request starts the variable over at `0`.

### 5. Sharing code with `include`

`index.php` runs `include 'home.php';`. PHP loads and executes `home.php` at that point in the script. This defines `sums()` and also runs the three calls already written in `home.php`.

After the include, `index.php` prints a message and calls `sums()` again. Since it is still the same request, the static `$x` continues from `3` and the extra call prints `4`.

`include` is useful for reusing code, but it also executes the included file's top-level statements. In this example, that means including `home.php` both makes the function available and produces its `123` output. If a file should only provide function definitions, keep executable example calls separate from those definitions.

### 6. Checking with `function_exists()`

After including `home.php`, `index.php` uses `function_exists('sums')` to check whether PHP knows about a function with that name. It prints `"Function exists"` when the check is true and `"Function does not exist"` otherwise.

Here the check is true because the include defined `sums()` before the condition runs. This function can help avoid calling an undefined function, though code usually also needs to handle a failed or missing include explicitly.

---

## How the Files Work Together

1. Open `form.php` to display and submit the form. After submission, the PHP code reads the POST values and performs its username check.
2. Open `index.php` to include and execute `home.php`.
3. `home.php` defines `sums()` and calls it three times (`1`, `2`, `3`).
4. `index.php` calls it once more (`4`) and checks that the function exists.

The form example and the function/include example are separate: `index.php` does not include or process `form.php`.

---

## What I Learned This Week

- A form control's `name` becomes the key used to read its submitted value from `$_POST`.
- The POST method sends form data in the request body, and the same page can display and process a form.
- `empty()` can provide a simple validation check, but server-side handling should also check that input keys exist.
- A `static` local variable retains its value between function calls in the same request.
- `include` loads and executes another PHP file, making its function definitions available to the including file.
- `function_exists()` checks whether a named function has been defined.
- User input needs validation and safe output handling; a practice form is not a secure authentication system.

---

## How to Run

1. Start **Apache** in XAMPP.
2. Open the form:

```
http://localhost/CA2313/WEEK%204/form.php
```

3. Open the include/function example:

```
http://localhost/CA2313/WEEK%204/index.php
```

---

## Folder

```
WEEK 4/
├── README.md
├── form.php
├── home.php
└── index.php
```

---

*Mohamed Aden Abukar · Week 4 · PHP Forms and Code Reuse*
