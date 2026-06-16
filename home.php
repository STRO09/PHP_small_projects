<?php
session_start();
include 'db.php';
$sql = $conn->query("select * from product");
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

<style>
    .insert-form {
        width: 600px;
        border: 1px solid black;
    }

    .header {
        height:100px;
        border: 1px solid black;
    }
</style>

<body>

<header>
        <div
            class="header d-flex direction-row m-2 p-3"
        >
           <div class="container">
            <h2><i>Hello, <?php echo $_SESSION['name'] ?></i></h2>
        </div> <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
        </header>
        
    <main>


        <form action="" method="POST" class="insert-form mx-4 p-5 rounded">
            <h4 class="mx-2 mb-4">Add a Product</h4>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="pname" placeholder="" />
                <label for="formId1">Product Name</label>
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="desc" placeholder="" />
                <label for="formId1">Description</label>
            </div>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" name="price" placeholder="" />
                <label for="formId1">Price</label>
            </div>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" name="quantity" placeholder="" />
                <label for="formId1">Quantity</label>
            </div>

            <button type="submit" class="btn btn-success">
                Insert
            </button>
        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] === "POST") {


            $pname = $_POST["pname"];
            $desc = $_POST["desc"];
            $price = $_POST["price"];
            $quantity = $_POST["quantity"];

            $sql = $conn->prepare("insert into product(pname,description,price,quantity) values(?,?,?,?)");
            $sql->bind_param('ssdi', $pname, $desc, $price, $quantity);

            if ($sql->execute()) {
                header('Location:home.php');
            }
        }

        ?>

        <div class="container m-5 p-5">

        <h3 class="m-4">Products: </h3>
            <div class="table-responsive">
                <table class="table table-light">
                    <thead>
                        <tr>
                            <th scope="col">Product Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $sql->fetch_assoc()) {

                            ?>
                            <tr>
                                <td><?php echo $row["pname"]?></td>
                                <td><?php echo $row["description"]?></td>
                                <td><?php echo $row["price"]?></td>
                                <td><?php echo $row["quantity"]?></td>
                                <td><a href="update.php?id=<?=$row["pid"]?>">Edit</a></td>
                                <td><a href="delete.php?id=<?=$row["pid"]?>">Delete</a></td>
                                
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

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