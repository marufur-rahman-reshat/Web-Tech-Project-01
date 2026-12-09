<?php
$nameError = $emailError = $phoneError = $dobError = $genderError = "";
$addressError = $usernameError = $passwordError = $confirmError = "";
$cityError = $eventError = $guestsError = $budgetError = $interestsError = $termsError = "";
$successMessage = "";

if (isset($_POST["Reg"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $city = $_POST["city"] ?? "";
    $eventtype = $_POST["eventtype"] ?? "";
    $guests = $_POST["guests"] ?? "";
    $budget = $_POST["budget"] ?? "";
    $interests = $_POST["interests"] ?? [];
    $terms = $_POST["terms"] ?? "";

    if (empty($name)) $nameError = "Name cannot be empty";
    else if (!preg_match("/^[A-Za-z ]+$/", $name)) $nameError = "Name should contain only letters";

    if (empty($email)) $emailError = "Email cannot be empty";
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailError = "Please enter a valid email address";

    if (empty($phone)) $phoneError = "Phone cannot be empty";
    else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) $phoneError = "Enter a valid 11-digit phone number";

    if (empty($dob)) $dobError = "Date of birth is required";
    else if (strtotime($dob) > time()) $dobError = "Date of birth cannot be in the future";
    else if (date_diff(date_create($dob), date_create("today"))->y < 18) $dobError = "You must be at least 18 years old";

    if (empty($gender)) $genderError = "Please select your gender";

    if (empty($address)) $addressError = "Address cannot be empty";
    else if (strlen($address) < 10) $addressError = "Address must contain at least 10 characters";

    if (empty($username)) $usernameError = "Username cannot be empty";
    else if (strlen($username) < 4) $usernameError = "Username must contain at least 4 characters";

    if (empty($password)) $passwordError = "Password cannot be empty";
    else if (strlen($password) < 6 || !preg_match("/[0-9]/", $password))
        $passwordError = "Password must contain at least 6 characters and one number";

    if (empty($confirm)) $confirmError = "Please confirm your password";
    else if ($password != $confirm) $confirmError = "Passwords do not match";

    if (empty($city)) $cityError = "Please select your city";
    if (empty($eventtype)) $eventError = "Please select an event type";

    if (empty($guests)) $guestsError = "Please enter number of guests";
    else if (!is_numeric($guests) || $guests < 1) $guestsError = "Number of guests must be at least 1";

    if (empty($budget)) $budgetError = "Please select your budget range";
    if (empty($interests)) $interestsError = "Please select at least one interest";
    if (empty($terms)) $termsError = "Please accept Terms and Conditions";

    if ($nameError == "" && $emailError == "" && $phoneError == "" && $dobError == "" &&
        $genderError == "" && $addressError == "" && $usernameError == "" && $passwordError == "" &&
        $confirmError == "" && $cityError == "" && $eventError == "" && $guestsError == "" &&
        $budgetError == "" && $interestsError == "" && $termsError == "") {
        $successMessage = "Customer Registration Successful!";
    }
}
?>
