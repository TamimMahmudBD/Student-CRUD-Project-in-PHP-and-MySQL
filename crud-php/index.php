<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
        }
        .container {
            max-width: 900px;
            margin-top: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07);
            padding: 32px 40px 40px 40px;
        }
        h2 {
            font-weight: 700;
            margin-bottom: 32px;
            color: #2d3748;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem #0d6efd33;
        }
        .btn-primary {
            background: linear-gradient(90deg, #0d6efd 60%, #2563eb 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #2563eb 60%, #0d6efd 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Student Management</h2>

        <!-- Add Form -->
        <form method="POST" action="add.php" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-3">
                <input type="text" name="phone" class="form-control" placeholder="Phone" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="class" class="form-control" placeholder="Class">
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
        </form>

        <!-- Show Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Class</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM students");
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>".htmlspecialchars($row['name'])."</td>
                                <td>".htmlspecialchars($row['email'])."</td>
                                <td>".htmlspecialchars($row['phone'])."</td>
                                <td>".htmlspecialchars($row['class'])."</td>
                                <td>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>No students found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>