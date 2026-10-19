# Week 5 — PHP Screenshots

This folder contains screenshots of my Week 5 PHP practice for **Web Application Development — PHP & MySQL**.

**Student:** Mohamed Aden Abukar  
**Practice file:** `home.php`

The screenshots show the file-upload form and the PHP code that reads the uploaded file details, checks the destination and file size, and attempts to save the file.

---

# PHP File Upload

## 1. Creating the Upload Form

### Screenshot Name

`01 - forms.png`

### Description

This screenshot shows the HTML form in `home.php`. The form uses `method="POST"` to submit data to the same page and `enctype="multipart/form-data"` so the browser can send file contents with the other form values.

The file input is named `stdImage`, which PHP uses to find the uploaded file in `$_FILES`. The text input is named `file_name` and lets the user enter a name for the saved file. The Upload button submits the form.

### Screenshot

![File upload form](01%20-%20forms.png)

---

## 2. Reading File Information

### Screenshot Name

`02 - php Read all file.png`

### Description

This screenshot shows the PHP upload-processing code in `home.php`. It checks whether upload information is available for `stdImage`, then displays the original file name, reported file type, file size, and temporary file path from `$_FILES['stdImage']`.

The temporary path is where PHP stores the uploaded file for the current request. The code then extracts the extension from the original file name, stores the temporary path in `$tempFile`, and builds a destination path from the entered name and extension.

The example uses a fixed destination directory, `D:/University/php/`. That folder must exist and be writable for the move to succeed. The file type reported by the browser and the original extension should not be treated as proof that a file is safe.

### Screenshot

![Reading uploaded file information](02%20-%20php%20Read%20all%20file.png)

---

## 3. Checking and Saving the File

### Screenshot Name

`03 - checking.png`

### Description

This screenshot shows the checks performed before the upload is saved:

- `file_exists()` checks whether a file with the destination name is already present. If it is, the page reports that the file already exists.
- The file size is compared with `10 * 1024`, which is 10 KiB. A larger file is rejected.
- If the destination is unused and the file is within the limit, `move_uploaded_file()` attempts to move it from PHP's temporary upload directory to the final destination.
- The page reports whether the move succeeded or failed.

For a real upload feature, also check the upload error status, validate the file content and allowed types on the server, and validate or generate the destination name. The submitted name and browser-provided file information are untrusted input.

### Screenshot

![Checking and moving the uploaded file](03%20-%20checking.png)

---

## Screenshot List

| File Name | Concept |
| --- | --- |
| `01 - forms.png` | Form controls, POST submission, and multipart file encoding |
| `02 - php Read all file.png` | Reading upload details and constructing a destination path |
| `03 - checking.png` | Checking for an existing file and size, then moving the upload |

---

*Mohamed Aden Abukar · Week 5 · PHP File Upload*
