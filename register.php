<?php
session_start();
include 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $mail = trim($_POST['mail']);
    $phone = trim($_POST['phone']);

    if($_POST['pass'] != $_POST['cpass']) {
       echo "<script>alert('Passwords do not match!');</script>"; 
    }

    elseif (empty($name) || empty($phone) || empty($mail) || empty($_POST['pass'])) {
        echo "<script>alert('All fields are required.');</script>";
        
    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address.');</script>";
    } else {
        // check if email already exists
        $chk = $conn->prepare('SELECT id FROM users where email = ? LIMIT 1');
        $chk->bind_param('s',  $mail);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            echo "<script>alert('Email already used.');</script>";
        } else {
            $hash = password_hash($_POST['pass'], PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
            $ins->bind_param('ssss', $name, $mail, $phone, $hash);

            if ($ins->execute()) {
                header('Location: login.php');
                exit;
            } else {
                echo 'Database error. Please try again.';
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Register - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <main>
        <div class="container my-5">
            <h2 class="text-center my-4">Register</h2>

            <form action="" method="POST" style="max-width:600px;margin:auto;">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="name" placeholder="" required />
                    <label>Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="mail" placeholder="" required />
                    <label>Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="phone" placeholder="" />
                    <label>Phone</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="pass" placeholder="" required />
                    <label>Password</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="cpass" placeholder="" required />
                    <label>Confirm Password</label>
                </div>

                <button type="submit" class="btn btn-success">Register</button>
                <p>Already have an account?<a href="login.php" class="btn btn-link">Login</a></p>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>