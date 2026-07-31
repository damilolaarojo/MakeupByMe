<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MakeupByMe</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">MakeupByMe</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#portfolio">Portfolio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Book Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero d-flex align-items-center text-center text-white">
        <div class="container">
            <h1 class="display-3 fw-bold">Enhancing Beauty, One Face at a Time</h1>
            <p class="lead mt-3">
                Professional makeup artist for weddings, parties, photoshoots and special events.
            </p>

            <a href="booking.php" class="btn btn-light btn-lg mt-4">
                Book an Appointment
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container py-5">
        <div class="row">
            <div class="col-md-6">
                <h2>About MakeupByMe</h2>
                <p>
                    MakeupByMe is a professional makeup booking and portfolio platform
                    designed to connect clients with quality beauty services.
                </p>
            </div>

            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1200&auto=format&fit=crop"
                     class="img-fluid rounded"
                     alt="Makeup">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-5">Our Services</h2>

            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <h4>Bridal Makeup</h4>
                        <p>Elegant bridal glam for your special day.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <h4>Party Makeup</h4>
                        <p>Look stunning for birthdays and parties.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <h4>Photoshoot Glam</h4>
                        <p>Professional makeup for photoshoots.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
<section id="portfolio" class="container py-5">

    <div class="text-center mb-5">
        <h2>Our Portfolio</h2>
        <p>Explore some of our recent makeup transformations.</p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?q=80&w=1200&auto=format&fit=crop"
                 class="img-fluid rounded shadow"
                 alt="Makeup">
        </div>

        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1200&auto=format&fit=crop"
                 class="img-fluid rounded shadow"
                 alt="Makeup">
        </div>

        <div class="col-md-4">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=1200&auto=format&fit=crop"
                 class="img-fluid rounded shadow"
                 alt="Makeup">
        </div>

    </div>

</section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>© 2026 MakeupByMe. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>