
<?php include "../includes/header.php"; ?>

<section class="catalog-header">
    <div>
        <span class="badge">OUR VEHICLE COLLECTION</span>
        <h1>Find Your Perfect <span>Ride</span></h1>
        <p>Explore our collection and discover the right vehicle for your journey.</p>
    </div>
</section>

<section class="catalog">

    <div class="catalog-toolbar">
        <div>
            <h2>Available Vehicles</h2>
            <p>Explore our rental collection</p>
        </div>

        <input
            type="text"
            id="carSearch"
            placeholder="Search vehicles..."
        >
    </div>

    <div class="category-filters">
        <button class="filter-btn active" data-category="all">
            All Vehicles
        </button>

        <button class="filter-btn" data-category="sedan">
            Sedans
        </button>

        <button class="filter-btn" data-category="suv">
            SUVs
        </button>

        <button class="filter-btn" data-category="luxury">
            Luxury
        </button>
    </div>

    <div class="catalog-grid" id="carGrid">

        <!-- TOYOTA COROLLA -->

        <article class="vehicle-card" data-category="sedan">

            <div class="vehicle-image">
                <img
                    src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80"
                    alt="Toyota Corolla"
                >
                <span class="availability">Available</span>
            </div>

            <div class="vehicle-info">
                <span class="vehicle-type">SEDAN</span>
                <h3>Toyota Corolla</h3>
                <p class="vehicle-description">Comfortable everyday driving.</p>

                <div class="vehicle-features">
                    <span>Automatic</span>
                    <span>5 Seats</span>
                    <span>AC</span>
                </div>

                <div class="vehicle-price">
                    <div>
                        <strong>2,500 ETB</strong>
                        <small>/ day</small>
                    </div>

                    <a href="car-details.php?car=corolla" class="details-btn">
                        Details →
                    </a>
                </div>
            </div>

        </article>

        <!-- HYUNDAI TUCSON -->

        <article class="vehicle-card" data-category="suv">

            <div class="vehicle-image">
                <img
                    src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=900&q=80"
                    alt="Hyundai Tucson"
                >
                <span class="availability">Available</span>
            </div>

            <div class="vehicle-info">
                <span class="vehicle-type">SUV</span>
                <h3>Hyundai Tucson</h3>
                <p class="vehicle-description">Space and comfort for adventures.</p>

                <div class="vehicle-features">
                    <span>Automatic</span>
                    <span>5 Seats</span>
                    <span>AC</span>
                </div>

                <div class="vehicle-price">
                    <div>
                        <strong>4,000 ETB</strong>
                        <small>/ day</small>
                    </div>

                    <a href="car-details.php?car=tucson" class="details-btn">
                        Details →
                    </a>
                </div>
            </div>

        </article>

        <!-- PORSCHE 911 -->

        <article class="vehicle-card" data-category="luxury">

            <div class="vehicle-image">
                <img
                    src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80"
                    alt="Porsche 911"
                >
                <span class="availability">Available</span>
            </div>

            <div class="vehicle-info">
                <span class="vehicle-type">LUXURY</span>
                <h3>Porsche 911</h3>
                <p class="vehicle-description">A premium driving experience.</p>

                <div class="vehicle-features">
                    <span>Automatic</span>
                    <span>2 Seats</span>
                    <span>AC</span>
                </div>

                <div class="vehicle-price">
                    <div>
                        <strong>8,500 ETB</strong>
                        <small>/ day</small>
                    </div>

                    <a href="car-details.php?car=porsche" class="details-btn">
                        Details →
                    </a>
                </div>
            </div>

        </article>

    </div>

    <p id="noResults" hidden>No vehicles found.</p>

</section>

<?php include "../includes/footer.php"; ?>
