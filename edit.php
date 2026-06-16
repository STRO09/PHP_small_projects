<?php
include 'db.php';
session_start();
if (!$_SESSION["id"]) {

    header("Location:login.php");
}

$eid = $_GET["id"];

$sql = $conn->prepare("select ename,edate,location,description,time from events where id=?");
$sql->bind_param('i', $eid);

$sql->execute();
$sql->store_result();
$sql->bind_result($duname, $ddate, $dlocation, $ddesc, $dtime);

$sql->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ename = $_POST["ename"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $category = $_POST["category"];
    $location = $_POST["location"];
    $desc = $_POST["desc"];

    $sql = $conn->prepare("update events set ename=?,edate=?,category=?,Location=?,description=?,time=? where id=?");
    $sql->bind_param('ssssssi', $ename, $date, $category, $location, $desc, $time, $eid);
    if ($sql->execute()) {
        echo "<script>alert('Event Updated');
       window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Event updating failed');
       window.location.href = 'dashboard.php';</script>";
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


    <style>
        body {
            background: linear-gradient(135deg,
                    #05cd87ff,
                    #05cacdff,
                    #055ccdff,
                    #4405cdff,
                    #7d05cdff);
            background-size: 400% 750%;
            animation: gradientan 7s ease infinite;
        }

        @keyframes gradientan {

            0%,
            100% {
                0% 50%
            }

            ,
            50% {
                100% 50%
            }
        }
    </style>
</head>

<body>

    <main>
        <div class="container col-4 mt-5 p-5" style="box-shadow: 0 0 0 5px rgba(0, 0, 0, 0.1);border-radius:1rem">
            <form action="" method="POST">
                <h2 class="text-center text-primary m-5">Edit Event</h2>
                <div class="mb-3">
                    <label for="" class="form-label">Event Name</label>
                    <input type="text" class="form-control" name="ename" id="" aria-describedby="helpId" placeholder=""
                        value="<?= $duname ?>" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" id="" aria-describedby="helpId" placeholder=""
                        value="<?= $ddate ?>" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Time</label>
                    <input type="time" class="form-control" name="time" id="" aria-describedby="helpId" placeholder=""
                        value="<?= $dtime ?>" />

                </div>
                <div class="mb-3">

                    <label for="" class="form-label">Category</label>
                    <select name="category" id="">
                        <option value="Concert">Concert</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Conference">Conference</option>
                        <option value="Festival">Festival</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Location</label>
                    <input type="text" class="form-control" name="location" id="" aria-describedby="helpId"
                        placeholder="" value="<?= $dlocation ?>" />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <div>
                        <textarea name="desc" id="" cols="50" rows="6"><?= $ddesc ?></textarea>
                    </div>

                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">
                        Confirm Changes
                    </button>

                </div>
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