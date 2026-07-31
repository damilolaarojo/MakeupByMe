<?php
session_start();

include 'connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}

$sql = "SELECT * FROM bookings";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <span class="navbar-brand">
            Admin Dashboard
        </span>

        <a href="logout.php"
           class="btn btn-light">
            Logout
        </a>

    </div>
</nav>

<div class="container py-5">

    <h2 class="mb-4">
        All Bookings
    </h2>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Service</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo $row['phone']; ?></td>

                    <td><?php echo $row['email']; ?></td>

                    <td><?php echo $row['appointment_date']; ?></td>

                    <td><?php echo $row['service']; ?></td>

                    <td><?php echo $row['message']; ?></td>

                    <td>
    <a href="delete.php?id=<?php echo $row['id']; ?>"
       class="btn btn-danger btn-sm">

       Delete
    </a>
</td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>