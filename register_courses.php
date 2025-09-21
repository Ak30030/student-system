<?php
session_start();

// Check if the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location:log in.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "course_portal";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['courses'])) {
    $user_id = $_SESSION['user_id'];
    $courses = $_POST['courses'];

    // Remove old courses for this student
    $conn->query("DELETE FROM course_registrations WHERE user_id = $user_id");

    // Insert selected courses
    foreach ($courses as $course) {
        $stmt = $conn->prepare("INSERT INTO course_registrations (user_id, course_name) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $course);
        $stmt->execute();
    }

    echo "Courses registered successfully!";
} else {
    echo "No courses selected.";
}
?>
