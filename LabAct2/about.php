<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My About Page</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<body>
  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold"  href="index.html">Gym bro</a>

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

<!-- IMAGE SECTION -->
<section class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Gallery</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <img src="pic/deadlift.webp" class="img-fluid rounded shadow" alt="Gallery Image 1">
            <p class="text-center mt-2 text-muted">Deadlift - A fundamental compound exercise that builds strength in your back, legs, and core.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/lmao.webp" class="img-fluid rounded shadow" alt="Gallery Image 2">
            <p class="text-center mt-2 text-muted">Training - Intense gym sessions to maximize your fitness goals and build muscle mass.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/bruh.webp" class="img-fluid rounded shadow" alt="Gallery Image 3">
            <p class="text-center mt-2 text-muted">Strength - Commitment to pushing your limits and achieving peak physical performance.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/gym.webp" class="img-fluid rounded shadow" alt="Gallery Image 4">
            <p class="text-center mt-2 text-muted">Gym Life - Your dedicated space for transformation, growth, and becoming the best version of yourself.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/sam.webp" class="img-fluid rounded shadow" alt="Gallery Image 1">
            <p class="text-center mt-2 text-muted">Sam - A dedicated gym member who consistently pushes their limits and achieves their fitness goals.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/Jeff.webp" class="img-fluid rounded shadow" alt="Gallery Image 2">
            <p class="text-center mt-2 text-muted">Jeff - A dedicated gym member who consistently pushes their limits and achieves their fitness goals.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/chris.webp" class="img-fluid rounded shadow" alt="Gallery Image 3">
            <p class="text-center mt-2 text-muted">Chris - A dedicated gym member who consistently pushes their limits and achieves their fitness goals.</p>
        </div>
        <div class="col-md-6 col-lg-3">
            <img src="pic/arnold.webp" class="img-fluid rounded shadow" alt="Gallery Image 4">
            <p class="text-center mt-2 text-muted">Arnold - A dedicated gym member who consistently pushes their limits and achieves their fitness goals.</p>
        </div>
    </div>
</section>

</body>
</html>