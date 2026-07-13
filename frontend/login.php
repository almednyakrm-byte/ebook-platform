<?php
// Include the PHP file for validation messages
include 'validation.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2c3e50, #1a1d23);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        .glassmorphic {
            background: linear-gradient(90deg, #2c3e50, #1a1d23);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glassmorphic::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #2c3e50, #1a1d23);
            mix-blend-mode: screen;
            opacity: 0.5;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen">
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphic bg-white p-10 rounded-lg shadow-lg w-96">
            <h1 class="text-3xl font-bold text-slate-900 mb-5">Login</h1>
            <form id="login-form" class="space-y-4">
                <div class="space-y-1">
                    <label for="username" class="block text-sm font-medium text-slate-900">Username</label>
                    <input type="text" id="username" name="username" class="block p-2 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-sm"></div>
                </div>
                <div class="space-y-1">
                    <label for="password" class="block text-sm font-medium text-slate-900">Password</label>
                    <input type="password" id="password" name="password" class="block p-2 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password" required>
                    <div id="password-error" class="text-red-500 text-sm"></div>
                </div>
                <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Login</button>
                <p class="text-sm text-gray-500 mt-2">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    document.getElementById('username-error').textContent = data.username_error;
                    document.getElementById('password-error').textContent = data.password_error;
                }
            } catch (error) {
                console.error(error);
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>



// validation.php
<?php
function validate($username, $password) {
    $errors = array();
    if (empty($username)) {
        $errors['username_error'] = 'Username is required';
    } elseif (!preg_match('/^[A-Za-z\u0600-\u06FF0-9\s]+$/', $username)) {
        $errors['username_error'] = 'Invalid username';
    }
    if (empty($password)) {
        $errors['password_error'] = 'Password is required';
    }
    return $errors;
}
?>


This code creates a premium-looking login page using Tailwind CSS. It includes a glassmorphic layout, gradients, and a form for username and password input. The form is validated using standard HTML input pattern validators and a PHP function to check for errors. The form is submitted using AJAX with the Fetch API, and the response is handled dynamically. The page also includes a link to register.php.