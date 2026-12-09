<?php include "../control/customer_control.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Registration - Event Management System</title>

    <link rel="stylesheet" href="../CSS/Regcustomer.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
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
        <a href="customer.php" class="active">Customer Registration</a>
        <a href="organizer.php">Organizer Registration</a>
        <a href="manager.php">Manager Registration</a>
        <a href="admin.php">Admin Registration</a>
    </nav>

    <!-- Main Section -->
    <main>

        <div class="form-container">

            <div class="form-heading">
                <h2>Customer Registration</h2>
                <p>Create your customer account to explore and book events.</p>
            </div>

            <form action="" method="POST">

                <!-- Personal Information -->
                <fieldset>
                    <legend>Personal Information</legend>

                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                        placeholder="Enter your full name">
                    <p id="nameError" class="error"><?php echo $nameError; ?></p>

                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email"
                        placeholder="example@email.com">
                    <p id="emailError" class="error"><?php echo $emailError; ?></p>

                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                        placeholder="01XXXXXXXXX">
                    <p id="phoneError" class="error"><?php echo $phoneError; ?></p>

                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob">
                    <p id="dobError" class="error"><?php echo $dobError; ?></p>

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
                    <textarea id="address" name="address" rows="3"
                        placeholder="Enter your address"></textarea>
                    <p id="addressError" class="error"><?php echo $addressError; ?></p>

                </fieldset>

                <!-- Account Information -->
                <fieldset>
                    <legend>Account Information</legend>

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        placeholder="Choose a username">
                    <p id="usernameError" class="error"><?php echo $usernameError; ?></p>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                        placeholder="Enter your password">
                    <p id="passwordError" class="error"><?php echo $passwordError; ?></p>

                    <label for="confirm">Confirm Password</label>
                    <input type="password" id="confirm" name="confirm"
                        placeholder="Re-enter your password">
                    <p id="confirmError" class="error"><?php echo $confirmError; ?></p>

                </fieldset>

                <!-- Event Preferences -->
                <fieldset>
                    <legend>Event Preferences</legend>

                    <label for="city">Preferred City</label>
                    <select id="city" name="city">
                        <option value="">Select City</option>
                        <option value="Dhaka">Dhaka</option>
                        <option value="Chittagong">Chittagong</option>
                        <option value="Sylhet">Sylhet</option>
                        <option value="Rajshahi">Rajshahi</option>
                        <option value="Other">Other</option>
                    </select>
                    <p id="cityError" class="error"><?php echo $cityError; ?></p>

                    <label>Preferred Event Type</label>

                    <div class="event-options">

                        <label>
                            <input type="radio" id="wedding" name="eventtype" value="Wedding">
                            Wedding
                        </label>

                        <label>
                            <input type="radio" id="concert" name="eventtype" value="Concert">
                            Concert
                        </label>

                        <label>
                            <input type="radio" id="conference" name="eventtype" value="Conference">
                            Conference
                        </label>

                        <label>
                            <input type="radio" id="birthday" name="eventtype" value="Birthday">
                            Birthday Party
                        </label>

                    </div>

                    <p id="eventError" class="error"><?php echo $eventError; ?></p>

                    <label for="guests">Number of Guests</label>
                    <input type="number" id="guests" name="guests"
                        min="1" placeholder="e.g. 100">
                    <p id="guestsError" class="error"><?php echo $guestsError; ?></p>

                    <label for="budget">Budget Range</label>
                    <select id="budget" name="budget">
                        <option value="">Select Budget Range</option>
                        <option value="Below 50000">Below 50,000 BDT</option>
                        <option value="50000-100000">50,000 - 100,000 BDT</option>
                        <option value="100000-300000">100,000 - 300,000 BDT</option>
                        <option value="Above 300000">Above 300,000 BDT</option>
                    </select>
                    <p id="budgetError" class="error"><?php echo $budgetError; ?></p>

                    <label>Interests</label>

                    <div class="option-group">
                        <label>
                            <input type="checkbox" id="music" name="interests[]" value="Music">
                            Music
                        </label>

                        <label>
                            <input type="checkbox" id="food" name="interests[]" value="Food">
                            Food
                        </label>

                        <label>
                            <input type="checkbox" id="sports" name="interests[]" value="Sports">
                            Sports
                        </label>
                    </div>
                    <p id="interestsError" class="error"><?php echo $interestsError; ?></p>

                </fieldset>

                <!-- Terms and Conditions -->
                <div class="terms-section">

                    <input type="checkbox" id="terms" name="terms">
                    <label for="terms">I agree to the terms and conditions.</label>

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
