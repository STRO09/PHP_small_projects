<?php
include 'db.php';
session_start();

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
    <header>
        <!-- place navbar here -->
        <nav class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">Event Manager</a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="home.php" aria-current="page">Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="addevent.php">Add Event</a>
                        </li>


                    </ul>

                    <form class="d-flex my-2 my-lg-0">
                        <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">
                            <a href="register.php" style="text-decoration: none;">Register</a>
                        </button>
                    </form>
                    <form class="d-flex my-2 my-lg-0 ms-2">
                        <button class="btn btn-outline-danger my-2 my-sm-0" type="submit">
                             <a href="logout.php" style="text-decoration: none; color: red;">Logout</a>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

    </header>
    <main>
        <div class="container col-8 my-5">
            <div class="row justify-content-center align-items-center g-2">
                <div class="table-responsive">
                    <table class="table table-primary">
                        <thead>
                            <tr>
                                <th scope="col">Event ID</th>
                                <th scope="col">Event Name</th>
                                <th scope="col">Date</th>
                                <th scope="col">Category</th>
                                <th scope="col">Location</th>
                                <th scope="col">Description</th>
                                <th scope="col">Time</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $conn->prepare("select id,ename,edate,category,location,description,time from events where uid=?");
                            $sql->bind_param('i', $_SESSION["id"]);
                            $sql->execute();
                            $sql->store_result();
                            $sql->bind_result($eid,$ename, $date, $category, $location, $desc, $time);

                            while ($sql->fetch()) { ?>
                                <tr class="">
                                    <td><?=$eid ?></td>
                                    <td><?=$ename ?></td>
                                    <td><?=$date ?></td>
                                    <td><?=$category ?></td>
                                    <td><?=$location ?></td>
                                    <td><?=$desc ?></td>
                                    <td><?=$time ?></td>
                                    <td><a href="edit.php?id=<?=$_SESSION["id"]?>">Edit</a></td>
                                    <td><a href="delete.php?id=<?=$_SESSION["id"]?>" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a></td>
                                    
                                </tr>
                            <?php }
                            ?>


                        </tbody>
                    </table>
                </div>




            </div>

        </div>

    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>