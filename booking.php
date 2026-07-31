<?php

include 'connect.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $appointment_date = $_POST['appointment_date'];
    $service = $_POST['service'];
    $message = $_POST['message'];

    $sql = "INSERT INTO bookings
    (name, phone, email, appointment_date, service, message)

    VALUES
    ('$name', '$phone', '$email',
    '$appointment_date', '$service', '$message')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Booking Successful!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="index.php" class="navbar-brand fw-bold">
                MakeupByMe
            </a>
        </div>
    </nav>

    <!-- Booking Form -->
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow p-4">
                    <h2 class="text-center mb-4">
                        Book an Appointment
                    </h2>

                    <form action="" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Appointment Date</label>
                            <input type="date"
                                   name="appointment_date"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Service Type</label>

                            <select name="service"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Service
                                </option>

                                <option value="Bridal Makeup">
                                    Bridal Makeup
                                </option>

                                <option value="Party Makeup">
                                    Party Makeup
                                </option>

                                <option value="Photoshoot Glam">
                                    Photoshoot Glam
                                </option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>

                            <textarea name="message"
                                      class="form-control"
                                      rows="4"></textarea>
                        </div>

                        <button type="submit"
                                name="submit"
                                class="btn btn-dark w-100">
                            Submit Booking
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </section>

</body>
</html>