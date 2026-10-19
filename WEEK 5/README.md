# Week 5 — PHP File Uploads and Choice Controls

This folder demonstrates a PHP form for uploading a file and introduces the theory behind single-choice and multiple-choice form controls. The goal is to understand how a browser sends form data and how PHP receives and processes it.

## Topics

- HTML forms and the POST method
- File upload form encoding
- PHP's `$_FILES` and `$_POST` superglobals
- Temporary upload files and moving an uploaded file
- File names, extensions, sizes, and destination paths
- Single-choice and multiple-choice dropdowns
- Validation and safe handling of user input

## 1. The Form and POST Requests

The form in `home.php` submits to the same page using the POST method. POST sends form values in the request body rather than adding them to the page URL. PHP makes ordinary submitted controls available through `$_POST`, using each control's `name` as its key.

The form has a file control named `stdImage` and a text control named `file_name`. The first lets the user choose a local file; the second supplies the name to use for the saved file. The submit control sends the form.

## 2. File Upload Encoding

File data needs a special form encoding. The form uses `multipart/form-data`, which allows the browser to send the file contents as well as the other form values. Without this encoding, PHP will not receive the uploaded file as expected.

The file control's `name` determines the key PHP uses in `$_FILES`. For this form, the upload information is available under `$_FILES['stdImage']`.

## 3. The `$_FILES` Information

When a file is uploaded, PHP provides an array of information about it. The example displays:

- **Original name:** the file name supplied by the browser.
- **Type:** the MIME type reported by the browser. This value is user-controlled and must not be trusted as proof of a file's actual contents.
- **Size:** the file size in bytes.
- **Temporary name:** the path where PHP temporarily stored the uploaded file.

The temporary file is not the permanent destination. It must be moved to a chosen destination during the request if it is to be retained.

## 4. Choosing the Destination Name

The example separates the original file name at the period and takes the last part as the extension. It combines that extension with the name entered in the form, then builds a destination path on the `D:` drive.

This demonstrates how a submitted name can be used to rename a file, but it is not safe as-is for a real upload feature. The entered name is not validated or sanitized, and the destination path is fixed to a particular computer. A production implementation should use a configured destination that exists, restrict the allowed file types using server-side checks, and generate or sanitize the stored name to prevent path manipulation and unsafe file names. The original extension alone does not prove that the file contents are safe.

## 5. Checking for an Existing File and the Size

Before moving the upload, the example checks whether a file already exists at the destination. If it does, the example reports that the file already exists instead of replacing it.

The size check compares the upload size in bytes with `10 * 1024`, which is 10 KiB. Files larger than that limit are rejected. This is an application-level check; PHP and the web server also have upload-size limits that may prevent a file from reaching the script at all.

For robust handling, check the upload error status in `$_FILES` before using the temporary file. Also consider filename collisions that can occur if two requests attempt to create the same destination between the existence check and the move.

## 6. Moving the Uploaded File

`move_uploaded_file()` checks that the source is a file uploaded through PHP and attempts to move it from PHP's temporary directory to the destination. The example reports success when the move succeeds and an error message when it fails.

The destination directory must exist and be writable by the account running PHP. A failed move should be treated as an upload failure, not as a successful save.

## 7. Single Choice

A single-choice control lets the user select exactly one option from a list. In the requested example, a dropdown named `pob` represents a person's place of birth, with Muqdisho, Hargeysa, Kismayo, and Marko as choices.

Because the control has one name and does not enable multiple selection, the browser submits one selected value. PHP reads that value from `$_POST['pob']`. A check for a non-empty submitted value can be used before displaying it.

Single-choice controls are useful when one answer is appropriate, such as a place of birth, a country, or a preferred category. If the choice is required, validate on the server that the submitted value is one of the allowed options; a user can alter a request instead of using the visible dropdown.

## 8. Multiple Choice

A multiple-choice control lets the user select more than one option from a list. In the requested example, the residence dropdown uses the same four city options and allows multiple selections.

The control's name ends with square brackets (`residence[]`). This tells PHP to collect the selected values as an array in `$_POST['residence']`. The PHP handler should first check that the submitted value exists and is an array, then process each selected value. When displayed, the values can be joined with commas for readability.

Multiple-choice controls are useful when several answers may apply, such as current residences or areas of interest. No selection may mean that the corresponding POST field is absent, so the handler should allow for that case. Validate every submitted array item against the permitted options rather than assuming the browser only sent valid choices.

## 9. Safe Output and Validation

Values received from a form are untrusted, even when they came from a dropdown. Before placing submitted text into HTML, escape it with an HTML-escaping function such as PHP's `htmlspecialchars()` to prevent the browser from interpreting it as markup or script.

Validation and escaping serve different purposes:

- **Validation** checks whether a value is allowed and makes sense for the application.
- **Escaping** makes a value safe for the context where it is displayed.

For uploads, validate the upload status, size, allowed content type, and destination name on the server. Do not rely only on browser controls or browser-supplied file metadata.

## Current Example Scope

`home.php` currently demonstrates file upload handling. The single-choice place-of-birth dropdown and multiple-choice residence dropdown described above are the requested form concepts; they are not currently present in that file. The same form can include both controls, and PHP can process their submitted values alongside the uploaded file.

## How to Run

1. Start Apache in XAMPP.
2. Open the Week 5 page at `http://localhost/CA2313/WEEK%205/home.php`.
3. To test the upload example, choose a small file and provide a destination name. The configured destination in the example is `D:/University/php/`, which must exist and be writable; change it to an appropriate location for your environment before relying on uploads.

---

*Week 5 · PHP file uploads and form choice controls*
