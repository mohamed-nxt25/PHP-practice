<?php

// Indexed arrays (Chapter 3) - used to build the form and to validate it
$departments     = array("Human Resources", "Finance", "Information Technology", "Administration");
$genders         = array("Male", "Female");
$employmentTypes = array("Full-Time", "Part-Time");

// Read one form field from $_POST (returns "" if the field was not sent)
function getInput($name)
{
    if (isset($_POST[$name])) {
        return trim($_POST[$name]);
    }
    return "";
}

// Gross Salary = Basic Salary + Allowance
function calculateGrossSalary($basic, $allowance)
{
    return $basic + $allowance;
}

// Bonus: $1000 or more = 10%, $500 or more = 5%, else 0
function calculateBonus($basic)
{
    if ($basic >= 1000) {
        return $basic * 0.10;
    } elseif ($basic >= 500) {
        return $basic * 0.05;
    }
    return 0;
}

// Service Benefit: 5+ years = 8%, 3+ years = 5%, else 0
function calculateServiceBenefit($basic, $years)
{
    if ($years >= 5) {
        return $basic * 0.08;
    } elseif ($years >= 3) {
        return $basic * 0.05;
    }
    return 0;
}

// Employment Allowance: Full-Time = 6%, Part-Time = 3%
function calculateEmploymentAllowance($basic, $type)
{
    if ($type == "Full-Time") {
        return $basic * 0.06;
    }
    return $basic * 0.03;
}

// Net Salary = Gross Salary + Total Benefits - Deduction
function calculateNetSalary($gross, $benefits, $deduction)
{
    return $gross + $benefits - $deduction;
}

// Salary Status: $1500 or more = High, $800 or more = Medium, else Low
function checkSalaryStatus($net)
{
    if ($net >= 1500) {
        return "High Salary";
    } elseif ($net >= 800) {
        return "Medium Salary";
    }
    return "Low Salary";
}

// Annual Salary - $months has a DEFAULT value of 12
function calculateAnnualSalary($net, $months = 12)
{
    return $net * $months;
}

// decimal last 2 digit check
function money($amount)
{
    return "$" . number_format($amount, 2);
}
?>
