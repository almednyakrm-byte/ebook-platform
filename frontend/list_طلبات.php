**list_طلبات.php**

<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="max-w-7xl mx-auto p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <span class="text-indigo-500">Welcome, <?php echo $_SESSION['username']; ?></span>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="document.location='logout.php'">Logout</button>
            </div>
        </nav>
        <div class="mt-4">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_طلبات.php'">Add New Item</button>
            <input type="search" id="search" class="mt-4 p-2 pl-10 text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Search...">
        </div>
        <div class="mt-4">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">ID</th>
                        <th scope="col" class="px-6 py-3">Name</th>
                        <th scope="col" class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php
                    // Fetch data from backend
                    $url = '../backend/طلبات.php';
                    $response = file_get_contents($url);
                    $data = json_decode($response, true);
                    foreach ($data as $item) {
                        ?>
                        <tr>
                            <td class="px-6 py-4"><?php echo $item['id']; ?></td>
                            <td class="px-6 py-4"><?php echo $item['name']; ?></td>
                            <td class="px-6 py-4">
                                <a href="edit_طلبات.php?id=<?php echo $item['id']; ?>" class="text-indigo-500 hover:text-white">Edit</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteItem(<?php echo $item['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const tableRows = tableBody.children;
            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const nameCell = row.children[1];
                const nameText = nameCell.textContent.toLowerCase();
                if (nameText.includes(searchValue)) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        function deleteItem(id) {
            fetch('../backend/طلبات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting item');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>

**backend/طلبات.php**

<?php
// Fetch data from database
$data = array(
    array('id' => 1, 'name' => 'Item 1'),
    array('id' => 2, 'name' => 'Item 2'),
    array('id' => 3, 'name' => 'Item 3')
);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);