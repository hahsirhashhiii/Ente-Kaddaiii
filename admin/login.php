<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #121212; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: #1e1e1e; padding: 40px; border-radius: 15px; width: 100%; max-width: 400px; border: 1px solid #d4af37; }
        h3 { color: #d4af37; text-align: center; margin-bottom: 30px; }
        .btn-gold { background: #d4af37; color: black; font-weight: bold; width: 100%; }
    </style>
</head>
<body>
    <div class="login-card text-white">
        <h3>ADMIN LOGIN</h3>
        <form action="login_process.php" method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-gold">LOGIN</button>
        </form>
    </div>
</body>
</html>
