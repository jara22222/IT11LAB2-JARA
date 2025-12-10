<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Document</title>
</head>
<body>
  <div class="flex items-center justify-center h-screen">
        <div class="shadow-xl rounded border-gray-300 p-25 border">
            <h1 class="text-3xl mb-5 font-bold">Sign Up</h1>
           <form action="signup.php" method="POST" class="flex w-full  flex-col gap-2 items-start justify-center">
            <label for="" class="text-left">username</label>
            <input type="text" name="username" require class=" text-[12px] p-2 rounded border"/>
            <label for="" class="text-left ">password</label>
            <input type="password" name="password" require class="rounded text-[12px] p-2 border"/>
        
            <button class="rounded mt-2 p-2 w-full text-white font-bold bg-blue-600">Log In</button>

        </form>

        </div>
  </div>
</body>
</html>