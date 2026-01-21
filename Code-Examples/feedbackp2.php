<?php
session_start();

// --- DATABASE CONFIGURATION ---
// **Keep these the same**
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'feedback_db'); // The name of the database we want to create

// --- VALIDATION & FEEDBACK FUNCTIONS (Unchanged from before) ---
function validate_username($u) { return strlen(trim($u)) >= 3; }
function validate_password($p) { return strlen($p) >= 6; }
function validate_feedback($msg) { return strlen(trim($msg)) >= 3; }
// (save_feedback_to_db() is further down) 
// ------------------------------------------


// ----------- NEW SETUP FUNCTION -----------
function setup_database() {
    // 1. Connect to MySQL server (without specifying a database)
    $conn = @mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, '', 3308);
    
    if (!$conn) {
        die("Could not connect to MySQL Server: " . mysqli_connect_error());
    }

    // --- A. Create Database ---
    $db_creation_sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (mysqli_query($conn, $db_creation_sql)) {
        echo "<p style='color:blue;'> Database '" . DB_NAME . "' checked/created successfully.</p>";
    } else {
        echo "<p style='color:red;'> Error creating database: " . mysqli_error($conn) . "</p>";
        mysqli_close($conn);
        return false;
    }


    mysqli_close($conn);
    $conn = @mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, 3308);

    if (!$conn) {
         die("Could not connect to newly created database: " . mysqli_connect_error());
    }
    
    // --- B. Create Table ---
    $table_creation_sql = "
    CREATE TABLE IF NOT EXISTS feedbacks (
      id INT(11) NOT NULL AUTO_INCREMENT,
      username VARCHAR(100) NOT NULL,
      gender VARCHAR(20) NOT NULL,
      message TEXT NOT NULL,
      satisfaction VARCHAR(50) DEFAULT NULL,
      attachment_file VARCHAR(255) DEFAULT NULL,
      submission_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    if (mysqli_query($conn, $table_creation_sql)) {
        echo "<p style='color:blue;'> Table 'feedbacks' checked/created successfully.</p>";
        mysqli_close($conn);
        return true;
    } else {
        echo "<p style='color:red;'> Error creating table: " . mysqli_error($conn) . "</p>";
        mysqli_close($conn);
        return false;
    }
}

// ----------- DATABASE FUNCTION (Procedural MySQLi - Unchanged) -----------

function save_feedback_to_db($username, $gender, $message, $satisfaction, $stored_file) {
    // 1. Establish connection
    $conn = @mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if (!$conn) {
        // Handle setup if needed (same as before)
        echo "<p style='color:orange;'>⚠️ Database connection failed. Attempting setup...</p>";
        if (!setup_database()) {
             return false; 
        }
        $conn = @mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if (!$conn) {
             return false; 
        }
    }
    
    // --- SECURITY STEP (Mitigation) ---
    // Escape all variables to prevent the query from being broken by characters like single quotes
    $username_esc = mysqli_real_escape_string($conn, $username);
    $gender_esc = mysqli_real_escape_string($conn, $gender);
    $message_esc = mysqli_real_escape_string($conn, $message);
    $satisfaction_esc = mysqli_real_escape_string($conn, $satisfaction);
    $file_esc = mysqli_real_escape_string($conn, $stored_file);
    
    // 2. Construct the full SQL query string
    $sql = "INSERT INTO feedbacks (username, gender, message, satisfaction, attachment_file) 
            VALUES (
                '$username_esc', 
                '$gender_esc', 
                '$message_esc', 
                '$satisfaction_esc', 
                '$file_esc'
            )";

    // 3. Execute the query
    $success = mysqli_query($conn, $sql);
    
    // 4. Check for errors and close connection
    if (!$success) {
        echo "<p style='color:red;'>❌ SQL Error: " . mysqli_error($conn) . "</p>";
    }

    mysqli_close($conn);

    return $success;
}

// ... (Rest of the PHP script remains the same, including the setup_database function) ...

// ----------- PROCESS SUBMISSION (Entry Point) -----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // ... (Retrieve POST variables and run Validation) ...
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $message = $_POST['message'] ?? '';
    $satisfaction = $_POST['satisfaction'] ?? '';

    $errors = [];
    if (!validate_username($username)) $errors[] = "Invalid username (min 3 characters).";
    if (!validate_password($password)) $errors[] = "Password must be at least 6 characters.";
    if (!$gender) $errors[] = "Gender is required.";
    if (!validate_feedback($message)) $errors[] = "Feedback must be at least 3 characters.";

    // ... (File Upload Handling) ...
    $allowed_types = ["image/jpeg", "image/png", "application/pdf"]; 
    $uploaded_file = $_FILES['attachment']['name'] ?? '';
    $stored_file = "";
    
    if (!empty($uploaded_file)) {
        $file_type = $_FILES['attachment']['type'];
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Invalid file type. Only JPG, PNG, or PDF allowed.";
        } else {
            $stored_file = "uploads/" . time() . "_" . basename($uploaded_file);
            if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $stored_file)) {
                 $errors[] = "Failed to move uploaded file.";
                 $stored_file = ""; 
            }
        }
    }
    
    if ($errors) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>⚠️ $err</p>";
        }
        exit;
    }

    // ----------- SAVE FEEDBACK INTO DATABASE -----------
    if (save_feedback_to_db($username, $gender, $message, $satisfaction, $stored_file)) {
        
        $_SESSION["last_username"] = $username;
        $_SESSION["last_gender"] = $gender;
        setcookie("last_satisfaction", $satisfaction, time() + 86400, "/");

        echo "<p style='color:green;'>✅ Feedback submitted successfully and saved to database!</p>";
    } else {
        echo "<p style='color:red;'>❌ Failed to save feedback to the database. Setup may have failed.</p>";
    }
}
?>