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

        <div class="container my-5  ">
            <h2 class="text-center my-5">Registration Page</h2>
            <form action="" method="POST">

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="name" placeholder="" />
                    <label for="formId1">Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="usern" placeholder="" />
                    <label for="formId1">Username</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="mail" placeholder="" />
                    <label for="formId1">Email</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control" name="phone" placeholder="" />
                    <label for="formId1">Phone no</label>
                </div>


                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="pass" placeholder="" />
                    <label for="formId1">Password</label>
                </div>


                <button type="submit" class="btn btn-success" style="margin-left:600px !important">
                    Register
                </button>






            </form>
        </div>

    </main>


    <?php
    include 'db.php';


    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $name = $_POST["name"];
        $uname = $_POST["usern"];
        $mail = $_POST["mail"];
        $phone = $_POST["phone"];
        $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);

        if (empty($name) || empty($uname) || empty($mail) || empty($pass)) {
            echo "<script>alert('All fields are compulsory')</script>";
            exit;
        }



        $sql = $conn->prepare("insert into user(name,uname,email,phone,password) values(?,?,?,?,?)");

        $sql->bind_param('sssss', $name, $uname, $mail, $phone, $pass);
        if ($sql->execute()) {
            header('Location:login.php');
        }


    }
    ?>

    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>