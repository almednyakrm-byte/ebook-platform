**create_فئات-الكتب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    // Check for empty fields
    if (empty($name) || empty($description)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert new record into database
        $sql = "INSERT INTO فئات_الكتب (name, description) VALUES ('$name', '$description')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list page
            header('Location: list_فئات-الكتب.php');
            exit;
        } else {
            $error = 'Failed to create new record';
        }
    }
}

// Include header
require_once '../backend/header.php';
?>

<!-- Create new فئات الكتب form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create New فئات الكتب</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg" required></textarea>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-sm mt-2"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>


**create_فئات-الكتب.js**
javascript
// Get form element
const form = document.getElementById('create-form');

// Add event listener to form submission
form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Get form data
    const formData = new FormData(form);

    // Send AJAX request to backend
    try {
        const response = await fetch('../backend/فئات-الكتب.php', {
            method: 'POST',
            body: formData,
        });

        // Check if response is OK
        if (response.ok) {
            // Redirect back to list page
            window.location.href = 'list_فئات-الكتب.php';
        } else {
            throw new Error('Failed to create new record');
        }
    } catch (error) {
        console.error(error);
        // Display error message
        const errorMessage = document.createElement('p');
        errorMessage.textContent = 'Failed to create new record';
        errorMessage.classList.add('text-red-500', 'text-sm', 'mt-2');
        form.appendChild(errorMessage);
    }
});


**فئات-الكتب.php (backend)**

<?php
// Include database connection
require_once '../backend/db.php';

// Check if form data has been sent
if (isset($_POST['name']) && isset($_POST['description'])) {
    // Insert new record into database
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $sql = "INSERT INTO فئات_الكتب (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Return success message
        echo 'Record created successfully';
    } else {
        // Return error message
        echo 'Failed to create new record';
    }
}
?>

Note: This code assumes that you have a database connection established and a table named `فئات_الكتب` with columns `name` and `description`. You should modify the code to fit your specific database schema and requirements.