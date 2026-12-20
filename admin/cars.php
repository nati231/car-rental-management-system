
<?php
session_start();

$successMessage = "";
$errorMessage = "";

if (!isset($_SESSION["vehicles"])) {
    $_SESSION["vehicles"] = [
        [
            "name" => "Toyota Corolla",
            "category" => "Sedan",
            "price" => 2500,
            "image" => "",
            "status" => "Available"
        ],
        [
            "name" => "Hyundai Tucson",
            "category" => "SUV",
            "price" => 4000,
            "image" => "",
            "status" => "Available"
        ],
        [
            "name" => "Porsche 911",
            "category" => "Luxury",
            "price" => 12000,
            "image" => "",
            "status" => "Available"
        ]
    ];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $vehicleName = trim($_POST["vehicleName"] ?? "");
    $vehicleCategory = $_POST["vehicleCategory"] ?? "";
    $vehiclePrice = $_POST["vehiclePrice"] ?? "";

    $allowedCategories = ["sedan", "suv", "luxury"];

    if (
        $vehicleName === "" ||
        !in_array($vehicleCategory, $allowedCategories, true) ||
        !is_numeric($vehiclePrice) ||
        $vehiclePrice <= 0
    ) {
        $errorMessage = "Please enter valid vehicle information.";

    } elseif (
        !isset($_FILES["vehicleImage"]) ||
        $_FILES["vehicleImage"]["error"] !== UPLOAD_ERR_OK
    ) {
        $errorMessage = "Please select a valid vehicle image.";

    } elseif ($_FILES["vehicleImage"]["size"] > 5 * 1024 * 1024) {
        $errorMessage = "Image size must not exceed 5 MB.";

    } else {

        $temporaryFile = $_FILES["vehicleImage"]["tmp_name"];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $temporaryFile);
        finfo_close($finfo);

        $allowedImages = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!array_key_exists($mimeType, $allowedImages)) {
            $errorMessage = "Only JPG, PNG, and WEBP images are allowed.";

        } else {

            $uploadDirectory = __DIR__ . "/../assets/images/cars/";

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $fileName = bin2hex(random_bytes(16)) . "." . $allowedImages[$mimeType];

            $destination = $uploadDirectory . $fileName;

            if (move_uploaded_file($temporaryFile, $destination)) {

                $_SESSION["vehicles"][] = [
                    "name" => $vehicleName,
                    "category" => ucfirst($vehicleCategory),
                    "price" => (float) $vehiclePrice,
                    "image" => "../assets/images/cars/" . $fileName,
                    "status" => "Available"
                ];

                $successMessage = "Vehicle added successfully!";

            } else {
                $errorMessage = "Unable to upload the vehicle image.";
            }
        }
    }
}

$vehicles = $_SESSION["vehicles"];

$totalVehicles = count($vehicles);
$availableVehicles = 0;
$rentedVehicles = 0;

foreach ($vehicles as $vehicle) {
    if ($vehicle["status"] === "Available") {
        $availableVehicles++;
    } else {
        $rentedVehicles++;
    }
}

include "../includes/header.php";
?>

<section class="admin-cars-page">

    <!-- Messages -->
    <?php if ($successMessage !== ""): ?>
        <p class="success-message">
            <?= htmlspecialchars($successMessage) ?>
        </p>
    <?php endif; ?>

    <?php if ($errorMessage !== ""): ?>
        <p class="error-message">
            <?= htmlspecialchars($errorMessage) ?>
        </p>
    <?php endif; ?>


    <!-- Add Vehicle Form -->
    <div class="vehicle-form-container" id="vehicleForm" hidden>

        <h2>Add New Vehicle</h2>

        <form
            id="addVehicleForm"
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="vehicle-form-grid">

                <div>
                    <label for="vehicleName">Vehicle Name</label>

                    <input
                        type="text"
                        id="vehicleName"
                        name="vehicleName"
                        placeholder="Toyota Corolla"
                        required
                    >
                </div>

                <div>
                    <label for="vehicleCategory">Category</label>

                    <select
                        id="vehicleCategory"
                        name="vehicleCategory"
                        required
                    >
                        <option value="">Choose category</option>
                        <option value="sedan">Sedan</option>
                        <option value="suv">SUV</option>
                        <option value="luxury">Luxury</option>
                    </select>
                </div>

                <div>
                    <label for="vehiclePrice">Price Per Day (ETB)</label>

                    <input
                        type="number"
                        id="vehiclePrice"
                        name="vehiclePrice"
                        min="1"
                        placeholder="2500"
                        required
                    >
                </div>

                <div>
                    <label for="vehicleImage">Vehicle Image</label>

                    <input
                        type="file"
                        id="vehicleImage"
                        name="vehicleImage"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >
                </div>

            </div>

            <div class="vehicle-form-actions">

                <button type="submit" class="admin-add-btn">
                    Save Vehicle
                </button>

                <button
                    type="button"
                    onclick="toggleVehicleForm()"
                    class="vehicle-cancel-btn"
                >
                    Cancel
                </button>

            </div>

        </form>

    </div>


    <!-- Page Header -->
    <div class="admin-cars-header">

        <div>
            <span class="admin-badge">ADMINISTRATION</span>

            <h1>Manage <span>Vehicles</span></h1>

            <p>
                Manage your fleet, vehicle information, and availability.
            </p>
        </div>

        <button
            class="admin-add-btn"
            type="button"
            onclick="toggleVehicleForm()"
        >
            + Add New Vehicle
        </button>

    </div>


    <!-- Statistics -->
    <div class="admin-cars-stats">

        <div class="admin-stat-card">
            <span>Total Vehicles</span>
            <h2><?= $totalVehicles ?></h2>
        </div>

        <div class="admin-stat-card">
            <span>Available</span>
            <h2><?= $availableVehicles ?></h2>
        </div>

        <div class="admin-stat-card">
            <span>Rented</span>
            <h2><?= $rentedVehicles ?></h2>
        </div>

    </div>


    <!-- Vehicle Inventory -->
    <div class="admin-cars-table">

        <h2>Vehicle Inventory</h2>

        <div class="admin-car-row admin-car-heading">
            <span>Vehicle</span>
            <span>Category</span>
            <span>Price / Day</span>
            <span>Status</span>
            <span>Actions</span>
        </div>

        <?php foreach ($vehicles as $vehicle): ?>

            <div class="admin-car-row">

                <span class="admin-vehicle-info">

                    <?php if (!empty($vehicle["image"])): ?>

                        <img
                            src="<?= htmlspecialchars($vehicle["image"]) ?>"
                            alt="<?= htmlspecialchars($vehicle["name"]) ?>"
                            class="admin-vehicle-thumbnail"
                        >

                    <?php endif; ?>

                    <?= htmlspecialchars($vehicle["name"]) ?>

                </span>

                <span>
                    <?= htmlspecialchars($vehicle["category"]) ?>
                </span>

                <span>
                    <?= number_format($vehicle["price"]) ?> ETB
                </span>

                <span class="admin-available">
                    <?= htmlspecialchars($vehicle["status"]) ?>
                </span>

                <span class="admin-actions">

                    <button type="button" disabled>
                        Edit
                    </button>

                    <button type="button" disabled>
                        Delete
                    </button>

                </span>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<?php include "../includes/footer.php"; ?>
