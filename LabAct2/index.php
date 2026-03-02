<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Landing Page</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- LOADING SCREEN -->
<div id="loadingScreen" class="loading-screen">
    <div class="loading-content">
        <i class="fas fa-dumbbell gym-icon"></i>
        <h1>Gym Bro</h1>
        <p>Loading...</p>
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold"  href="index.php">Gym bro</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CAROUSEL HERO -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">

        <div class="carousel-item active" style="background-image: url('carousel/1078069.webp');">
            <div class="carousel-caption text-start">
                <h1 class="display-4 fw-bold">Welcome to My Website</h1>
                <p class="lead">Simple landing page gamit ang Bootstrap</p>
                <a href="login.html" class="btn btn-primary btn-lg">Get Started</a>
            </div>
        </div>

        <div class="carousel-item" style="background-image: url(carousel/4722395.webp);">
            <div class="carousel-caption">
                <h1 class="display-4 fw-bold">Fast & Responsive</h1>
                <p class="lead">Mabilis sa lahat ng devices</p>
                <a href="about.html" class="btn btn-light btn-lg">Learn More</a>
            </div>
        </div>

        <div class="carousel-item" style="background-image: url(carousel/barbl.webp);">
            <div class="carousel-caption text-end">
                <h1 class="display-4 fw-bold">Modern Design</h1>
                <p class="lead">Malinis at professional look</p>
                <a href="contact.html" class="btn btn-warning btn-lg">Contact Us</a>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url(carousel/wp7661263.webp);">
            <div class="carousel-caption text-end">
                <h1 class="display-4 fw-bold">Don't have an account?</h1>
                <p class="lead">Just register here</p>
                <a href="register.html" class="btn btn-warning btn-lg">Register</a>
            </div>
        </div>
    </div>


    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- FEATURES -->
<section class="container my-5">
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Get big</h5>
                    <p class="card-text">Build muscle and increase strength with our training programs.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Be a member now!</h5>
                    <p class="card-text">Join our fitness community and start your journey to a healthier lifestyle.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Be healthy</h5>
                    <p class="card-text">Maintain a healthy lifestyle with our fitness and nutrition programs.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Meet the trainers</h5>
                <p class="card-text">Meet our professional trainers who are dedicated to helping you achieve your fitness goals.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">See the best version of your self</h5>
                <p class="card-text">Transform your body and mind with our comprehensive fitness programs.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Start your fitness journey</h5>
                <p class="card-text">Begin your transformation today with our expertly designed fitness programs.</p>
            </div>
        </div>
    </div>
    </div>
    
</section>

<!-- IMAGE SECTION -->
<section class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Trainers</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <img src="pic/coach 3.1.webp" class="img-fluid rounded shadow" alt="Gallery Image 1">
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/Coach 1.webp" class="img-fluid rounded shadow" alt="Gallery Image 2">
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/coach 3.2.webp" class="img-fluid rounded shadow" alt="Gallery Image 3">
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/coach 4.webp" class="img-fluid rounded shadow" alt="Gallery Image 4">
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    © 2026 My Website
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
