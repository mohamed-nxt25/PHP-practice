<?php
require_once "functions.php";

// All error messages are stored in this array
$errors = array();

// 1. Read the form data ($_POST)
$fullName   = getInput("full_name");
$employeeId = getInput("employee_id");
$gender     = getInput("gender");
$department = getInput("department");
$type       = getInput("employment_type");
$basic      = getInput("basic_salary");
$allowance  = getInput("allowance");
$deduction  = getInput("deduction");
$years      = getInput("years_of_service");

// 2. Validation
if (empty($fullName)) {
    $errors[] = "Employee Full Name is required.";
}
if (empty($employeeId)) {
    $errors[] = "Employee ID is required.";
}
if (!in_array($gender, $genders)) {
    $errors[] = "Please select a Gender.";
}
if (!in_array($department, $departments)) {
    $errors[] = "Please select a Department.";
}
if (!in_array($type, $employmentTypes)) {
    $errors[] = "Please select an Employment Type.";
}
if ($basic == "" || $basic <= 0) {
    $errors[] = "Basic Salary must be greater than zero.";
}
if ($allowance == "" || $allowance < 0) {
    $errors[] = "Allowance must be zero or more.";
}
if ($deduction == "" || $deduction < 0) {
    $errors[] = "Deduction must be zero or more.";
}
if ($years == "" || $years < 0 || $years != (int) $years) {
    $errors[] = "Years of Service must be a whole number (0 or more).";
}
if (empty($_FILES['document']['name'])) {
    $errors[] = "Please select an employee document.";
}

// 3. Calculations (only if there are no errors)
if (empty($errors)) {
    $gross           = calculateGrossSalary($basic, $allowance);
    $bonus           = calculateBonus($basic);
    $serviceBenefit  = calculateServiceBenefit($basic, $years);
    $empAllowance    = calculateEmploymentAllowance($basic, $type);
    $totalBenefits   = $bonus + $serviceBenefit + $empAllowance;

    // Deduction cannot be more than Gross Salary + Total Benefits
    if ($deduction > $gross + $totalBenefits) {
        $errors[] = "Deduction cannot be more than " . money($gross + $totalBenefits) . ".";
    }
}

// 4. Upload the document ($_FILES)
if (empty($errors)) {
    $fileName = $_FILES['document']['name'];
    $fileSize = $_FILES['document']['size'];
    $fileType = $_FILES['document']['type'];
    $fileTmp  = $_FILES['document']['tmp_name'];
    $target   = "uploads/" . $fileName;

    if ($fileSize == 0 || $fileSize > 2 * 1024 * 1024) {
        $errors[] = "The document must be smaller than 2 MB.";
    } elseif (file_exists($target)) {
        $errors[] = "A file named \"$fileName\" already exists. Please rename it.";
    } elseif (!move_uploaded_file($fileTmp, $target)) {
        $errors[] = "The document could not be uploaded.";
    }
}

// 5. Put the results in associative arrays
if (empty($errors)) {
    $net = calculateNetSalary($gross, $totalBenefits, $deduction);

    $employee = array(
        "Employee Name"    => $fullName,
        "Employee ID"      => $employeeId,
        "Gender"           => $gender,
        "Department"       => $department,
        "Employment Type"  => $type,
        "Years of Service" => $years
    );

    $salary = array(
        "Basic Salary"         => money($basic),
        "Allowance"            => money($allowance),
        "Gross Salary"         => money($gross),
        "Bonus"                => money($bonus),
        "Service Benefit"      => money($serviceBenefit),
        "Employment Allowance" => money($empAllowance),
        "Total Benefits"       => money($totalBenefits),
        "Deduction"            => money($deduction),
        "Net Salary"           => money($net),
        "Salary Status"        => checkSalaryStatus($net),
        "Annual Salary"        => money(calculateAnnualSalary($net))
    );

    $document = array(
        "Document Name" => $fileName,
        "Document Type" => $fileType,
        "Document Size" => $fileSize . " bytes",
        "Upload Status" => "Uploaded Successfully"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Results</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
            min-height: 100vh;
            padding: 45px 20px;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 35px;
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.07);
        }

        h1 {
            font-size: 30px;
            font-weight: 750;
            color: #172554;
            margin-bottom: 22px;
            padding-bottom: 18px;
            border-bottom: 2px solid #edf1f7;
            letter-spacing: -0.6px;
        }

        .success {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            margin-bottom: 28px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 5px solid #10b981;
            border-radius: 10px;
            color: #065f46;
            font-size: 15px;
            font-weight: 600;
        }

        .error {
            padding: 20px 24px;
            margin-bottom: 25px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-left: 5px solid #e11d48;
            border-radius: 10px;
            color: #9f1239;
        }

        .error ul {
            padding-left: 22px;
        }

        .error li {
            padding: 4px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 0 30px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            font-size: 14px;
        }

        th {
            padding: 15px 20px;
            background: #1e3a8a;
            color: #ffffff;
            font-size: 15px;
            font-weight: 650;
            text-align: left;
            letter-spacing: 0.2px;
        }

        td {
            padding: 13px 20px;
            border-bottom: 1px solid #edf1f7;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        tr:last-child td {
            border-bottom: none;
        }

        td:first-child {
            width: 43%;
            color: #475569;
            font-weight: 600;
            background: #f8fafc;
        }

        td:last-child {
            color: #0f172a;
            font-weight: 500;
        }

        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        a:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }

        a:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 3px;
        }
    </style>
</head>

<body>

<div class="container">

<?php if (!empty($errors)) { ?>

    <h1>Registration Failed</h1>
    <div class="error">
        <ul>
            <?php foreach ($errors as $e) { ?>
                <li><?php echo $e; ?></li>
            <?php } ?>
        </ul>
    </div>

<?php } else { ?>

    <h1>Employee Results</h1>
    <div class="success">The employee was registered successfully.</div>

    <table>
        <tr><th colspan="2">Employee Information</th></tr>
        <?php foreach ($employee as $key => $value) { ?>
            <tr><td><?php echo $key; ?></td><td><?php echo $value; ?></td></tr>
        <?php } ?>

        <tr><th colspan="2">Salary Details</th></tr>
        <?php foreach ($salary as $key => $value) { ?>
            <tr><td><?php echo $key; ?></td><td><?php echo $value; ?></td></tr>
        <?php } ?>

        <tr><th colspan="2">Uploaded Document</th></tr>
        <?php foreach ($document as $key => $value) { ?>
            <tr><td><?php echo $key; ?></td><td><?php echo $value; ?></td></tr>
        <?php } ?>
    </table>

<?php } ?>

    <a href="index.html">&larr; Back to the form</a>
</div>

</body>
</html>
