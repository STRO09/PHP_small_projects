<?php
session_start();
include 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email) || empty($_POST['pass'])) {
        echo "<script>alert('Both fields are required');</script>";
    } else {
        $stmt = $conn->prepare('SELECT id, name, password FROM users where  email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $name, $hash);
        $stmt->fetch();

        if (password_verify($_POST['pass'], $hash)) {
            $_SESSION['id'] = $id;
            $_SESSION['name'] = $name;
            header('Location: home.php');
        } else {
            echo "<script>alert('Invalid credentials.');</script>";
            
        }
    }
    $stmt->close();
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <main>
        <div class="container my-5">
            <h2 class="text-center my-4">Login</h2>

            <form action="" method="POST" style="max-width:600px;margin:auto;">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" placeholder="" required />
                    <label>Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="pass" placeholder="" required />
                    <label>Password</label>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
                <a href="register.php" class="btn btn-link">Create account</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>