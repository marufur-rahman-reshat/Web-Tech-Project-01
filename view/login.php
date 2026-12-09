<?php include "../control/login_control.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Event Management System</title>

    <link rel="stylesheet" href="../CSS/login.css">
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
        <a href="login.php" class="active">Login</a>
        <a href="customer.php">Customer Registration</a>
        <a href="organizer.php">Organizer Registration</a>
        <a href="manager.php">Manager Registration</a>
        <a href="admin.php">Admin Registration</a>
    </nav>

    <!-- Login Section -->
    <main>

        <div class="login-container">

            <h2>Welcome Back!</h2>
            <p class="login-subtitle">Login to your account</p>

            <form action="" method="POST">

                <!-- User Category -->
                <label>Select User Category</label>

                <div class="category-options">

                    <label>
                        <input type="radio" name="category" value="customer">
                        Customer
                    </label>

                    <label>
                        <input type="radio" name="category" value="organizer">
                        Organizer
                    </label>

                    <label>
                        <input type="radio" name="category" value="manager">
                        Manager
                    </label>

                    <label>
                        <input type="radio" name="category" value="admin">
                        Admin
                    </label>

                </div>

                <p id="categoryError" class="error"><?php echo $categoryError; ?></p>

                <!-- Email -->
                <label for="email">Email Address</label>
                <input type="text" id="email" name="email"
                    placeholder="Enter your email">

                <p id="emailError" class="error"><?php echo $emailError; ?></p>

                <!-- Password -->
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Enter your password">

                <p id="passwordError" class="error"><?php echo $passwordError; ?></p>

                <!-- Login Button -->
                <input type="submit" name="Login" value="Login">

                <p id="successMessage" class="success"><?php echo $successMessage; ?></p>

            </form>

            <!-- Registration Links -->
            <div class="register-section">

                <p>Don't have an account?</p>

                <a href="customer.php">Customer Registration</a>
                <a href="organizer.php">Organizer Registration</a>
                <a href="manager.php">Manager Registration</a>
                <a href="admin.php">Admin Registration</a>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
