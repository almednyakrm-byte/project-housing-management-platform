<?php
// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their details
    $response = array(
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    // Check if the action is register
    if ($_POST['action'] == 'register') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Check if the username and email are not empty
            if (!empty($_POST['username']) && !empty($_POST['email'])) {
                // Check if the password is at least 8 characters long
                if (strlen($_POST['password']) >= 8) {
                    // Prepare the SQL query to insert the user data into the database
                    $stmt = $mysqli->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    // Bind the user input to the prepared statement
                    $stmt->bind_param("sss", $_POST['username'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT));
                    // Execute the query
                    $stmt->execute();
                    // Close the prepared statement
                    $stmt->close();
                    // Send a JSON response with a success message
                    $response = array(
                        'status' => 'success',
                        'message' => 'User registered successfully'
                    );
                    echo json_encode($response);
                } else {
                    // Send a JSON response with an error message if the password is too short
                    $response = array(
                        'status' => 'error',
                        'message' => 'Password must be at least 8 characters long'
                    );
                    echo json_encode($response);
                }
            } else {
                // Send a JSON response with an error message if the username or email is empty
                $response = array(
                    'status' => 'error',
                    'message' => 'Username and email are required'
                );
                echo json_encode($response);
            }
        } else {
            // Send a JSON response with an error message if any of the required fields are missing
            $response = array(
                'status' => 'error',
                'message' => 'All fields are required'
            );
            echo json_encode($response);
        }
    }
    // Check if the action is login
    elseif ($_POST['action'] == 'login') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Check if the username is not empty
            if (!empty($_POST['username'])) {
                // Prepare the SQL query to select the user data from the database
                $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
                // Bind the user input to the prepared statement
                $stmt->bind_param("s", $_POST['username']);
                // Execute the query
                $stmt->execute();
                // Get the result of the query
                $result = $stmt->get_result();
                // Fetch the user data from the result
                $user = $result->fetch_assoc();
                // Close the prepared statement
                $stmt->close();
                // Check if the user exists and the password is correct
                if ($user && password_verify($_POST['password'], $user['password'])) {
                    // Start a new session for the user
                    session_start();
                    // Store the user data in the session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    // Send a JSON response with a success message
                    $response = array(
                        'status' => 'success',
                        'message' => 'User logged in successfully'
                    );
                    echo json_encode($response);
                } else {
                    // Send a JSON response with an error message if the user does not exist or the password is incorrect
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username or password'
                    );
                    echo json_encode($response);
                }
            } else {
                // Send a JSON response with an error message if the username is empty
                $response = array(
                    'status' => 'error',
                    'message' => 'Username is required'
                );
                echo json_encode($response);
            }
        } else {
            // Send a JSON response with an error message if any of the required fields are missing
            $response = array(
                'status' => 'error',
                'message' => 'All fields are required'
            );
            echo json_encode($response);
        }
    }
}

// Check if the user is trying to logout
if (isset($_GET['logout'])) {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        // Destroy the session
        session_destroy();
        // Send a JSON response with a success message
        $response = array(
            'status' => 'success',
            'message' => 'User logged out successfully'
        );
        echo json_encode($response);
    } else {
        // Send a JSON response with an error message if the user is not logged in
        $response = array(
            'status' => 'error',
            'message' => 'User is not logged in'
        );
        echo json_encode($response);
    }
}
?>