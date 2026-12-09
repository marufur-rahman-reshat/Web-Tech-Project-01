<?php
$adminNameError = $adminIdError = $employeeIdError = "";
$adminEmailError = $adminPhoneError = $departmentError = "";
$adminPasswordError = $confirmAdminPasswordError = $adminTermsError = "";
$successMessage = "";

if (isset($_POST["Reg"])) {
    $adminName = trim($_POST["adminName"] ?? "");
    $adminId = trim($_POST["adminId"] ?? "");
    $employeeId = trim($_POST["employeeId"] ?? "");
    $adminEmail = trim($_POST["adminEmail"] ?? "");
    $adminPhone = trim($_POST["adminPhone"] ?? "");
    $department = $_POST["department"] ?? "";
    $password = $_POST["adminPassword"] ?? "";
    $confirm = $_POST["confirmAdminPassword"] ?? "";
    $terms = $_POST["adminTerms"] ?? "";

    if (empty($adminName)) $adminNameError = "Admin name cannot be empty";
    else if (!preg_match("/^[A-Za-z ]+$/", $adminName)) $adminNameError = "Name should contain only letters";

    if (empty($adminId)) $adminIdError = "Admin ID cannot be empty";
    else if (!preg_match("/^ADM[0-9]{4}$/", $adminId)) $adminIdError = "Admin ID must be like ADM1234";

    if (empty($employeeId)) $employeeIdError = "Employee ID cannot be empty";
    else if (!preg_match("/^EMP[0-9]{4}$/", $employeeId)) $employeeIdError = "Employee ID must be like EMP1234";

    if (empty($adminEmail)) $adminEmailError = "Email cannot be empty";
    else if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) $adminEmailError = "Please enter a valid email address";

    if (empty($adminPhone)) $adminPhoneError = "Phone number cannot be empty";
    else if (!preg_match("/^01[3-9][0-9]{8}$/", $adminPhone)) $adminPhoneError = "Enter a valid 11-digit phone number";

    if (empty($department)) $departmentError = "Please select your department";

    if (empty($password)) $adminPasswordError = "Password cannot be empty";
    else if (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password))
        $adminPasswordError = "Password must contain 8 characters, one capital letter and one number";

    if (empty($confirm)) $confirmAdminPasswordError = "Please confirm your password";
    else if ($password != $confirm) $confirmAdminPasswordError = "Passwords do not match";

    if (empty($terms)) $adminTermsError = "Please accept the confirmation";

    if ($adminNameError == "" && $adminIdError == "" && $employeeIdError == "" &&
        $adminEmailError == "" && $adminPhoneError == "" && $departmentError == "" &&
        $adminPasswordError == "" && $confirmAdminPasswordError == "" && $adminTermsError == "") {
        $successMessage = "Admin Registration Successful!";
    }
}
?>