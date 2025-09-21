<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Registration System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">KTU System</a>
  </div>
</nav>
  
<div class="container mt-4">
<h1>Registration Form</h1>
<p>Register to become a student.</p>

<?php if (isset($_GET['error'])) { ?>
  <div class="alert alert-danger"><?php echo $_GET['error']; ?></div>
<?php } ?>
<?php if (isset($_GET['success'])) { ?>
  <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
<?php } ?>

<form action="PHP/Register_action.php" method="POST" class="custom-form">
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Index Number</label>
        <input type="text" class="form-control" name="index_no" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Programme</label>
        <input type="text" class="form-control" name="programme" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Year</label>
        <input type="text" class="form-control" name="year" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contact</label>
        <input type="text" class="form-control" name="contact" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
    </div>
    <input type="hidden" name="role" value="student">
    <button type="submit" class="btn btn-success">Register</button>
</form>
</div>

</body>
</html>
