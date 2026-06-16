<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $uname = $_POST["uname"];
    $pass = $_POST["pass"];

    $sql = $conn->prepare("select id,password from user where uname = ?");
    $sql->bind_param('s', $uname);
    $sql->execute();
    $sql->store_result();
    $sql->bind_result($id, $hash);
    if ($sql->fetch() && password_verify($pass, $hash)) {
        $_SESSION["name"] = $uname;
        $_SESSION["id"] = $id;

        header("Location:dashboard.php");
    } else {
        echo "<script>alert('Wrong credentials')</script>";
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
           <div class="container mt-5 p-5 col-5 rounded" style="background-color: aliceblue ; box-shadow: 0 4px 16px rgba(0,0,0,0.15);">
            <form action="" method="post">
                <h2 class="text-center"> Login form</h2>
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input type="text" class="form-control" name="uname" pattern="[A-Za-z]+" id=""
                        aria-describedby="helpId" placeholder="" />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input type="password" class="form-control" name="pass" id="" aria-describedby="helpId"
                        placeholder="" />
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