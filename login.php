<?php
session_start();
include 'db.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password == $user['password']) {
        $_SESSION['user'] = $user['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Student System</title>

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

.login-card {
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

.btn-login {
    background: #00c6ff;
    background: linear-gradient(to right, #0072ff, #00c6ff);
    border: none;
    padding: 10px;
    border-radius: 12px;
    font-weight: 500;
    color: white;
    transition: 0.3s;
}

.btn-login:hover {
    opacity: 0.9;
}

.alert {
    border-radius: 10px;
    font-size: 13px;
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

<div class="login-card">

    <div class="title">🎓 Student System</div>
    <div class="subtitle">Login to access your dashboard</div>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-login w-100">Login</button>

    </form>

    <div class="footer">
        No account? <a href="register.php">Create one</a>
    </div>

</div>

</body>
</html>