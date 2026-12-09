<?php include "../control/organizer_control.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Registration</title>
    <link rel="stylesheet" href="../CSS/OrgRegistration.css">
</head>
<body>

    <header>
        <h1>Event Management System</h1>
        <p>Your Events, Our Responsibility</p>
    </header>

    <nav>
        <a href="home.html">Home</a>
        <a href="login.php">Login</a>
        <a href="customer.php">Customer Registration</a>
        <a href="organizer.php" class="active">Organizer Registration</a>
        <a href="manager.php">Manager Registration</a>
        <a href="admin.php">Admin Registration</a>
    </nav>

    <main class="form-container">

        <div class="form-heading">
            <h2>Organizer Registration</h2>
            <p>Register your organization and start managing events.</p>
        </div>

        <form action="" method="POST">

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
                        <input type="radio" name="gender" value="Male"> Male
                    </label>

                    <label>
                        <input type="radio" name="gender" value="Female"> Female
                    </label>

                    <label>
                        <input type="radio" name="gender" value="Other"> Other
                    </label>
                </div>
                <p id="genderError" class="error"><?php echo $genderError; ?></p>

                <label for="address">Office Address</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter your office address"></textarea>
                <p id="addressError" class="error"><?php echo $addressError; ?></p>

            </fieldset>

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

            <fieldset>
                <legend>Organization Information</legend>

                <label for="orgname">Organization Name</label>
                <input type="text" id="orgname" name="orgname" placeholder="Enter your organization name">
                <p id="orgnameError" class="error"><?php echo $orgnameError; ?></p>

                <label for="eventtype">Event Type</label>
                <select id="eventtype" name="eventtype">
                    <option value="">Select event type</option>
                    <option value="Wedding">Wedding</option>
                    <option value="Concert">Concert</option>
                    <option value="Conference">Conference</option>
                    <option value="Birthday">Birthday</option>
                    <option value="Corporate">Corporate</option>
                </select>
                <p id="eventError" class="error"><?php echo $eventError; ?></p>

                <label for="experience">Years of Experience</label>
                <select id="experience" name="experience">
                    <option value="">Select your experience</option>
                    <option value="0-1">0-1 Years</option>
                    <option value="2-5">2-5 Years</option>
                    <option value="6-10">6-10 Years</option>
                    <option value="10+">10+ Years</option>
                </select>
                <p id="experienceError" class="error"><?php echo $experienceError; ?></p>

                <label>Skills</label>
                <div class="option-group">
                    <label>
                        <input type="checkbox" name="skills[]" value="Planning"> Event Planning
                    </label>

                    <label>
                        <input type="checkbox" name="skills[]" value="Decoration"> Decoration
                    </label>

                    <label>
                        <input type="checkbox" name="skills[]" value="Marketing"> Marketing
                    </label>

                    <label>
                        <input type="checkbox" name="skills[]" value="Budgeting"> Budget Management
                    </label>
                </div>
                <p id="skillsError" class="error"><?php echo $skillsError; ?></p>

            </fieldset>

            <div class="terms">
                <label>
                    <input type="checkbox" id="terms" name="terms">
                    I agree to the Terms and Conditions.
                </label>
                <p id="termsError" class="error"><?php echo $termsError; ?></p>
            </div>

            <div class="button-group">
                <input type="submit" name="Reg" value="Register">
                <input type="reset" value="Reset">
            </div>

            <p id="successMessage"><?php echo $successMessage; ?></p>

        </form>

    </main>

    <footer>
        <p>&copy; 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
