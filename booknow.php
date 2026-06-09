<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=rent_a_car;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $carId = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = :id");
        $stmt->execute(['id' => $carId]);
        $car = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$car){
            die("Car not found.");
        }
    } else {
        die("Invalid ID.");
    }

} catch(PDOException $e){
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($car['car_name']); ?> - Contact</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
        <style>
            body { scroll-behavior: smooth; background: #f8f9fa; }

            /* Navbar tweaks */
            .navbar-brand { font-weight: bold; letter-spacing: 1px; }

            /* Image hover */
            .card-img-hover { transition: transform 0.3s; cursor: pointer; border-radius: 8px; }
            .card-img-hover:hover { transform: scale(1.05); }

            /* Tags */
            .tag-badge { background: #0d6efd; color: white; margin-right: 5px; font-size: 0.85rem; }

            /* Contact button */
            .contact-btn { background: #198754; color: white; font-size: 1.1rem; padding: 10px 20px; border-radius: 50px; transition: all 0.3s; text-decoration: none; display: inline-block; }
            .contact-btn:hover { background: #145c39; color: white; text-decoration: none; transform: scale(1.05); }

            /* Return button */
            .return-btn { margin-bottom: 30px; }

            /* Card shadow */
            .card { box-shadow: 0 8px 20px rgba(0,0,0,0.1); border: none; }
        </style>
    </head>
    <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">D - Rent a Car</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#cars">Cars</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Return Button -->
        <a href="index.php" class="btn btn-secondary return-btn"><i class="fas fa-arrow-left"></i> Return to Home</a>

        <div class="row g-4 align-items-center">
            <!-- Car Image -->
            <div class="col-md-6">
                <div class="card">
                    <img src="admin/uploads/<?php echo $car['photo']; ?>" class="img-fluid card-img-hover" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
                </div>
            </div>

            <!-- Car Info -->
            <div class="col-md-6">
                <h2 class="mb-3"><?php echo htmlspecialchars($car['car_name']); ?></h2>
                <p class="lead"><?php echo htmlspecialchars($car['car_description']); ?></p>

                <div class="mb-3">
                    <p><strong>Price per Day:</strong> $<?php echo $car['price_per_day']; ?></p>
                    <p><strong>KM Limit per Day:</strong> <?php echo $car['km_limit_per_day'] ?? 'Unlimited'; ?></p>
                    <p><strong>Tags:</strong>
                        <?php 
                            if(!empty($car['tags'])){
                                $tags = explode(',', $car['tags']);
                                foreach($tags as $tag){
                                    echo '<span class="badge tag-badge">'.htmlspecialchars(trim($tag)).'</span>';
                                }
                            } else {
                                echo 'No tags';
                            }
                        ?>
                    </p>
                </div>

                <p class="fw-bold mt-3">Contact the Owner:</p>
                <a href="tel:<?php echo $car['contact_phone']; ?>" class="contact-btn mb-2"><i class="fas fa-phone"></i> <?php echo $car['contact_phone']; ?></a>
            </div>
        </div>

        <!-- Extra Description Section -->
        <div class="row mt-4">
            <div class="col">
                <h4>Details</h4>
                <p><?php echo nl2br(htmlspecialchars($car['car_description'])); ?></p>
            </div>
        </div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
