<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "student"){
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : "dashboard";

$result = mysqli_query($conn,"SELECT * FROM grades");

$total = 0;
$count = 0;
$failCount = 0;

$subjects = [];
$marksData = [];

// Strength & Weakness Variables
$highestMark = -1;
$lowestMark = 101;
$strongestSubject = "N/A";
$weakestSubject = "N/A";

while($row = mysqli_fetch_assoc($result)){
    $total += $row['marks'];
    $count++;
    $subjects[] = $row['subject'];
    $marksData[] = $row['marks'];

    if($row['marks'] < 40){
        $failCount++;
    }

    // Strongest Subject
    if($row['marks'] > $highestMark){
        $highestMark = $row['marks'];
        $strongestSubject = $row['subject'];
    }

    // Weakest Subject
    if($row['marks'] < $lowestMark){
        $lowestMark = $row['marks'];
        $weakestSubject = $row['subject'];
    }
}

$average = $count > 0 ? round($total/$count,2) : 0;

// AI Performance Level
if($average >= 80){
    $performance = "Excellent";
    $aiMessage = "Outstanding performance! Keep shining 🌟";
}
elseif($average >= 60){
    $performance = "Good";
    $aiMessage = "Good progress. Aim even higher 🚀";
}
elseif($average >= 40){
    $performance = "Average";
    $aiMessage = "You can improve with more focus 📚";
}
else{
    $performance = "Needs Improvement";
    $aiMessage = "Immediate attention required ⚠";
}

// Gap Analysis
$difference = $highestMark - $lowestMark;

if($difference > 30){
    $analysisMessage = "Large performance gap detected. Focus more on $weakestSubject.";
}
else{
    $analysisMessage = "Your performance is balanced across subjects. Keep it consistent!";
}

// Re-fetch for table
$result = mysqli_query($conn,"SELECT * FROM grades");
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background: #f4f6f9;
}
.card{
    border:none;
    border-radius:15px;
}
.table thead{
    background:#2c3e50;
    color:white;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark" style="background:linear-gradient(90deg,#2c3e50,#3498db);">
<div class="container-fluid">
<span class="navbar-brand fw-bold">SmartGrade AI</span>
<div>
<span class="text-white me-3">Welcome, <?php echo $_SESSION['name']; ?></span>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container mt-4">

<!-- Summary Cards -->
<div class="row mb-4">

<div class="col-md-3">
<div class="card bg-primary text-white shadow">
<div class="card-body">
<h6>Average</h6>
<h3><?php echo $average; ?>%</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white shadow">
<div class="card-body">
<h6>Total Subjects</h6>
<h3><?php echo $count; ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card <?php echo $failCount>0?'bg-danger':'bg-info'; ?> text-white shadow">
<div class="card-body">
<h6>Fail Subjects</h6>
<h3><?php echo $failCount; ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-dark text-white shadow">
<div class="card-body">
<h6>Performance</h6>
<h5><?php echo $performance; ?></h5>
</div>
</div>
</div>

</div>

<!-- Strength & Weakness -->
<div class="row mb-4">

<div class="col-md-6">
<div class="card shadow border-start border-success border-4">
<div class="card-body">
<h5 class="text-success">🟢 Strongest Subject</h5>
<h4><?php echo $strongestSubject; ?></h4>
<p>Score: <strong><?php echo $highestMark; ?>%</strong></p>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card shadow border-start border-danger border-4">
<div class="card-body">
<h5 class="text-danger">🔴 Weakest Subject</h5>
<h4><?php echo $weakestSubject; ?></h4>
<p>Score: <strong><?php echo $lowestMark; ?>%</strong></p>
</div>
</div>
</div>

</div>

<!-- AI Insight -->
<div class="alert alert-info text-center shadow">
🤖 AI Insight: <?php echo $aiMessage; ?>
</div>

<!-- Gap Analysis -->
<div class="alert alert-warning text-center shadow">
📊 AI Subject Analysis: <?php echo $analysisMessage; ?>
</div>

<!-- Chart -->
<div class="card shadow mb-4">
<div class="card-body">
<h5>Performance Chart</h5>
<canvas id="performanceChart"></canvas>
</div>
</div>

<!-- Grades Table -->
<div class="card shadow">
<div class="card-body">
<h4>Your Grades</h4>

<table class="table table-hover align-middle">
<thead>
<tr>
<th>Subject</th>
<th>Marks</th>
<th>Progress</th>
<th>Grade</th>
<th>Status</th>
<th>Feedback</th>
</tr>
</thead>
<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['subject']; ?></td>

<td><strong><?php echo $row['marks']; ?>%</strong></td>

<td>
<div class="progress" style="height:8px;">
<div class="progress-bar <?php echo $row['marks']>=40?'bg-success':'bg-danger'; ?>" 
style="width: <?php echo $row['marks']; ?>%;">
</div>
</div>
</td>

<td>
<?php
$grade = $row['grade'];
$color = "secondary";

if($grade == "A+" || $grade == "A") $color="success";
elseif($grade == "B+" || $grade == "B") $color="primary";
elseif($grade == "C+" || $grade == "C") $color="warning";
elseif($grade == "F") $color="danger";
?>

<span class="badge bg-<?php echo $color; ?>">
<?php echo $grade; ?>
</span>
</td>

<td>
<?php if($row['marks'] >= 40){ ?>
<span class="text-success fw-bold">Pass</span>
<?php } else { ?>
<span class="text-danger fw-bold">Fail</span>
<?php } ?>
</td>

<td><?php echo $row['feedback']; ?></td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

<!-- Chart Script -->
<script>
const ctx = document.getElementById('performanceChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($subjects); ?>,
        datasets: [{
            label: 'Marks',
            data: <?php echo json_encode($marksData); ?>,
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
</script>

</body>
</html>
