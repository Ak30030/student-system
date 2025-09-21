<?php
if (isset($_POST['index_no'])) {
    include "./db_conn1.php"; // must have $conn = mysqli_connect(...)

    function validate($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $index_no = validate($_POST['index_no']);
    $pass = validate($_POST['password']);
    $role = validate($_POST['role']);

    if (empty($index_no)) {
        header("location:../index.php?error=Index number is required");
        exit();
    } elseif (empty($pass)) {
        header("location:../index.php?error=Password is required");
        exit();
    } elseif (empty($role)) {
        header("location:../index.php?error=Select a role");
        exit();
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE index_no = ? AND role = ?");
        $stmt->bind_param("ss", $index_no, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password (assuming stored as hash)
            if (password_verify($pass, $user['pass'])) {
                session_start();
                $_SESSION['index_no'] = $user['index_no'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($role === "student") {
                    header("location:../log in.php");
                } elseif ($role === "Administrator") {
                    header("location:../admin_dashboard.php");
                } else {
                    header("location:../index.php?error=Invalid role");
                }
                exit();
            } else {
                header("location:../index.php?error=Wrong password");
                exit();
            }
        } else {
            header("location:../index.php?error=No user found with that index number and role");
            exit();
        }
    }
}
?>
