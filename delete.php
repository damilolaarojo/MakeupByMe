<?php

include 'connect.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM bookings WHERE id=$id";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        header("Location: dashboard.php");

    } else {

        echo "Delete Failed";
    }
}

?>