<?php
session_start();

// Redirect to signup if session is missing
if (!isset($_SESSION['username'])) {
    header("Location: signup.php");
    exit();
}

// Data carried from signup.php
$username = $_SESSION['username'];
$full_name = $_SESSION['full_name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Empirez | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.15);
        }
        .nav-button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(212, 175, 55, 0.2);
            background: rgba(15, 23, 42, 0.4);
        }
        .nav-button:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: #d4af37;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(212, 175, 55, 0.2);
        }
    </style>
</head>
<body class="font-sans text-white p-6">

    <div class="max-w-6xl mx-auto space-y-8">
        
        <div class="glass-card rounded-3xl p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl border-l-4 border-l-gold-500">
            <div class="flex items-center gap-6">
                <div class="h-20 w-20 rounded-full bg-gradient-to-br from-gold-500 to-gold-600 flex items-center justify-center text-navy-900 text-3xl font-bold shadow-lg">
                    <?php echo strtoupper(substr($full_name, 0, 1)); ?>
                </div>
                <div>
                    <h1 class="text-3xl font-serif text-white"><?php echo htmlspecialchars($full_name); ?></h1>
                    <p class="text-gold-500 font-mono text-sm tracking-widest">@<?php echo htmlspecialchars($username); ?></p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-navy-900/50 p-4 rounded-xl border border-white/5">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2"/></svg>
                    <span class="text-gray-300"><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2"/></svg>
                    <span class="text-gray-300"><?php echo htmlspecialchars($phone); ?></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <button class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group">
                <div class="p-4 rounded-full bg-gold-500/10 text-gold-500 group-hover:bg-gold-500 group-hover:text-navy-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm">Update Entry</span>
            </button>

            <button class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group">
                <div class="p-4 rounded-full bg-gold-500/10 text-gold-500 group-hover:bg-gold-500 group-hover:text-navy-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm">Edit Entry</span>
            </button>

            <button class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group">
                <div class="p-4 rounded-full bg-gold-500/10 text-gold-500 group-hover:bg-gold-500 group-hover:text-navy-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm">Financial Reports</span>
            </button>

            <button class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group">
                <div class="p-4 rounded-full bg-gold-500/10 text-gold-500 group-hover:bg-gold-500 group-hover:text-navy-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm">Notifications</span>
            </button>

            <button class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group">
                <div class="p-4 rounded-full bg-gold-500/10 text-gold-500 group-hover:bg-gold-500 group-hover:text-navy-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke-width="2"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm">Settings</span>
            </button>

            <a href="logout.php" class="nav-button p-8 rounded-2xl flex flex-col items-center gap-4 group border-red-500/20 hover:border-red-500">
                <div class="p-4 rounded-full bg-red-500/10 text-red-500 group-hover:bg-red-500 group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <span class="font-bold uppercase tracking-widest text-sm text-red-400">Logout</span>
            </a>

        </div>
    </div>

</body>
</html>