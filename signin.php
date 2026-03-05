<?php
session_start();

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'finance_empirez';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']);
    $password = $_POST['password'];

    // Check users table for matches against username, email, or phone
    $query = "SELECT * FROM users WHERE username = ? OR email = ? OR phone = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $identifier, $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            // Log successful attempt
            $conn->query("INSERT INTO signin_log (identifier, status) VALUES ('$identifier', 'success')");

            // Store user data in session for carrying to next pages
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'];

            // Check users_first_log status
            $status_query = "SELECT status FROM users_first_log WHERE username = ?";
            $status_stmt = $conn->prepare($status_query);
            $status_stmt->bind_param("s", $user['username']);
            $status_stmt->execute();
            $status_result = $status_stmt->get_result();
            $status_row = $status_result->fetch_assoc();

            if ($status_row && $status_row['status'] === 'yes') {
                header("Location: dashboard.php");
            } else {
                header("Location: signup2.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
            $conn->query("INSERT INTO signin_log (identifier, status) VALUES ('$identifier', 'failed_password')");
        }
    } else {
        $error = "Account not found.";
        $conn->query("INSERT INTO signin_log (identifier, status) VALUES ('$identifier', 'not_found')");
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Empirez | Secure Login</title>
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
        body { background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%); min-height: 100vh; }
        .glass-card { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(212, 175, 55, 0.2); }
        .active-tab { border-color: #d4af37; color: #d4af37; background: rgba(212, 175, 55, 0.1); }
        input { background: rgba(15, 23, 42, 0.5) !important; border: 1px solid rgba(212, 175, 55, 0.3) !important; color: white !important; }
    </style>
</head>
<body class="font-sans text-white flex items-center justify-center p-4">

    <div class="max-w-md w-full glass-card p-10 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-serif text-center text-gold-500 mb-8">Secure Access</h2>

        <?php if ($error): ?>
            <div class="mb-6 p-3 bg-red-500/20 border border-red-500 text-red-200 text-xs rounded text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-3 gap-2 mb-8">
            <button type="button" onclick="setLoginType('username', 'Username')" id="btn-username" class="login-type-btn py-2 text-[10px] uppercase font-bold border border-white/10 rounded active-tab">Username</button>
            <button type="button" onclick="setLoginType('email', 'Email Address')" id="btn-email" class="login-type-btn py-2 text-[10px] uppercase font-bold border border-white/10 rounded">Email</button>
            <button type="button" onclick="setLoginType('tel', 'Phone Number')" id="btn-phone" class="login-type-btn py-2 text-[10px] uppercase font-bold border border-white/10 rounded">Phone</button>
        </div>

        <form action="signin.php" method="POST" class="space-y-6">
            <div>
                <label id="identifier-label" class="block text-xs uppercase text-gold-500 mb-2">Username</label>
                <input type="text" name="identifier" id="identifier-input" required 
                       class="w-full rounded-lg p-4 text-sm focus:ring-gold-500" placeholder="Enter your username">
            </div>

            <div>
                <label class="block text-xs uppercase text-gold-500 mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full rounded-lg p-4 text-sm focus:ring-gold-500" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-4 bg-gold-500 hover:bg-gold-600 text-navy-900 font-bold rounded-lg shadow-lg transition-all duration-300 uppercase tracking-widest text-sm">
                Authenticate
            </button>
        </form>

        <p class="mt-8 text-center text-gray-400 text-xs">
            New to the Empire? <a href="signup.php" class="text-gold-500 hover:underline">Create Account</a>
        </p>
    </div>

    <script>
        function setLoginType(type, label) {
            // Update Input
            const input = document.getElementById('identifier-input');
            input.type = type;
            input.placeholder = 'Enter your ' + label.toLowerCase();
            
            // Update Label
            document.getElementById('identifier-label').innerText = label;

            // Update Button Styles
            document.querySelectorAll('.login-type-btn').forEach(btn => btn.classList.remove('active-tab'));
            document.getElementById('btn-' + (type === 'tel' ? 'phone' : type)).classList.add('active-tab');
        }
    </script>
</body>
</html>