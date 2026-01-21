<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Use null coalescing operator to avoid undefined index
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $message = trim($_POST['message'] ?? '');

    $errors = [];

    // Username validation: letters, numbers, underscores, 3-15 chars
    if (!$username) {
        $errors[] = "Username is required.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,15}$/', $username)) {
        $errors[] = "Username must be 3-15 characters long and can include letters, numbers, and underscores only.";
    }

    // Password validation: at least 6 chars, at least one letter and one number
    if (!$password) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).+$/', $password)) {
        $errors[] = "Password must contain at least one letter and one number.";
    }

    // Gender validation
    if (!$gender) {
        $errors[] = "Gender selection is required.";
    }

    // Feedback validation: at least 10 chars, allow letters, numbers, spaces, basic punctuation
    if (!$message) {
        $errors[] = "Feedback message is required.";
    } elseif (!preg_match('/^[\w\s.,!?]{10,500}$/', $message)) {
        $errors[] = "Feedback must be 10-500 characters long and can include letters, numbers, and basic punctuation.";
    }

    // Display errors or save feedback
    if ($errors) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>⚠️ $error</p>";
        }
    } else {
        echo "<p style='color:green;'>✅ Thank you for your feedback, $username!</p>";
        //$data = "$username | $gender | $message | " . date('Y-m-d H:i:s') . "\n";
        //file_put_contents("feedbacks.txt", $data, FILE_APPEND);
    }
}
?>
