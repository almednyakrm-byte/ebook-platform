<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إلكترونية لبيع الكتب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900">
        <h1 class="text-3xl text-white">منصة إلكترونية لبيع الكتب</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <p class="text-gray-300">منصة إلكترونية لبيع الكتب مع نظام إدارة الطلبات والتوصيل</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-800">كتب</h3>
                    <p class="text-3xl text-gray-600" id="books-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-800">طلبات</h3>
                    <p class="text-3xl text-gray-600" id="orders-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg text-gray-800">فئات الكتب</h3>
                    <p class="text-3xl text-gray-600" id="categories-count"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="py-2">
                    <a href="books.php" class="text-gray-300 hover:text-white">كتب</a>
                </li>
                <li class="py-2">
                    <a href="orders.php" class="text-gray-300 hover:text-white">طلبات</a>
                </li>
                <li class="py-2">
                    <a href="categories.php" class="text-gray-300 hover:text-white">فئات الكتب</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('books-count').innerText = data.booksCount;
                document.getElementById('orders-count').innerText = data.ordersCount;
                document.getElementById('categories-count').innerText = data.categoriesCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a JavaScript API call to fetch stats from the backend. The stats are then displayed on the dashboard. The logout button redirects to the logout.php page. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules.

Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you need to create the backend API to handle the stats data.

Also, you need to create the backend API to handle the stats data, for example:


<?php
// stats.php
header('Content-Type: application/json');

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to get stats
$query = "SELECT COUNT(*) as booksCount, COUNT(*) as ordersCount, COUNT(*) as categoriesCount FROM books, orders, categories";

$result = mysqli_query($conn, $query);

// Fetch data
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data['booksCount'] = $row['booksCount'];
    $data['ordersCount'] = $row['ordersCount'];
    $data['categoriesCount'] = $row['categoriesCount'];
}

// Close connection
mysqli_close($conn);

// Output data
echo json_encode($data);
?>


This is a basic example, you need to adapt it to your specific use case.