<?php
include 'db.php';
session_start();
if (!isset($_SESSION["id"]))
    header("Location:login.php");
$blogid = $_GET["blogid"];

$sql = $conn->prepare("select title,content,imgname from blog where id=?");
$sql->bind_param('i', $blogid);
$sql->execute();
$sql->store_result();
$sql->bind_result($oldtitle, $oldcontent, $oldimgname);
$sql->fetch();



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $imgname = $_FILES["img"]["name"];


    if (empty($_FILES["img"]["name"])) {
        $imgname = $oldimgname;
    } else {
        move_uploaded_file($_FILES["img"]["tmp_name"], "uploads/" . $_FILES["img"]["name"]);
    }

    $sql = $conn->prepare("update blog SET title =?, content=?, imgname=? where id=?");
    $sql->bind_param('sssi', $title, $content, $imgname, $blogid);
    if ($sql->execute()) {
        header('Location:dashboard.php');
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
            <form action="" method="post" enctype="multipart/form-data">
                <h2 class="text-center"> Edit blog</h2>
                <div class="mb-3">
                    <label for="" class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" id="" aria-describedby="helpId" placeholder=""
                        value="<?=$oldtitle ?>" />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Content</label>
                    <textarea type="text" class="form-control" name="content" id="" aria-describedby="helpId"
                        placeholder=""><?=$oldcontent ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Choose a picture for the blog</label>
                    <input type="file" accept="image/*" class="form-control" name="img" id="" aria-describedby="helpId"
                        placeholder="" />
                </div>
                <button type="submit" class="btn btn-success">
                    Confirm Changes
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