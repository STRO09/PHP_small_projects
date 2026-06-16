<?php include 'db.php';
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: home.php');
    exit;
}

$sql = $conn->prepare("SELECT title, description, due_date FROM tasks WHERE tid=?");
$sql->bind_param(
    'i',
    $id
);
$sql->execute();
$task = $sql->get_result()->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $due =$_POST['due_date'];
    $today = date('Y-m-d');
    if ($due < $today) {
        echo "<script>alert('Due Date cannot be in the past')</script>";
    } 
    
    $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, due_date=? WHERE
 tid=?");
    $stmt->bind_param('sssi', $title, $desc, $due, $id);

    if ($stmt->execute())
        header('Location: home.php');
} ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container my-5">
        <h3>Edit Task</h3>
        <form method="POST" class="border p-4 bg-white rounded">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="title" id="title"
                    value="<?= htmlspecialchars($task['title']); ?>" placeholder="Title" required>
                <label for="title">Title</label>
            </div>

            <div class="form-floating mb-3">
                <textarea class="form-control" name="desc" id="desc" placeholder="Description" style="height:120px;"
                    required><?= htmlspecialchars($task['description']); ?></textarea>
                <label for="desc">Description</label>
            </div>

            <div class="form-floating mb-3">
                <input type="date" class="form-control" name="due_date" id="due_date"
                    value="<?= htmlspecialchars($task['due_date']); ?>" placeholder="Due Date" required min="<?= date('Y-m-d'); ?>">
                <label for="due_date">Due Date</label>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</body>

</html>