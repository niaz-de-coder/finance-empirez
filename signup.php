<?php
// Database Configuration
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'finance_empirez';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize input
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if unique fields already exist
    $check_query = "SELECT username, email, phone FROM users WHERE username='$username' OR email='$email' OR phone='$phone'";
    $result = $conn->query($check_query);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            if ($row['username'] == $username) $errors[] = "Username already taken.";
            if ($row['email'] == $email) $errors[] = "Email already registered.";
            if ($row['phone'] == $phone) $errors[] = "Phone number already registered.";
        }
    }

    // Insert if no errors
    if (empty($errors)) {
        $sql = "INSERT INTO users (full_name, username, email, phone, password) 
                VALUES ('$full_name', '$username', '$email', '$phone', '$password')";

        // Inside signup.php, replace the successful redirect block with:
        if ($conn->query($sql) === TRUE) {
            session_start();
            $_SESSION['username'] = $username; // Store username for next page
            $_SESSION['full_name'] = $full_name; // Add this
            $_SESSION['email'] = $email;         // Add this
            $_SESSION['phone'] = $phone;         // Add this
            $conn->close();
            header("Location: signup2.php");
            exit();
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Empirez | Create Account</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                navy: { 800: '#1e293b', 900: '#0f172a' },
                gold: { 500: '#d4af37', 600: '#b8860b' }
              }
            }
          }
        }
    </script>
    <style>
        body {
            background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        input {
            background: rgba(15, 23, 42, 0.5) !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
            color: white !important;
        }
        input:focus {
            border-color: #d4af37 !important;
            ring: 1px solid #d4af37 !important;
        }
    </style>
</head>
<body class="font-sans text-white flex items-center justify-center p-4">

    <div class="max-w-md w-full glass-card p-8 rounded-2xl shadow-2xl">
        <h2 class="text-2xl font-serif text-center text-gold-500 mb-6">Join the Empire</h2>

        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-3 bg-red-500/20 border border-red-500 text-red-200 text-sm rounded">
                <?php foreach ($errors as $error) echo "<p>• $error</p>"; ?>
            </div>
        <?php endif; ?>

        <form action="signup.php" method="POST" class="space-y-4" id="signupForm">
            <div>
                <label class="block text-xs uppercase text-gold-500 mb-1">Full Name</label>
                <input type="text" name="full_name" required class="w-full rounded p-3 text-sm" placeholder="John Doe">
            </div>

            <div>
                <label class="block text-xs uppercase text-gold-500 mb-1">Username</label>
                <input type="text" name="username" required class="w-full rounded p-3 text-sm" placeholder="johndoe123">
            </div>

            <div>
                <label class="block text-xs uppercase text-gold-500 mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full rounded p-3 text-sm" placeholder="john@example.com">
            </div>

            <div>
                <label class="block text-xs uppercase text-gold-500 mb-1">Phone (01xxxxxxxxx)</label>
                <input type="tel" name="phone" required pattern="01[3-9][0-9]{8}" 
                       title="Please enter a valid Bangladeshi number (e.g., 01712345678)"
                       class="w-full rounded p-3 text-sm" placeholder="01712345678">
            </div>

            <div>
                <label class="block text-xs uppercase text-gold-500 mb-1">Password</label>
                <input type="password" name="password" id="password" required minlength="8" 
                       class="w-full rounded p-3 text-sm" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-4 bg-gold-500 hover:bg-gold-600 text-navy-900 font-bold rounded shadow-lg transition-all duration-300 uppercase tracking-widest text-sm mt-4">
                Initialize Account
            </button>
        </form>

        <p class="mt-6 text-center text-gray-400 text-xs">
            Already have an account? <a href="signin.php" class="text-gold-500 hover:underline">Sign In</a>
        </p>
    </div>

    <script>
        // Basic JavaScript Validation for Bangladeshi Phone Numbers
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const phone = document.querySelector('input[name="phone"]').value;
            const bdPhoneRegex = /^01[3-9]\d{8}$/;
            
            if (!bdPhoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid Bangladeshi phone number starting with 01 (11 digits).');
            }
        });
    </script>
</body>
</html>