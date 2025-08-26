<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$student = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class = $_POST['class'];
    // Use prepared statement for security
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, class=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $class, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Student</h2>
    <form method="POST" class="row g-3">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>
        <div class="col-md-3">
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="class" class="form-control" value="<?php echo htmlspecialchars($student['class']); ?>">
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
</body>
</html>