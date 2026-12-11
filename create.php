<?php require_once "db.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
<nav class="nav bg-black p-2 flex gap-4 flex-row align-items-center">
<img src="UPSC.svg" alt="Université Pontificale du Saint-Câlice" height="48px">
    <span class="text-white h3">Student Management System</span>
</nav>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Add New Student</h4>
        </div>

        <div class="card-body">

            <form action="add.php" method="POST">

                <div class="mb-3">
                    <label>Student Number</label>
                    <input type="text"
                           name="student_number"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text"
                           name="first_name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text"
                           name="last_name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Course</label>
                    <select name="course" class="form-select" required>
                        <option value="">Select Course</option>
                        <option value="BSIT">BSIT</option>
                        <option value="BSCS">BSCS</option>
                        <option value="BSIS">BSIS</option>
                        <option value="BMMA">BMMA</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Year Level</label>
                    <select name="year_level" class="form-select" required>
                        <option value="">Select Year</option>
                        <option value="1">First Year</option>
                        <option value="2">Second Year</option>
                        <option value="3">Third Year</option>
                        <option value="4">Fourth Year</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Student
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>

<div class="container">
  <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
    <div class="col-md-4 d-flex align-items-center gap-4">
      <span class="text-muted">Del Castillo CRC Ⅲ • Gan HLG</span>
      <i class="text-muted">CIT17-3H</i>
    </div>
  </footer>
</div>

</body>
</html>