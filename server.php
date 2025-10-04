<?php
// Session Management: Start the session to maintain user login state
session_start();

// Initialize variables
$username = "";
$email    = "";
$errors = array(); 

// --- Database Connection ---
// Change 'localhost' to 'localhost:3307' (or your custom port) if your MySQL port is not the default 3306.
$db = mysqli_connect('localhost', 'root', 'ver@78', 'user_auth'); 

// Check connection
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// ----------------------------------------------------
// --- REGISTRATION (SIGNUP) LOGIC ---
// ----------------------------------------------------
if (isset($_POST['reg_user'])) {
    // 1. Receive all input values from the form and secure them
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);

    // 2. FORM VALIDATION: Ensure that form fields are correctly filled
    if (empty($username)) { array_push($errors, "Username is required"); }
    if (empty($email)) { array_push($errors, "Email is required"); }
    if (empty($password_1)) { array_push($errors, "Password is required"); }
    if ($password_1 != $password_2) {
        array_push($errors, "Passwords do not match");
    }

    // 3. CHECK FOR UNIQUE USERNAME/EMAIL
    // Checks if user exists in the database already (unique constraint)
    $user_check_query = "SELECT * FROM users WHERE username=? OR email=? LIMIT 1";
    
    // Prepare statement for security (SQL Injection Prevention)
    $stmt = $db->prepare($user_check_query);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user) {
        if ($user['username'] === $username) {
            array_push($errors, "Username already exists"); 
        }
        if ($user['email'] === $email) {
            array_push($errors, "Email already exists"); 
        }
    }
    $stmt->close();

    // 4. Register user if no errors in the errors array
    if (count($errors) == 0) {
        // Task requirement: Password Hashing (Store hashed passwords for security)
        $password = password_hash($password_1, PASSWORD_DEFAULT); // Secure hashing

        // Task requirement: Use Prepared Statements (for security)
        $insert_query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt_insert = $db->prepare($insert_query);
        $stmt_insert->bind_param("sss", $username, $email, $password);
        $stmt_insert->execute();
        $stmt_insert->close();
        
        // Start a session and redirect user to the dashboard
        $_SESSION['username'] = $username;
        $_SESSION['success'] = "You are now logged in";
        header('location: index.php'); 
        exit();
    }
}


// ----------------------------------------------------
// --- LOGIN LOGIC ---
// ----------------------------------------------------
if (isset($_POST['login_user'])) {
    // 1. Receive input and secure it
    $username_or_email = mysqli_real_escape_string($db, $_POST['username']); 
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // 2. INPUT VALIDATION: Check for empty fields
    if (empty($username_or_email)) {
        array_push($errors, "Username/Email is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    if (count($errors) == 0) {
        // 3. Retrieve user data (using prepared statements for security)
        $query = "SELECT username, password FROM users WHERE username=? OR email=? LIMIT 1";
        
        $stmt = $db->prepare($query);
        $stmt->bind_param("ss", $username_or_email, $username_or_email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $stored_hash = $user['password'];

            // 4. PASSWORD VERIFICATION: Verify the password using password_verify()
            if (password_verify($password, $stored_hash)) {
                // Login successful: Start a session and redirect
                $_SESSION['username'] = $user['username'];
                $_SESSION['success'] = "You are now logged in";
                header('location: index.php'); 
                exit();
            } else {
                // Password verification failed
                array_push($errors, "Incorrect username/email or password");
            }
        } else {
            // User not found in the database
            array_push($errors, "User does not exist");
        }
        $stmt->close();
    }
}

// ----------------------------------------------------
// --- LOGOUT LOGIC (Often placed in index.php but included here for completeness) ---
// ----------------------------------------------------
// (This specific logic is usually handled by the 'index.php' file, as provided in the previous response.)
?>