<?php
include 'db.php';
session_start();
if (!isset($_SESSION["id"]))
    header("Location:login.php");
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

<body style="background-color: aliceblue ;">
    <header>
        <!-- place navbar here -->
        <nav class="navbar navbar-expand-sm navbar-light" style="background-color: #5a5cc3ff;">
            <div class="container p-2">
                <button type="button" class="btn btn-success">
                    <a href="addblog.php" style="text-decoration: none; color: #fff;">Add blog➕</a>
                </button>
                <button type="button" class="btn btn-danger">
                    <a href="logout.php" class="ms-auto" style="text-decoration: none; color: #fff;">Logout</a>
                </button>

            </div>
        </nav>

    </header>
    <main>
        <div><h3 class="text-center m-5 " style="color:#5a5cc3ff;">Anime Blogs</h3></div>
        <div class="container d-flex flex-wrap flex-row">
            
            <?php
            $sql = $conn->prepare("select blog.*, uname from blog join user on blog.userid=user.id");
            $sql->execute();
            $sql->store_result();
            $sql->bind_result($blogid, $title, $content, $imgname, $createdAt, $userid, $uname);
            while ($sql->fetch()) {

                ?>
                <div class="card m-3 col-3 ms-auto" style=" box-shadow: 0 4px 16px rgba(0,0,0,0.15);">
                    <?php if (!empty($imgname)) { ?> <img class="card-img-top" height="300px"
                            src="uploads/<?php echo $imgname ?>" alt="Title" /> <?php } ?>

                    <div class="card-body p-3">
                        <h4 class="card-title"><?php echo $title ?></h4>
                        <p class="card-text"><?php echo $content ?></p>
                        <small> By <?php echo $uname ?> , created At: <?php echo $createdAt ?></small>
                    </div>


                    <?php
                    if ($_SESSION["id"] == $userid) {

                        ?>
                        <div class="card-footer">
                            <button type="button" class="btn btn-success">
                                <a href="edit.php?blogid=<?= $blogid ?>" style="text-decoration: none; color: #fff;">Edit
                                    blog</a>
                            </button>
                            <button type="button" class="btn btn-danger">
                                <a href="delete.php?blogid=<?= $blogid ?>" class="ms-auto"
                                    style="text-decoration: none; color: #fff;">Delete</a>
                            </button>
                        </div>
                        <?php
                    }
                    ?>

                </div>

                <?php
            }
            ?>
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