<?php

// Start the session
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response indicating their status
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password fields are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Fetch the user data
        $user = $stmt->fetch();

        // Check if the user exists and the password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If the password is correct, log the user in and send a JSON response
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
        } else {
            // If the password is incorrect, send a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        }
    } else {
        // If the username or password fields are not set, send a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username or password'));
    }
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password fields are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username OR email = :email');
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // Fetch the user data
        $user = $stmt->fetch();

        // Check if the username and email are unique
        if (!$user) {
            // If the username and email are unique, hash the password and insert the user into the database
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->execute();

            // If the user is inserted successfully, send a JSON response indicating success
            echo json_encode(array('status' => 'success', 'message' => 'User registered successfully'));
        } else {
            // If the username or email is not unique, send a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Username or email already exists'));
        }
    } else {
        // If the username, email, or password fields are not set, send a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username, email, or password'));
    }
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session and send a JSON response indicating success
    session_destroy();
    echo json_encode(array('status' => 'success', 'message' => 'Logged out successfully'));
}

// Handle GET requests to check session status
if (isset($_GET['action']) && $_GET['action'] == 'status') {
    // Check if the user is already logged in
    if (isset($_SESSION['user_id'])) {
        // If the user is logged in, send a JSON response indicating their status
        echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    } else {
        // If the user is not logged in, send a JSON response indicating their status
        echo json_encode(array('status' => 'logged_out'));
    }
}