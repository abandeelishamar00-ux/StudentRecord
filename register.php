<?php
include 'db.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Student System</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1f1c2c, #928dab);
}

/* Glass Card */
.register-card {
    width: 100%;
    max-width: 420px;
    padding: 40px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    color: white;
}

.title {
    font-size: 24px;
    font-weight: 600;
    text-align: center;
}

.subtitle {
    font-size: 13px;
    text-align: center;
    opacity: 0.8;
    margin-bottom: 25px;
}

label {
    font-size: 13px;
    font-weight: 500;
}

.form-control {
    border-radius: 12px;
    padding: 10px;
    border: none;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.2);
}

.btn-register {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    border: none;
    padding: 10px;
    border-radius: 12px;
    font-weight: 500;
    color: white;
    transition: 0.3s;
}

.btn-register:hover {
    opacity: 0.9;
}

.footer {
    text-align: center;
    font-size: 13px;
    margin-top: 15px;
}

.footer a {
    color: #00c6ff;
    text-decoration: none;
    font-weight: 500;
}

.footer a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="register-card">

    <div class="title">📝 Create Account</div>
    <div class="subtitle">Register to access the Student System</div>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-register w-100">Register</button>

    </form>

    <div class="footer">
        Already have an account? <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>