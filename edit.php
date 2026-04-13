<?php
include 'db.php';

$id = $_GET['id'];

if ($_POST) {
    $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);
    header("Location: index.php");
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            max-width: 600px;
            margin-top: 80px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        h3 {
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .btn-secondary:hover {
            background-color: #5c636a;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card p-4">

        <h3 class="mb-3">Edit Student Information</h3>

        <form method="POST">

            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control mb-3"
                   value="<?= htmlspecialchars($student['name']) ?>" required>

            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control mb-3"
                   value="<?= htmlspecialchars($student['email']) ?>" required>

            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control mb-4"
                   value="<?= htmlspecialchars($student['course']) ?>" required>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update Student</button>
            </div>

        </form>

    </div>
</div>

</body>
</html>