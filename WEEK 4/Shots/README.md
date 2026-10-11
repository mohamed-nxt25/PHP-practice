# Week 4 — PHP Screenshots

This folder contains screenshots of my Week 4 PHP practice for **Web Application Development — PHP & MySQL**.

**Student:** Mohamed Aden Abukar  
**Practice files:** `form.php`, `home.php`, and `index.php`

The screenshots show the important code sections for styling and creating a form, receiving POST data, validating an input, including another PHP file, and using a static local variable.

---

# PHP Forms, Functions, and `include`

## 1. Form Styling

### Screenshot Name

`01 - Style.png`

### Description

This screenshot shows the CSS in the `<style>` section of `form.php`. The rules set the page font and margins, center the form with a maximum width, arrange labels and inputs, and style the submit and reset buttons. The `:hover` rules change the button color when the pointer is over them.

CSS affects how the form looks; it does not read or validate the submitted data.

### Screenshot

![Form CSS styling](01%20-%20Style.png)

---

## 2. Form Inputs and Labels

### Screenshot Name

`02 - input & Labels.png`

### Description

This screenshot shows PHP `echo` statements that generate the form's HTML in `form.php`.

The form uses `method='post'`. Its controls include a username text input, a required password input, a textarea, two gender radio buttons, and reset and submit buttons. Each control has a `name` used as a key when PHP reads the submitted values from `$_POST`. The two radio buttons share `name='gender'`, which lets the user choose one of the two values.

The `id` attribute identifies a control, while a label's `for` attribute links the label to that control.

### Screenshot

![Form input and label code](02%20-%20input%20%26%20Labels.png)

---

## 3. Reading Submitted POST Values

### Screenshot Name

`03 - POST.png`

### Description

This screenshot shows `form.php` reading the submitted username, password, textarea content, and gender with `$_POST`, then displaying them using `echo`.

The keys (`user`, `password`, `textarea`, and `gender`) match the controls' `name` attributes. Since the form has no `action`, it submits to the current page by default.

This is a practice example: the code reads the values directly, so an initial page visit before submitting the form may produce warnings for missing `$_POST` keys. Production code should check the request method and verify each key exists before using it. It should also never display passwords or echo untrusted input without escaping it.

### Screenshot

![Reading submitted POST values](03%20-%20POST.png)

---

## 4. Username Validation

### Screenshot Name

`04 - Validation.png`

### Description

This screenshot shows the validation section in `form.php`. `empty($_POST['user'])` checks whether the username value is missing or empty. If it is, the code displays `"User is required"`.

This is a basic server-side check for only the username. The password's HTML `required` attribute is a browser-side check and should not replace server-side validation.

### Screenshot

![Username validation code](04%20-%20Validation.png)

---

## 5. Including a File and Checking a Function

### Screenshot Name

`05 - Include & Validation concept.png`

### Description

This screenshot shows the relevant code in `index.php`.

- `include 'home.php';` loads and executes `home.php`, making the `sums()` function available. It also runs the three calls to `sums()` written in `home.php`.
- `sums();` is called once more from `index.php`.
- `function_exists('sums')` checks whether the function has been defined, and the `if` statement displays the appropriate message.

Because the included file and `index.php` run in the same request, the static counter continues from the three calls in `home.php` to the additional call in `index.php`.

### Screenshot

![Include and function check code](05%20-%20Include%20%26%20Validation%20concept.png)

---

## 6. Static Local Variable

### Screenshot Name

`06 - Local Variables.png`

### Description

This screenshot shows the `sums()` function in `home.php`.

The local variable `$x` is declared with `static` and initialized to `0`. Each call increments it and prints the new value. Unlike a regular local variable, a static local variable keeps its value between calls during the same PHP request. Therefore, the three calls shown in `home.php` print `1`, `2`, and `3`. A new request starts the variable over at `0`.

### Screenshot

![Static local variable and function calls](06%20-%20Local%20Variables.png)

---

## Screenshot List

| File Name | Concept |
| --- | --- |
| `01 - Style.png` | CSS styling for the form and buttons |
| `02 - input & Labels.png` | Form controls, labels, and POST method |
| `03 - POST.png` | Reading and displaying submitted values |
| `04 - Validation.png` | Checking if the username is empty |
| `05 - Include & Validation concept.png` | Including `home.php` and checking for `sums()` |
| `06 - Local Variables.png` | Function calls and a static local variable |

---

*Mohamed Aden Abukar · Week 4 · PHP Forms and Code Reuse*
