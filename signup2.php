<?php
session_start();

// Redirect if the session is lost or user accessed this directly
if (!isset($_SESSION['username'])) {
    header("Location: signup.php");
    exit();
}

$username = $_SESSION['username'];
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'finance_empirez';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $investment = mysqli_real_escape_string($conn, $_POST['investment']);
    $loan = mysqli_real_escape_string($conn, $_POST['loan']);
    $payable = mysqli_real_escape_string($conn, $_POST['payable']);

    // 1. Insert Initial 'No' status and then update to 'Yes' as per logic
    $conn->query("INSERT INTO users_first_log (username, status) VALUES ('$username', 'no')");
    
    // 2. Prepare Journal Entries
    $entries = [
        ['debit' => 'Cash', 'credit' => 'Share Capital', 'amount' => $investment],
        ['debit' => 'Cash', 'credit' => 'Bank Loan', 'amount' => $loan],
        ['debit' => 'Cash', 'credit' => 'Accounts Payable', 'amount' => $payable]
    ];

    foreach ($entries as $entry) {
        if ($entry['amount'] > 0) {
            $stmt = $conn->prepare("INSERT INTO journal (username, debit, credit, amount) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssd", $username, $entry['debit'], $entry['credit'], $entry['amount']);
            $stmt->execute();
        }
    }

    // 3. Update status to 'yes'
    $conn->query("UPDATE users_first_log SET status = 'yes' WHERE username = '$username'");

    $conn->close();
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Empirez | Initial Setup</title>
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
            text-align: right;
        }
    </style>
</head>
<body class="font-sans text-white flex items-center justify-center p-4">

    <div class="max-w-xl w-full glass-card p-10 rounded-2xl shadow-2xl">
        <header class="text-center mb-8">
            <h1 class="text-2xl font-serif text-gold-500 mb-2">Financial Initialization</h1>
            <p class="text-gray-400 text-sm">Welcome, <span class="text-white font-bold"><?php echo htmlspecialchars($username); ?></span>. Let's set up your ledger.</p>
        </header>

        <form action="signup2.php" method="POST" id="setupForm" class="space-y-6">
            
            <div class="bg-white/5 p-4 rounded-lg border border-white/10">
                <label class="block text-sm font-medium text-gray-200 mb-3">
                    1. What is your total investment inside the organization?
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gold-500">৳</span>
                    <input type="number" name="investment" required min="0" step="0.01" 
                           class="w-full rounded p-3 pl-8 text-lg font-mono focus:ring-gold-500" placeholder="0.00">
                </div>
            </div>

            <div class="bg-white/5 p-4 rounded-lg border border-white/10">
                <label class="block text-sm font-medium text-gray-200 mb-3">
                    2. What is your total bank loan inside the organization?
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gold-500">৳</span>
                    <input type="number" name="loan" required min="0" step="0.01" 
                           class="w-full rounded p-3 pl-8 text-lg font-mono focus:ring-gold-500" placeholder="0.00">
                </div>
            </div>

            <div class="bg-white/5 p-4 rounded-lg border border-white/10">
                <label class="block text-sm font-medium text-gray-200 mb-3">
                    3. What is your total accounts payable to creditors?
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gold-500">৳</span>
                    <input type="number" name="payable" required min="0" step="0.01" 
                           class="w-full rounded p-3 pl-8 text-lg font-mono focus:ring-gold-500" placeholder="0.00">
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-gold-500 hover:bg-gold-600 text-navy-900 font-bold rounded-lg shadow-lg transform transition active:scale-95 uppercase tracking-widest">
                Finalize & Open Dashboard
            </button>
        </form>
    </div>

    <script>
        // Simple client-side check to ensure values aren't negative (redundant but good UX)
        document.getElementById('setupForm').addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[type="number"]');
            let valid = true;
            inputs.forEach(input => {
                if(parseFloat(input.value) < 0) valid = false;
            });

            if(!valid) {
                e.preventDefault();
                alert("Please enter valid positive amounts for your setup.");
            }
        });
    </script>
</body>
</html>