<?php
session_start();
require_once '../config.php';
require_once '../classes/User.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

 $database = new Database();
 $db = $database->getConnection();
 $user = new User($db);

 $message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $userData = $user->login($email, $password);
    
    if($userData) {
        // Set Session
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['user_name'] = $userData['name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>

<!-- MINIMAL HTML FOR TESTING -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-4">Login</h2>
        
        <?php if($message): ?>
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded">Login</button>
        </form>
        <p class="mt-4 text-center"><a href="register.php" class="text-blue-500">Create an account</a></p>
    </div>
</body>
</html>