<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "db_conn1.php";

    $name = trim($_POST['name']);
    $index_no = trim($_POST['index_no']);
    $programme = trim($_POST['programme']);
    $year = trim($_POST['year']);
    $contact = trim($_POST['contact']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if index number exists
    $check = $conn->prepare("SELECT id FROM users WHERE index_no = ?");
    $check->bind_param("s", $index_no);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: ../Register.php?error=Index number already registered");
        exit();
    }

    // Hash password
    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO users (name, index_no, programme, year, contact, pass, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $index_no, $programme, $year, $contact, $hashed_pass, $role);

    if ($stmt->execute()) {
        header("Location: ../index.php?success=Registration successful. Please login.");
    } else {
        header("Location: ../Register.php?error=Registration failed. Try again.");
    }

    $stmt->close();
    $conn->close();
}
?>
