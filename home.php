<?php session_start();
include 'db.php';
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['id'];
$name = $_SESSION['name'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $desc = trim($_POST['desc']);
    $due = $_POST['due_date'];
    if ($due === '') {
        $due = null;
    }
    if ($desc=== '') {
        $desc = null;
    }
    $today = date('Y-m-d');
    if ($due < $today) {
        echo "<script>alert('Due Date cannot be in the past')</script>";
    } 
    if ($title) {
        $status = 'Pending';
        $sql = $conn->prepare("INSERT INTO tasks (title, description, due_date, status, uid) VALUES (?,?,?,?,?)");
        $sql->bind_param('sssss', $title, $desc, $due, $status, $id);
        $sql->execute();
        header('Location: home.php');
    }
}
$sql = $conn->prepare("SELECT * FROM tasks WHERE uid=? ORDER BY due_date ASC");
$sql->bind_param('s', $id);
$sql->execute();
$result = $sql->get_result(); ?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>


<body class="bg-light">

    <header class="bg-dark text-white p-3 d-flex justify-content-between align-items
center">
        <h4>Hello, <?php echo htmlspecialchars($name); ?> 👋</h4>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </header>
    <div class="container my-4">
        <h3 class="mb-3">Add New Task</h3>
        <form method="POST" class="border
 p-4 bg-white rounded">
            <div class="form-floating mb-3"> <input type="text" class="form-control" name="title" placeholder="Title"
                    required> <label>Title</label> </div>
            <div class="form-floating mb-3">
                <textarea class="form-control" name="desc" placeholder="Description" ></textarea>
                <label>Description</label>
            </div>
            <div class="form-floating mb-3">
                <input type="date" class="form-control" name="due_date" min="<?= date('Y-m-d'); ?>">
                <label>Due Date</label>
            </div>
            <button type="submit" class="btn btn-success">Add Task</button>
        </form>
    </div>

    <div class="container my-5">
        <h3>Your Tasks</h3>
        <table class="table table-bordered table-striped bg
white">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody> <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?=
                                htmlspecialchars($row['title']); ?>
                        </td>
                        <td><?= htmlspecialchars($row['description']); ?></td>
                        <td>
                            <?=
                                htmlspecialchars($row['due_date']); ?>
                        </td>
                        <td> <?php if ($row['status'] === 'Completed'): ?> <span class="badge bg-success">Completed</span>
                            <?php else: ?> <span class="badge bg-warning text-dark">Pending</span> <?php endif; ?> 
                        </td>
                        <td> <a href="update.php?id=<?= $row['tid'] ?>" class="btn btn-primary btn-sm">Edit</a> 
                        <a href="delete.php?id=<?= $row['tid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>     
                        <?php if ($row['status'] !== 'Completed'): ?> <a href="mark_complete.php?id=<?= $row['tid'] ?>" class="btn btn-success btn-sm">Mark Complete</a> <?php endif; ?> </td>
                    </tr> <?php endwhile; ?> 
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>