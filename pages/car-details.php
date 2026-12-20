
<?php
include "../includes/header.php";

$cars = [
    "corolla" => [
        "name" => "Toyota Corolla",
        "type" => "SEDAN",
        "image" => "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80",
        "alt" => "Toyota Corolla",
        "description" => "Enjoy comfortable, reliable, and practical everyday driving with the Toyota Corolla.",
        "price" => "2,500",
        "transmission" => "Automatic",
        "seats" => "5 Passengers",
        "fuel" => "Petrol",
        "ac" => "Available"
    ],

    "tucson" => [
        "name" => "Hyundai Tucson",
        "type" => "SUV",
        "image" => "https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=1200&q=80",
        "alt" => "Hyundai Tucson SUV",
        "description" => "Experience spacious comfort and versatility for family trips and everyday adventures.",
        "price" => "4,000",
        "transmission" => "Automatic",
        "seats" => "5 Passengers",
        "fuel" => "Petrol",
        "ac" => "Available"
    ],

    "porsche" => [
        "name" => "Porsche 911",
        "type" => "LUXURY VEHICLE",
        "image" => "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80",
        "alt" => "Porsche 911",
        "description" => "Experience premium comfort, elegant design, and an exciting driving experience with this luxury vehicle.",
        "price" => "8,500",
        "transmission" => "Automatic",
        "seats" => "2 Passengers",
        "fuel" => "Petrol",
        "ac" => "Available"
    ]
];

$carId = $_GET["car"] ?? "porsche";

if (!array_key_exists($carId, $cars)) {
    http_response_code(404);
    $car = null;
} else {
    $car = $cars[$carId];
}
?>

<section class="car-details">

    <a href="cars.php" class="back-link">← Back to vehicles</a>

    <?php if ($car): ?>

        <div class="details-layout">

            <div class="details-image">
                <img
                    src="<?php echo htmlspecialchars($car["image"]); ?>"
                    alt="<?php echo htmlspecialchars($car["alt"]); ?>"
                >
            </div>

            <div class="details-content">

                <span class="vehicle-type">
                    <?php echo htmlspecialchars($car["type"]); ?>
                </span>

                <h1>
                    <?php echo htmlspecialchars($car["name"]); ?>
                </h1>

                <p class="details-description">
                    <?php echo htmlspecialchars($car["description"]); ?>
                </p>

                <div class="details-price">
                    <strong>
                        <?php echo htmlspecialchars($car["price"]); ?> ETB
                    </strong>
                    <span>per day</span>
                </div>

                <div class="specifications">

                    <div>
                        <span>Transmission</span>
                        <strong><?php echo htmlspecialchars($car["transmission"]); ?></strong>
                    </div>

                    <div>
                        <span>Seats</span>
                        <strong><?php echo htmlspecialchars($car["seats"]); ?></strong>
                    </div>

                    <div>
                        <span>Fuel</span>
                        <strong><?php echo htmlspecialchars($car["fuel"]); ?></strong>
                    </div>

                    <div>
                        <span>Air Conditioning</span>
                        <strong><?php echo htmlspecialchars($car["ac"]); ?></strong>
                    </div>

                </div>

                <a href="login.php" class="booking-btn">
                    Login to Book Vehicle →
                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="details-content">
            <h1>Vehicle Not Found</h1>
            <p>The vehicle you're looking for doesn't exist.</p>
            <a href="cars.php" class="booking-btn">
                Browse Vehicles
            </a>
        </div>

    <?php endif; ?>

</section>

<?php include "../includes/footer.php"; ?>
