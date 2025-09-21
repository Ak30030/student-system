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

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Course Portal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon bg-light"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Select Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Print</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="#" onclick="logout()">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card p-4">
          <h3 class="text-center mb-4">Select and Register Courses</h3>
          <form action="register_courses.php" method="POST" id="courseform">
            <label class="form-label">Choose Courses:</label>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value="DATABASE" id="course1">
              <label class="form-check-label" for="course1">DATABASE MANAGEMENT SYSTEM</label>
            </div>

            <div class="form-check" >
              <input class="form-check-input" type="checkbox" name="courses[]" value="IT INNOVATION" id="course2">
              <label class="form-check-label" for="course2">IT INNOVATION</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value="DATA STRUCTURE AND ALGORITHM" id="course3">
              <label class="form-check-label" for="course3">DATA STRUCTURE AND ALGORITHM</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value="DATA COMM" id="course4">
              <label class="form-check-label" for="course4">DATA COMMUNICATION AND NETWORKING</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value=" WED FRAME WORK" id="course5">
              <label class="form-check-label" for="course5">WEB FRAME WORKS</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]"value="ENTERPRENUERSHIP" id="course6">
              <label class="form-check-label" for="course6">ENTERPRENUERSHIP</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value="SOFTWARE MANAGEMENT AND IT PROJECT." id="course7">
              <label class="form-check-label" for="course7">SOFTWARE MANAGEMENT AND IT PROJECT</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="courses[]" value="ARTIFICIAL INTELLIGENCE" id="course8">
              <label class="form-check-label" for="course8">ARTIFICIAL INTELLIGENCE</label>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
              <button type="submit" class="btn btn-primary">Register</button>
              <button type="button" class="btn btn-secondary" onclick="printCourses()">Print</button>
              <button type="button" class="btn btn-danger" onclick="logout()"><a href="index.php">logout</a></button>
            </div>
          </form>

          <div class="mt-4" id="registeredCourses" style="display:none;">
            <h5>Registered Courses:</h5>
            <ul class="list-group" id="courseList"></ul>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("courseform").addEventListener("submit", function (e) {
     // e.preventDefault();
      const checkboxes = document.querySelectorAll('.form-check-input:checked');
      const courseList = document.getElementById("courseList");
      courseList.innerHTML = "";

      checkboxes.forEach(box => {
        const li = document.createElement("li");
        li.className = "list-group-item";
        li.innerText = box.value;
        courseList.appendChild(li);
      });

      if (checkboxes.length > 0) {
        document.getElementById("registeredCourses").style.display = "block";
      } else {
        alert("Please select at least one course.");
      }
    });

    function printCourses() {
      const registered = document.getElementById("registeredCourses");
      const courseItems = registered.querySelectorAll("li");

      if (registered.style.display === "none" || courseItems.length === 0) { 
      alert("No courses to print. Please register first.");
    return;
      }
      
      window.print();
    }

    function logout() {
      alert("You have been logged out.");
      window.location.href = "login.php";
    }
  </script>
</body>
</html>
