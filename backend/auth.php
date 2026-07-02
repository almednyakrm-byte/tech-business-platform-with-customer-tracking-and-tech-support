<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Fetch the user data
        $user = $stmt->fetch();

        // Check if the user exists and the password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If the password is correct, log the user in and return a JSON response
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(array('status' => 'logged_in', 'user_id' => $user['id']));
        } else {
            // If the password is incorrect, return a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        }
    } else {
        // If the username or password is missing, return a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username or password'));
    }
} elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are valid
        if (preg_match('/^[a-zA-Z0-9]+$/', $username) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
            // Prepare the SQL query to insert the new user
            $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', password_hash($password, PASSWORD_DEFAULT));
            $stmt->execute();

            // Return a JSON response indicating the user has been registered
            echo json_encode(array('status' => 'registered'));
        } else {
            // If the username or email is invalid, return a JSON response indicating an error
            echo json_encode(array('status' => 'error', 'message' => 'Invalid username or email'));
        }
    } else {
        // If the username, email, or password is missing, return a JSON response indicating an error
        echo json_encode(array('status' => 'error', 'message' => 'Missing username, email, or password'));
    }
} elseif (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Log the user out by destroying the session
    session_destroy();
    echo json_encode(array('status' => 'logged_out'));
}

// Close the database connection
$db = null;
?>