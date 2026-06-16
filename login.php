<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $uname = $_POST["uname"];

    if ($_POST["pass"] != $_POST["cpass"]) {

        echo "<script>alert('Passwords must be matching')</script>";
        exit;
    }
    $pass = $_POST["pass"];
    $sql = $conn->prepare("select id,password from users where username=?");
    $sql->bind_param('s', $uname);

    $sql->execute();
    $sql->store_result();
    $sql->bind_result($uid, $hash);
    if (
        $sql->fetch() && password_verify(
            $pass
            ,
            $hash
        )
    ) {
        $_SESSION["id"] = $uid;
        $_SESSION["uname"] = $uname;
        echo "<script>alert('Login successful');
       window.location.href = 'home.php';</script>";
    } else {
        echo "<script>alert('Login failed');
       window.location.href = 'Login.php';</script>";
    }

}


?>



<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>

    <main>
        <div class="container col-4 mt-5 p-5" style="box-shadow: 0 0 0 5px rgba(0, 0, 0, 0.1);border-radius:1rem">
            <form action="" method="POST">
                <h2 class="text-center text-primary m-5">Login Form</h2>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="uname" id="formId1" placeholder="" required />
                    <label for="formId1">Username</label>
                </div>


                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="pass" id="formId1" placeholder="" required />
                    <label for="formId1">Password</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="cpass" id="formId1" placeholder="" required />
                    <label for="formId1">Confirm Password</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Login
                </button>


            </form>
        </div>

    </main>

    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>