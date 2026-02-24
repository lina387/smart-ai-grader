<?php
session_start();
include("config/db.php");

if($_SESSION['role'] != "teacher"){
    header("Location: index.php");
}

if(isset($_POST['submit'])){

    $student = $_POST['student'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];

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

    mysqli_query($conn,"INSERT INTO grades(student_name,subject,marks,grade,feedback)
    VALUES('$student','$subject','$marks','$grade','$feedback')");

    echo "<script>alert('Grade Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Grade</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-body">
<h3>Add Student Grade</h3>

<form method="POST">
<input type="text" name="student" class="form-control mb-3" placeholder="Student Name" required>
<input type="text" name="subject" class="form-control mb-3" placeholder="Subject" required>
<input type="number" name="marks" class="form-control mb-3" placeholder="Marks" required>
<button name="submit" class="btn btn-success">Submit</button>
</form>

</div>
</div>
</div>

</body>
</html>
