<?php
session_start();

// 1. Security: Check if logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../config.php';
require_once '../classes/User.php';

 $database = new Database();
 $db = $database->getConnection();
 $user = new User($db);

 $message = "";

// Handle Update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $new_password = !empty($_POST['password']) ? $_POST['password'] : null;

    $result = $user->updateProfile($_SESSION['user_id'], $name, $email, $new_password);
    
    if($result === true) {
        $_SESSION['user_name'] = $name; // Update session name
        $message = "Profile updated successfully!";
    } else {
        $message = $result;
    }
}

// Fetch current data
 $currentUser = $user->getUserById($_SESSION['user_id']);
?>

<!-- MINIMAL HTML FOR TESTING -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">My Profile</h2>
            <a href="logout.php" class="text-red-500 text-sm">Logout</a>
        </div>
        
        <?php if($message): ?>
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4 text-sm"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($currentUser['name']) ?>" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($currentUser['email']) ?>" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">New Password (Optional)</label>
                <input type="password" name="password" class="w-full border p-2 rounded" placeholder="Leave blank to keep current">
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded">Update Profile</button>
        </form>
    </div>
</body>
</html>