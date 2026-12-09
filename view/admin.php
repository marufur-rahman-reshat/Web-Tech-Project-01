<?php include "../control/admin_control.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration</title>
    <link rel="stylesheet" href="../CSS/admin.css">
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
        <a href="manager.php">Manager Registration</a>
        <a href="admin.php" class="active">Admin Registration</a>
    </nav>

    <!-- Main Section -->
    <main>

        <div class="form-container">

            <!-- Form Heading -->
            <div class="form-heading">
                <h2>Admin Registration</h2>
                <p>Register as an administrator of the Event Management System.</p>
            </div>

            <form action="" method="POST">

                <!-- Admin Information -->
                <fieldset>
                    <legend>Admin Information</legend>

                    <label for="adminName">Admin Full Name</label>
                    <input type="text" id="adminName" name="adminName"
                        placeholder="Enter your full name">
                    <p id="adminNameError" class="error"><?php echo $adminNameError; ?></p>

                    <label for="adminId">Admin ID</label>
                    <input type="text" id="adminId" name="adminId"
                        placeholder="Example: ADM1234">
                    <p id="adminIdError" class="error"><?php echo $adminIdError; ?></p>

                    <label for="employeeId">Employee ID</label>
                    <input type="text" id="employeeId" name="employeeId"
                        placeholder="Example: EMP1234">
                    <p id="employeeIdError" class="error"><?php echo $employeeIdError; ?></p>

                    <label for="adminEmail">Official Email</label>
                    <input type="text" id="adminEmail" name="adminEmail"
                        placeholder="Enter your official email">
                    <p id="adminEmailError" class="error"><?php echo $adminEmailError; ?></p>

                    <label for="adminPhone">Phone Number</label>
                    <input type="tel" id="adminPhone" name="adminPhone"
                        placeholder="01XXXXXXXXX">
                    <p id="adminPhoneError" class="error"><?php echo $adminPhoneError; ?></p>

                    <label for="department">Department</label>
                    <select id="department" name="department">
                        <option value="">Select your department</option>
                        <option value="IT">IT Department</option>
                        <option value="HR">Human Resources</option>
                        <option value="Operations">Operations</option>
                        <option value="Management">Management</option>
                    </select>
                    <p id="departmentError" class="error"><?php echo $departmentError; ?></p>

                </fieldset>

                <!-- Account Information -->
                <fieldset>
                    <legend>Account Information</legend>

                    <label for="adminPassword">Password</label>
                    <input type="password" id="adminPassword" name="adminPassword"
                        placeholder="Create a password">
                    <p id="adminPasswordError" class="error"><?php echo $adminPasswordError; ?></p>

                    <label for="confirmAdminPassword">Confirm Password</label>
                    <input type="password" id="confirmAdminPassword"
                        name="confirmAdminPassword"
                        placeholder="Confirm your password">
                    <p id="confirmAdminPasswordError" class="error"><?php echo $confirmAdminPasswordError; ?></p>

                </fieldset>

                <!-- Terms and Conditions -->
                <div class="terms-section">
                    <label>
                        <input type="checkbox" id="adminTerms" name="adminTerms">
                        I confirm that the information is correct.
                    </label>

                    <p id="adminTermsError" class="error"><?php echo $adminTermsError; ?></p>
                </div>

                <!-- Buttons -->
                <div class="button-group">
                    <input type="submit" name="Reg" value="Register as Admin">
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
