
<?php include "includes/header.php"; ?>

<section class="hero">

    <div class="hero-content">
        <span class="badge">PREMIUM CAR RENTALS</span>

        <h1>Find Your Perfect Ride.<br>
            <span>Drive Your Next Adventure.</span>
        </h1>

        <p>
            Discover premium vehicles, flexible rental options,
            and a seamless booking experience.
        </p>

        <a href="pages/cars.php" class="primary-btn">
            Explore Our Cars →
        </a>
    </div>

</section>

<section class="search-section">

    <h2>Find Your Ride</h2>

    <form action="pages/cars.php" method="GET"
          class="search-form">

        <div>
            <label>Pickup Date</label>
            <input type="date" name="pickup_date" required>
        </div>

        <div>
            <label>Return Date</label>
            <input type="date" name="return_date" required>
        </div>

        <button type="submit">Search Cars</button>

    </form>

</section>

<section class="featured">

    <div class="section-heading">
        <span>OUR COLLECTION</span>
        <h2>Explore Popular Vehicles</h2>
        <p>Choose the right vehicle for your next journey.</p>
    </div>

    <div class="car-grid">

        <div class="car-card">
            <div class="car-placeholder">🚘</div>
            <h3>Toyota Corolla</h3>
            <p>Comfortable • Economical</p>
            <div class="car-bottom">
                <strong>2,500 ETB <small>/ day</small></strong>
                <a href="pages/cars.php">View Details →</a>
            </div>
        </div>

        <div class="car-card">
            <div class="car-placeholder">🚙</div>
            <h3>Hyundai Tucson</h3>
            <p>SUV • Family Comfort</p>
            <div class="car-bottom">
                <strong>4,000 ETB <small>/ day</small></strong>
                <a href="pages/cars.php">View Details →</a>
            </div>
        </div>

        <div class="car-card">
            <div class="car-placeholder">🏎️</div>
            <h3>Honda Civic</h3>
            <p>Modern • Stylish</p>
            <div class="car-bottom">
                <strong>3,000 ETB <small>/ day</small></strong>
                <a href="pages/cars.php">View Details →</a>
            </div>
        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>
