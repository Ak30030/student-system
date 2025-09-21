<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Registration System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">COMPSSA SYSTEM</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon bg-light"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admins.html">Admins</a></li>
        <li class="nav-item"><a class="nav-link" href="Students.html">Students</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="img-container">
  <img src="images/img1.jpg" alt="My Image" class="small-img" />
</div>

<div class="container">
  <h1>Welcome to Kumasi Technical University</h1>
  <h2>Department of Computer Science</h2>
  <p>Manage student registrations efficiently and access user/admin panels with ease.</p>
</div>

<!-- Login Form -->
<form action="PHP/db_login.php" method="POST" class="custom-form"> 

  <!-- Error Message -->
  <?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-danger" role="alert">
      <?php echo $_GET['error']; ?>
    </div>
  <?php } ?>

  <div class="mb-3">
    <label for="index_no" class="form-label">Index Number</label>
    <input type="text" class="form-control" id="index_no" 
           name="index_no" 
           value="<?php if(isset($_GET['index_no'])) echo ($_GET['index_no']); ?>" 
           placeholder="Enter index number" required>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div style="position:relative;">
    <input type="password" class="form-control" id="password" 
           name="password" 
           value="<?php if(isset($_GET['password'])) echo ($_GET['password']); ?>" 
           placeholder="Enter password" required>
           <i class="far fa-eye" id="togglepassword" style="position: absolute; right:10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
           </div>
  </div>

  <div class="mb-3">
    <label for="role" class="form-label">Login As</label>
    <select id="role" name="role" class="form-select form-select-sm text-muted" required>
      <option value="" disabled selected hidden>Select role</option>
      <option value="student">Student</option>
      <option value="Administrator">Administrator</option>
    </select>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-2">
    <a href="Register.php" class="btn btn-primary mb-1">Register</a>
    <button type="submit" class="btn btn-success w-25">Log In</button>
  </div>
</form>
<script>
  const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');

  togglePassword.addEventListener('click', function () {
    // Toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);

    // Toggle the eye icon style
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
  });
</script>


</body>
</html>
