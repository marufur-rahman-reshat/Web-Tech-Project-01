<?php
$categoryError = "";
$emailError = "";
$passwordError = "";
$successMessage = "";

if (isset($_POST["Login"])) {
    $category = $_POST["category"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($category)) {
        $categoryError = "Please select a user category";
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address";
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty";
    } else if (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters";
    }

    if ($categoryError == "" && $emailError == "" && $passwordError == "") {
        $successMessage = "Login Successful!";
    }
}
?>