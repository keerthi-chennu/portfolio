<?php
// =============================================
// CONTACT FORM HANDLER
// Receives form data via POST method
// Inserts data into MySQL database (CREATE)
// =============================================

// Include database connection
require_once 'config.php';

// Check if form was submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---- Receive data using $_POST ----
    // $_POST is a superglobal array that collects form data sent with method="POST"
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $inquiry_type = mysqli_real_escape_string($conn, $_POST['inquiry_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // ---- Server-side validation ----
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    if (empty($message)) {
        $errors[] = "Message is required";
    }

    if (empty($errors)) {
        // ---- INSERT data into database (CREATE operation) ----
        $sql = "INSERT INTO contacts (name, email, subject, inquiry_type, message)
                VALUES ('$name', '$email', '$subject', '$inquiry_type', '$message')";

        if (mysqli_query($conn, $sql)) {
            // Success! Redirect back with success message
            header("Location: ../contact.html?status=success");
            exit();
        } else {
            // Database error
            header("Location: ../contact.html?status=error&msg=" . urlencode(mysqli_error($conn)));
            exit();
        }
    } else {
        // Validation errors
        $errorMsg = implode(", ", $errors);
        header("Location: ../contact.html?status=error&msg=" . urlencode($errorMsg));
        exit();
    }
} else {
    // If someone tries to access this file directly (not via form)
    header("Location: ../contact.html");
    exit();
}

// Close database connection
mysqli_close($conn);
?>
