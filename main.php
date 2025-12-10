<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>User Dashboard</title>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
   
    <?php
    session_start();

  
    if (isset($_SESSION['user_id'])) {
        
        $userid = $_SESSION['user_id'];
    ?>

   
    <div class="flex flex-col items-center justify-center">
        

        <div class="w-full max-w-sm mb-5 p-5 bg-white rounded-lg shadow-md border">
            <h1 class="text-xl font-semibold mb-3">Welcome User!</h1>
            <p>Your session ID is displayed below.</p>
        </div>
   
     
        <div class="flex flex-col gap-4 w-full max-w-sm">
            
            <label for="userIdInput" class="block text-sm font-medium text-gray-700">User ID (Read-only)</label>
            <input 
                type="text" 
                id="userIdInput" 
                value="<?php echo htmlspecialchars($userid); ?>" 
                class="border border-gray-300 p-2 rounded-md w-full bg-gray-50"
                readonly
            >
            
            <label for="messageInput" class="block text-sm font-medium text-gray-700">Message Input</label>
            <input 
                type="text" 
                id="messageInput" 
                class="border border-gray-300 p-2 rounded-md w-full"
                placeholder="Enter your message here..."
            >
            
            <button type="submit" class="p-2 mt-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition duration-150">
                Submit
            </button>

        </div>
    </div>

    <?php
    } else {
        
        echo '<div class="text-center p-10 bg-white shadow-lg rounded-lg">';
        echo '<p class="text-red-500">User not logged in.</p>';
        echo '<a href="login.php" class="mt-4 inline-block text-blue-500 hover:underline">Go to Login Page</a>';
        echo '</div>';
    }
    ?>

</body>
</html>
