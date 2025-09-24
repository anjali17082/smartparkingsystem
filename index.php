<?php include 'includes/header.php'; ?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Smart Parking Solutions</h1>
                <p class="lead">Find and book parking slots with our advanced system. Save time and avoid hassle.</p>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn btn-primary btn-lg mt-3">Get Started</a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-primary btn-lg mt-3">Book a Slot</a>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <img src="images/parking-hero.jpg" alt="Smart Parking" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row text-center">
        <div class="col-md-4 feature-box">
            <div class="feature-icon mb-3">
                <i class="fas fa-search-location fa-3x"></i>
            </div>
            <h3>Find Parking</h3>
            <p>Quickly find available parking slots near your destination.</p>
        </div>
        <div class="col-md-4 feature-box">
            <div class="feature-icon mb-3">
                <i class="fas fa-calendar-check fa-3x"></i>
            </div>
            <h3>Book Online</h3>
            <p>Reserve your parking spot in advance with our easy booking system.</p>
        </div>
        <div class="col-md-4 feature-box">
            <div class="feature-icon mb-3">
                <i class="fas fa-credit-card fa-3x"></i>
            </div>
            <h3>Secure Payment</h3>
            <p>Pay safely with our secure payment processing system.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>