<?php include "../control/manager_control.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manager Registration</title>
    <link rel="stylesheet" href="../CSS/ManagerReg.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Event Management System</h1>
        <p>Your Events, Our Responsibility</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="home.html">Home</a>
        <a href="login.php">Login</a>
        <a href="customer.php">Customer Registration</a>
        <a href="organizer.php">Organizer Registration</a>
        <a href="manager.php" class="active">Manager Registration</a>
        <a href="admin.php">Admin Registration</a>
    </nav>

    <!-- Main Section -->
    <main>

        <div class="form-container">

            <!-- Form Heading -->
            <div class="form-heading">
                <h2>Manager Registration</h2>
                <p>Register as a manager of the Event Management System.</p>
            </div>

            <form action="" method="POST">

                <!-- Personal Information -->
                <fieldset>
                    <legend>Personal Information</legend>

                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name">
                    <p id="nameError" class="error"><?php echo $nameError; ?></p>

                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" placeholder="Enter your email address">
                    <p id="emailError" class="error"><?php echo $emailError; ?></p>

                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX">
                    <p id="phoneError" class="error"><?php echo $phoneError; ?></p>

                    <label>Gender</label>

                    <div class="option-group">
                        <label>
                            <input type="radio" id="male" name="gender" value="Male">
                            Male
                        </label>

                        <label>
                            <input type="radio" id="female" name="gender" value="Female">
                            Female
                        </label>

                        <label>
                            <input type="radio" id="other" name="gender" value="Other">
                            Other
                        </label>
                    </div>

                    <p id="genderError" class="error"><?php echo $genderError; ?></p>

                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your address"></textarea>
                    <p id="addressError" class="error"><?php echo $addressError; ?></p>

                </fieldset>

                <!-- Account Information -->
                <fieldset>
                    <legend>Account Information</legend>

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Create a username">
                    <p id="usernameError" class="error"><?php echo $usernameError; ?></p>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password">
                    <p id="passwordError" class="error"><?php echo $passwordError; ?></p>

                    <label for="confirm">Confirm Password</label>
                    <input type="password" id="confirm" name="confirm" placeholder="Confirm your password">
                    <p id="confirmError" class="error"><?php echo $confirmError; ?></p>

                </fieldset>

                <!-- Professional Information -->
                <fieldset>
                    <legend>Professional Information</legend>

                    <label for="qualification">Educational Qualification</label>

                    <select id="qualification" name="qualification">
                        <option value="">Select your qualification</option>
                        <option value="HSC">HSC</option>
                        <option value="Bachelor">Bachelor's Degree</option>
                        <option value="Masters">Master's Degree</option>
                        <option value="Other">Other</option>
                    </select>

                    <p id="qualificationError" class="error"><?php echo $qualificationError; ?></p>

                    <label for="experience">Work Experience</label>

                    <select id="experience" name="experience">
                        <option value="">Select your experience</option>
                        <option value="Fresher">No Experience</option>
                        <option value="1-2 years">1-2 Years</option>
                        <option value="3-5 years">3-5 Years</option>
                        <option value="5+ years">More than 5 Years</option>
                    </select>

                    <p id="experienceError" class="error"><?php echo $experienceError; ?></p>

                    <label>Management Skills</label>

                    <div class="option-group">
                        <label>
                            <input type="checkbox" id="planning" name="skills[]" value="Event Planning">
                            Event Planning
                        </label>

                        <label>
                            <input type="checkbox" id="communication" name="skills[]" value="Communication">
                            Communication
                        </label>

                        <label>
                            <input type="checkbox" id="teamwork" name="skills[]" value="Teamwork">
                            Teamwork
                        </label>
                    </div>

                    <p id="skillsError" class="error"><?php echo $skillsError; ?></p>

                </fieldset>

                <!-- Terms and Conditions -->
                <div class="terms-section">
                    <label>
                        <input type="checkbox" id="terms" name="terms">
                        I agree to the Terms and Conditions.
                    </label>

                    <p id="termsError" class="error"><?php echo $termsError; ?></p>
                </div>

                <!-- Buttons -->
                <div class="button-group">
                    <input type="submit" name="Reg" value="Register">
                    <input type="reset" value="Clear Form">
                </div>

                <p id="successMessage"><?php echo $successMessage; ?></p>

            </form>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
