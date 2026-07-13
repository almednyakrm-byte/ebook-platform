<!-- register.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-bold text-slate-900 mb-2">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                    <p id="username-error" class="text-red-500 hidden"></p>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-bold text-slate-900 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Email" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}">
                    <p id="email-error" class="text-red-500 hidden"></p>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-bold text-slate-900 mb-2">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password" pattern="[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]{8,}">
                    <p id="password-error" class="text-red-500 hidden"></p>
                </div>
                <button type="submit" class="w-full px-4 py-2 text-sm font-bold text-white bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Register</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').submit(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();
                var usernameError = $('#username-error');
                var emailError = $('#email-error');
                var passwordError = $('#password-error');

                if (username.length < 3) {
                    usernameError.text('Username must be at least 3 characters long').removeClass('hidden').addClass('block');
                    return false;
                } else {
                    usernameError.text('').addClass('hidden').removeClass('block');
                }

                if (!email.match(/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/)) {
                    emailError.text('Invalid email address').removeClass('hidden').addClass('block');
                    return false;
                } else {
                    emailError.text('').addClass('hidden').removeClass('block');
                }

                if (!password.match(/^[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]{8,}$/)) {
                    passwordError.text('Password must be at least 8 characters long and contain at least one special character').removeClass('hidden').addClass('block');
                    return false;
                } else {
                    passwordError.text('').addClass('hidden').removeClass('block');
                }

                $.ajax({
                    type: 'POST',
                    url: '../backend/auth.php?action=register',
                    data: {
                        username: username,
                        email: email,
                        password: password
                    },
                    success: function(response) {
                        if (response == 'success') {
                            alert('Registration successful. Please login to continue.');
                            window.location.href = 'login.php';
                        } else {
                            alert('Registration failed. Please try again.');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>