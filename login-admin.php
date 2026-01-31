<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="bootstrap/css/styles.css" rel="stylesheet">
  <style>
  /* Background dan font */
body {
    background: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Container login */
.container {
    max-width: 400px;
    margin-top: 80px;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}

/* Judul */
h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

/* Label */
label {
    font-weight: 500;
    color: #555;
}

/* Input */
.form-control {
    border-radius: 6px;
    padding: 10px;
    border: 1px solid #ccc;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0px 0px 6px rgba(0,123,255,0.4);
}

/* Tombol */
.btn-primary {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border-radius: 6px;
    transition: background 0.3s ease;
}

.btn-primary:hover {
    background: #0056b3;
}

/* Tombol kembali */
.btn-secondary {
    margin-top: 15px;
    padding: 8px 20px;
    border-radius: 6px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    transition: background 0.3s ease;
}

.btn-secondary:hover {
    background: #5a6268;
    color: #fff;
}
</style>
</head>
<body>
    
<div class="container mt-4">
    <h2>Login Admin</h2>
    <form action="proses-login.php" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" class="form-control" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>
<br>
<center>
<a href="index.php" class="btn btn-secondary">Kembali </a>
</center>
</body>
</html>