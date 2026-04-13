<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Record System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        min-height: 100vh;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 20px;
        color: white;
    }

    .title {
        font-weight: bold;
        letter-spacing: 1px;
    }

    table {
        border-radius: 10px;
        overflow: hidden;
    }
</style>
</head>

<body>

<div class="container py-5">

    <!-- Header -->
    <div class="glass-card d-flex justify-content-between align-items-center mb-4">
        <h2 class="title">🎓 Student Record System</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <!-- Add Student -->
    <div class="glass-card mb-4">
        <h4 class="mb-3">➕ Add Student</h4>

        <form method="POST" action="add.php" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>

            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="col-md-3">
                <input type="text" name="course" class="form-control" placeholder="Course" required>
            </div>

            <div class="col-md-3">
                <button class="btn btn-success w-100">Add Student</button>
            </div>
        </form>
    </div>

    <!-- Student List -->
    <div class="glass-card">
        <h4 class="mb-3">📋 Student List</h4>

        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM students");

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['course']}</td>
                    <td>
                        <a href='view.php?id={$row['id']}' class='btn btn-sm btn-info'>View</a>
                        <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this student?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>