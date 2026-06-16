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

<body><?php 
include 'db.php';

$id = isset($_GET["id"])?$_GET["id"]:null;

if(isset($_GET["id"])){

    $sql =$conn-> prepare("select pname,description,price,quantity from product where pid=?");

    $sql -> bind_param('i',$id);
    $sql -> execute();
    $product = $sql ->get_result()->fetch_assoc();
}
?>

    <main>
        <form action="" method="POST" class="insert-form mx-4 p-5 rounded">
            <h4 class="mx-2 mb-4">Update Product</h4>

            <div class="form-floating mb-3">
                <input type="hidden" class="form-control" name="pname" placeholder=""/>
                <label for="formId1">Product Id</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="pname" placeholder=""   value="<?=$product['pname'] ?>"/>
                <label for="formId1">Product Name</label>
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="desc" placeholder=""  value="<?=$product['description'] ?>"/>
                <label for="formId1">Description</label>
            </div>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" name="price" placeholder=""  value="<?=$product['price'] ?>" />
                <label for="formId1">Price</label>
            </div>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" name="quantity" placeholder=""  value="<?=$product['quantity'] ?>" />
                <label for="formId1">Quantity</label>
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>
        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] === "POST") {


            $pname = $_POST["pname"];
            $desc = $_POST["desc"];
            $price = $_POST["price"];
            $quantity = $_POST["quantity"];

            $sql = $conn->prepare("update product SET pname=?,description=?,price=?,quantity=? where pid=?");
            $sql->bind_param('ssdii', $pname, $desc, $price, $quantity,$id);

            if ($sql->execute()) {
                header('Location:home.php');
            }
        }

        ?>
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