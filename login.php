<?php
// login.php: Handles user login authentication
include 'db_connect.php'; // Includes connection and session_start()

// Redirect if the user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php"); // Go to homepage
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Basic Validation
    if (empty($email) || empty($password)) {
        $error = "Both email and password are required.";
    } else {
        // 2. Prepare SQL statement to fetch user by email
        $sql = "SELECT id, name, password, is_admin FROM users WHERE email = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                
                // 3. Verify the password against the stored hash
                if (password_verify($password, $user['password'])) {
                    // Password is correct, start the session
                    
                    // Store necessary user data in the session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['is_admin'] = $user['is_admin'];

                    // 4. Redirect based on admin status
                    if ($user['is_admin'] == 1) {
                        header("Location: admin/products.php"); // Redirect Admin to dashboard
                    } else {
                        header("Location: index.php"); // Redirect regular user to homepage
                    }
                    exit();
                } else {
                    // Invalid password
                    $error = "Invalid email or password.";
                }
            } else {
                // Email not found
                $error = "Invalid email or password.";
            }

            $stmt->close();
        } else {
            $error = "Database error: Could not prepare statement.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Online Computer Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>User Login</h1>
        
        <?php if ($error): ?>
            <p style="color: red; border: 1px solid red; padding: 10px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        
        <?php 
        // Display success message from registration, if any
        if (isset($_SESSION['success'])): ?>
            <p style="color: green; border: 1px solid green; padding: 10px;"><?= htmlspecialchars($_SESSION['success']) ?></p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="register.php">Register here</a>.</p>
    </div>
</body>
</html>

<?php $conn->close(); ?>