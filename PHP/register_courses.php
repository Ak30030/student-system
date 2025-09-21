<?php
// 1. Connect to the database
$servername = "localhost";
$username = "root"; // your MySQL username
$password = "";     // your MySQL password
$dbname = "course_table"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get form data
$student_name = $_POST['student_name'] ?? 'John Doe'; // (you can get this from login/session later)
$index_no = $_POST['index_no'] ?? 'BCT12345';    // (same here, for now dummy data)
$year  = $_POST['year'] ?? '2';

if (isset($_POST['courses'])) {
    // Convert array of courses into comma-separated string
    $courses = implode(", ", $_POST['courses']);

    // 3. Insert into table
    $sql = "INSERT INTO student_courses (student_name, index_no, year, courses_registered) 
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $student_name, $index_no, $year, $courses);

    if ($stmt->execute()) {
        echo " Courses registered successfully!";
        echo "<br><a href='index.php'>Go Back</a>";
    } else {
        echo " Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo " Please select at least one course.";
}

$conn->close();
?>
