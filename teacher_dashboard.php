<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "teacher"){
    header("Location: index.php");
    exit();
}

/* ================= ADD GRADE ================= */
if(isset($_POST['submit'])){

    $student = trim($_POST['student']);
    $subject = trim($_POST['subject']);
    $marks = (int)$_POST['marks'];

    // Grade Logic
    if($marks >= 90) $grade="A+";
    elseif($marks >= 80) $grade="A";
    elseif($marks >= 70) $grade="B+";
    elseif($marks >= 60) $grade="B";
    elseif($marks >= 50) $grade="C+";
    elseif($marks >= 40) $grade="C";
    else $grade="F";

    // Feedback Logic
    if($marks >= 90)
        $feedback="Outstanding performance!";
    elseif($marks >= 70)
        $feedback="Good job. Keep improving.";
    elseif($marks >= 40)
        $feedback="Satisfactory. You can do better.";
    else
        $feedback="Fail. Immediate improvement required.";

    // Secure Insert (Prepared Statement)
    $stmt = $conn->prepare("INSERT INTO grades(student_name,subject,marks,grade,feedback) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssiss", $student, $subject, $marks, $grade, $feedback);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Grade Added Successfully'); window.location.href='teacher_dashboard.php';</script>";
    exit();
}

/* ================= FETCH DATA ================= */

$grades = mysqli_query($conn,"SELECT * FROM grades ORDER BY id DESC");

$students = [];
$marks = [];
$gradeCount = ["A+"=>0,"A"=>0,"B+"=>0,"B"=>0,"C+"=>0,"C"=>0,"F"=>0];
$failCount = 0;
$totalStudents = 0;

while($row = mysqli_fetch_assoc($grades)){
    $students[] = $row['student_name'];
    $marks[] = $row['marks'];

    if(isset($gradeCount[$row['grade']])){
        $gradeCount[$row['grade']]++;
    }

    if($row['marks'] < 40){
        $failCount++;
    }

    $totalStudents++;
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.card{ border:none; border-radius:15px; }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
<span class="navbar-brand fw-bold">SmartGrade AI - Teacher</span>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</nav>

<div class="container mt-4">

<!-- SUMMARY CARDS -->
<div class="row mb-4">

<div class="col-md-4">
<div class="card text-white bg-primary shadow">
<div class="card-body">
<h5>Total Records</h5>
<h3><?php echo $totalStudents; ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-danger shadow">
<div class="card-body">
<h5>Failing Students</h5>
<h3><?php echo $failCount; ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-success shadow">
<div class="card-body">
<h5>System Status</h5>
<h6>AI Active</h6>
</div>
</div>
</div>

</div>

<div class="row">

<!-- ADD GRADE FORM -->
<div class="col-md-6">
<div class="card shadow mb-4">
<div class="card-body">
<h5>Add Student Grade</h5>

<form method="POST">
<input type="text" name="student" class="form-control mb-3" placeholder="Student Name" required>
<input type="text" name="subject" class="form-control mb-3" placeholder="Subject" required>
<input type="number" name="marks" class="form-control mb-3" placeholder="Marks" required min="0" max="100">
<button name="submit" class="btn btn-success w-100">Submit</button>
</form>

</div>
</div>
</div>

<!-- CHARTS -->
<div class="col-md-6">

<div class="card shadow mb-4">
<div class="card-body">
<h5>Student Marks</h5>
<canvas id="marksChart"></canvas>
</div>
</div>

<div class="card shadow">
<div class="card-body">
<h5>Grade Distribution</h5>
<canvas id="gradeChart"></canvas>
</div>
</div>

</div>

</div>

<!-- STUDENT LIST TABLE -->
<div class="card shadow mt-4">
<div class="card-body">
<h5>📋 Student Grade List</h5>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Student Name</th>
<th>Subject</th>
<th>Marks</th>
<th>Grade</th>
<th>Feedback</th>
</tr>
</thead>
<tbody>

<?php
$counter = 1;
$allGrades = mysqli_query($conn,"SELECT * FROM grades ORDER BY id DESC");

while($row = mysqli_fetch_assoc($allGrades)){
?>

<tr>
<td><?php echo $counter++; ?></td>
<td><?php echo htmlspecialchars($row['student_name']); ?></td>
<td><?php echo htmlspecialchars($row['subject']); ?></td>
<td><?php echo $row['marks']; ?>%</td>

<td>
<span class="badge bg-<?php
if($row['grade']=="A+" || $row['grade']=="A") echo "success";
elseif($row['grade']=="B+" || $row['grade']=="B") echo "primary";
elseif($row['grade']=="C+" || $row['grade']=="C") echo "warning";
else echo "danger";
?>">
<?php echo $row['grade']; ?>
</span>
</td>

<td><?php echo htmlspecialchars($row['feedback']); ?></td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

<!-- CHART SCRIPTS -->
<script>
const students = <?php echo json_encode($students); ?>;
const marks = <?php echo json_encode($marks); ?>;
const gradeData = <?php echo json_encode(array_values($gradeCount)); ?>;
const gradeLabels = ["A+","A","B+","B","C+","C","F"];

// Bar Chart
new Chart(document.getElementById("marksChart"), {
    type: "bar",
    data: {
        labels: students,
        datasets: [{
            label: "Marks",
            data: marks,
            backgroundColor: "#3498db"
        }]
    },
    options:{
        scales:{
            y:{ beginAtZero:true, max:100 }
        }
    }
});

// Pie Chart
new Chart(document.getElementById("gradeChart"), {
    type: "pie",
    data: {
        labels: gradeLabels,
        datasets: [{
            data: gradeData,
            backgroundColor: [
                "#2ecc71",
                "#3498db",
                "#9b59b6",
                "#f1c40f",
                "#1abc9c",
                "#e67e22",
                "#e74c3c"
            ]
        }]
    }
});
</script>

</body>
</html>
