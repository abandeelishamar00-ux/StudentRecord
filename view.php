<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "Student not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Student</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #eef2f7;
    }

    .wrapper {
        max-width: 700px;
        margin: 80px auto;
    }

    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        background: #ffffff;
    }

    .header {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .title {
        font-size: 22px;
        font-weight: 600;
        color: #1f2d3d;
    }

    .subtitle {
        font-size: 13px;
        color: #6c757d;
    }

    .info-box {
        background: #f8f9fa;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .label {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 3px;
    }

    .value {
        font-size: 15px;
        font-weight: 500;
        color: #212529;
    }

    .btn-primary {
        background-color: #4a90e2;
        border: none;
        border-radius: 8px;
    }

    .btn-secondary {
        border-radius: 8px;
    }

    .actions {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .badge-id {
        background: #4a90e2;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        float: right;
    }
</style>
</head>

<body>

<div class="wrapper">

    <div class="card p-4">

        <div class="header">
            <div class="title">
                Student Details
                <span class="badge-id">ID: <?= $student['id'] ?></span>
            </div>
            <div class="subtitle">Complete information record from the database</div>
        </div>

        <div class="info-box">
            <div class="label">Full Name</div>
            <div class="value"><?= htmlspecialchars($student['name']) ?></div>
        </div>

        <div class="info-box">
            <div class="label">Email Address</div>
            <div class="value"><?= htmlspecialchars($student['email']) ?></div>
        </div>

        <div class="info-box">
            <div class="label">Course / Program</div>
            <div class="value"><?= htmlspecialchars($student['course']) ?></div>
        </div>

        <div class="actions">
            <a href="index.php" class="btn btn-secondary">Back</a>
            <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-primary">Edit Record</a>
        </div>

    </div>

</div>

</body>
</html>