<?php
// 1. Start Session
session_start();

// 2. Security Check: Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 3. Include Dependencies (Adjust paths if your folder structure is different)
require_once '../config.php';
require_once '../classes/User.php';

// 4. Initialize Database and User Object
 $database = new Database();
 $db = $database->getConnection();
 $user = new User($db);

// 5. Fetch User Details
 $currentUser = $user->getUserById($_SESSION['user_id']);
 $user_name = htmlspecialchars($currentUser['name']);
 $user_email = htmlspecialchars($currentUser['email']);

// 6. Generate Initials for Avatar (e.g., "Alex Johnson" -> "AJ")
 $nameParts = explode(' ', trim($user_name));
 $user_initials = strtoupper(substr($nameParts[0], 0, 1)); // First letter of first name
if(isset($nameParts[1])) {
    $user_initials .= strtoupper(substr($nameParts[1], 0, 1)); // First letter of last name
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Optional: Add sidebar active state styling if needed */
        .sidebar-link.active {
            background-color: #eef2ff; /* light indigo */
            color: #4f46e5; /* indigo-600 */
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Dashboard Container -->
    <div class="flex flex-col lg:flex-row min-h-screen">
      <!-- Sidebar -->
      <aside
        class="lg:w-64 bg-white shadow-lg z-10 lg:h-screen lg:sticky lg:top-0"
      >
        <div class="p-6 border-b">
          <div class="flex items-center space-x-3">
            <div
              class="bg-gradient-to-r from-indigo-500 to-purple-600 w-10 h-10 rounded-xl flex items-center justify-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5 text-white"
              >
                <path
                  fill-rule="evenodd"
                  d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z"
                  clip-rule="evenodd"
                />
              </svg>
            </div>
            <div>
              <h1
                class="font-bold text-lg bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent"
              >
                Interactive Cares
              </h1>
              <p class="text-xs text-gray-500">Dashboard</p>
            </div>
          </div>
        </div>

        <div class="p-4">
          <nav class="space-y-1">
            <!-- Updated link to .php -->
            <a
              href="./dashboard.php"
              class="flex items-center space-x-3 p-3 rounded-lg sidebar-link active"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 text-indigo-600"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"
                />
              </svg>
              <span class="font-medium">My Profile</span>
            </a>
            <!-- Assuming you will have an edit-profile.php -->
            <a
              href="./edit-profile.php"
              class="flex items-center space-x-3 p-3 rounded-lg sidebar-link hover:bg-gray-100 text-gray-600"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"
                />
              </svg>
              <span class="font-medium">Edit Profile</span>
            </a>
            <!-- Assuming change-password.php -->
            <a
              href="./change-password.php"
              class="flex items-center space-x-3 p-3 rounded-lg sidebar-link hover:bg-gray-100 text-gray-600"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"
                />
              </svg>
              <span class="font-medium">Change Password</span>
            </a>
            <a
              href="./logout.php"
              class="flex items-center space-x-3 p-3 rounded-lg sidebar-link hover:bg-gray-100 text-gray-600"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"
                />
              </svg>
              <span class="font-medium">Logout</span>
            </a>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-6 lg:p-8">
        <!-- Header -->
        <div
          class="flex flex-col md:flex-row md:items-center justify-between mb-8"
        >
          <div>
            <h2 class="text-2xl font-bold text-gray-800">My Dashboard</h2>
            <!-- DYNAMIC NAME HERE -->
            <p class="text-gray-600">Welcome back, <?php echo $user_name; ?>!</p>
          </div>
          <div class="flex items-center space-x-4 mt-4 md:mt-0">
            <button onclick="window.location.href='./logout.php'" class="flex items-center space-x-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-gray-600 hover:text-indigo-600 hover:border-indigo-600 transition-all duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
              </svg>
              <span>Logout</span>
            </button>
          </div>
        </div>

        <!-- Profile Section -->
        <div class="max-w-4xl">
          <div class="bg-white rounded-xl shadow overflow-hidden">
            <div
              class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2"
            ></div>
            <div class="p-6">
              <div class="flex flex-col md:flex-row md:items-center">
                <div class="flex-shrink-0">
                  <!-- DYNAMIC INITIALS HERE -->
                  <div
                    class="w-24 h-24 rounded-full bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center text-3xl font-bold text-indigo-600"
                  >
                    <?php echo $user_initials; ?>
                  </div>
                </div>
                <div class="mt-4 md:mt-0 md:ml-6 flex-1">
                    <!-- DYNAMIC NAME HERE -->
                  <h3 class="text-xl font-bold text-gray-800"><?php echo $user_name; ?></h3>
                </div>
              </div>

              <div class="mt-8">
                <div class="p-4 border rounded-lg">
                  <p class="text-gray-500 text-sm">Email</p>
                  <!-- DYNAMIC EMAIL HERE -->
                  <p class="font-medium"><?php echo $user_email; ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
</body>
</html>