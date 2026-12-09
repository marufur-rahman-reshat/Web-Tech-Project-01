<?php
$nameError = $emailError = $phoneError = $genderError = $addressError = "";
$usernameError = $passwordError = $confirmError = $orgnameError = "";
$eventError = $experienceError = $skillsError = $termsError = "";
$successMessage = "";

if (isset($_POST["Reg"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $orgname = trim($_POST["orgname"] ?? "");
    $eventtype = $_POST["eventtype"] ?? "";
    $experience = $_POST["experience"] ?? "";
    $skills = $_POST["skills"] ?? [];
    $terms = $_POST["terms"] ?? "";

    if (empty($name)) $nameError = "Name cannot be empty";
    else if (!preg_match("/^[A-Za-z ]+$/", $name)) $nameError = "Name should contain only letters";

    if (empty($email)) $emailError = "Email cannot be empty";
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailError = "Please enter a valid email address";

    if (empty($phone)) $phoneError = "Phone cannot be empty";
    else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) $phoneError = "Enter a valid 11-digit phone number";

    if (empty($gender)) $genderError = "Please select your gender";

    if (empty($address)) $addressError = "Address cannot be empty";
    else if (strlen($address) < 10) $addressError = "Address must contain at least 10 characters";

    if (empty($username)) $usernameError = "Username cannot be empty";
    else if (strlen($username) < 4) $usernameError = "Username must contain at least 4 characters";

    if (empty($password)) $passwordError = "Password cannot be empty";
    else if (strlen($password) < 6 || !preg_match("/[0-9]/", $password))
        $passwordError = "Password must contain 6 characters and one number";

    if (empty($confirm)) $confirmError = "Please confirm your password";
    else if ($password != $confirm) $confirmError = "Passwords do not match";

    if (empty($orgname)) $orgnameError = "Organization name cannot be empty";
    else if (strlen($orgname) < 3) $orgnameError = "Organization name must contain at least 3 characters";

    if (empty($eventtype)) $eventError = "Please select event type";
    if (empty($experience)) $experienceError = "Please select experience";
    if (count($skills) < 2) $skillsError = "Please select at least 2 skills";
    if (empty($terms)) $termsError = "Please accept Terms and Conditions";

    if ($nameError == "" && $emailError == "" && $phoneError == "" && $genderError == "" &&
        $addressError == "" && $usernameError == "" && $passwordError == "" && $confirmError == "" &&
        $orgnameError == "" && $eventError == "" && $experienceError == "" && $skillsError == "" && $termsError == "") {
        $successMessage = "Organizer Registration Successful!";
    }
}
?>