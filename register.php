<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fname = $_POST["fname"];
    $uname = $_POST["uname"];
    $mail = $_POST["mail"];
    $phone = $_POST["phone"];

    if ($_POST["pass"] != $_POST["cpass"]) {

        echo "<script>alert('Passwords must be matching');
        window.location.href = 'Register.php';</script>
        </script>";

    }
    $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    $sql = $conn->prepare("insert into users(fullname,username,email,phone,password) values(?,?,?,?,?)");
    $sql->bind_param('sssss', $fname, $uname, $mail, $phone, $pass);
    if ($sql->execute()) {
        echo "<script>alert('Registration successful');
       window.location.href = 'Login.php';</script>";
    } else {
        echo "<script>alert('Registration failed');
       window.location.href = 'Register.php';</script>";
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
                <h2 class="text-center text-primary m-5">Registration Form</h2>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="fname" id="formId1" placeholder="" required />
                    <label for="formId1">Full Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="uname" id="formId1" placeholder="" required />
                    <label for="formId1">Username</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="mail" id="formId1" placeholder="" required />
                    <label for="formId1">Email</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="tel" class="form-control" name="phone" id="formId1" placeholder="" required />
                    <label for="formId1">Phone Number</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="pass" id="formId1" placeholder="" required />
                    <label for="formId1">Password</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="cpass" id="formId1" placeholder="" required />
                    <label for="formId1">Confirm Password</label>
                </div>

                <button type="submit" class="btn btn-success">
                    Register
                </button>

                <div class="my-3">
                    <label for="formId1">Already have an account? <a href="Login.php">Sign in</a></label>
                </div>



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