<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=rent_a_car;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Merr filter nga GET
    $categoryFilter = isset($_GET['category_id']) && $_GET['category_id'] != "" ? $_GET['category_id'] : null;

    // Pagination
    $perPage = 9;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $perPage;

    // Merr totalin e makinave për llogaritje faqe
    if ($categoryFilter) {
        $totalStmt = $pdo->prepare("SELECT COUNT(*) FROM cars WHERE category_id = :cat_id");
        $totalStmt->execute(['cat_id' => $categoryFilter]);
    } else {
        $totalStmt = $pdo->query("SELECT COUNT(*) FROM cars");
    }
    $totalCars = $totalStmt->fetchColumn();
    $totalPages = ceil($totalCars / $perPage);

    // Merr makinat e faqes aktuale
    if ($categoryFilter) {
        $stmt = $pdo->prepare("SELECT * FROM cars WHERE category_id = :cat_id ORDER BY id ASC LIMIT :offset, :perpage");
        $stmt->bindValue(':cat_id', $categoryFilter, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perpage', $perPage, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM cars ORDER BY id ASC LIMIT :offset, :perpage");
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perpage', $perPage, PDO::PARAM_INT);
        $stmt->execute();
    }
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Merr kategoritë për filter dropdown
    $categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>D - Rent a Car</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
        <style>
            body { scroll-behavior: smooth; }
            .hero { height: 80vh; position: relative; overflow: hidden; color: white; text-shadow: 2px 2px 10px #000; }
            .hero-slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; transition: opacity 1s ease-in-out; opacity: 0; }
            .hero-slide.active { opacity: 1; }
            .hero-content { position: relative; z-index: 2; top: 50%; transform: translateY(-50%); }
            .hero-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; padding: 10px 15px; cursor: pointer; font-size: 1.5rem; z-index: 3; border-radius: 50%; transition: background 0.3s; }
            .hero-btn:hover { background: rgba(0,0,0,0.7); }
            .hero-prev { left: 20px; }
            .hero-next { right: 20px; }
            .card:hover { transform: scale(1.05); transition: 0.3s; }
            .card-img-top { height: 200px; object-fit: cover; }
            .feature-icon { font-size: 2.5rem; color: #0d6efd; }
            .form-select { max-width: 250px; }

            .card-text {
                display: -webkit-box;        /* për WebKit */
                -webkit-line-clamp: 1;       /* WebKit */
                -webkit-box-orient: vertical;/* WebKit */
                
                display: box;                /* Standard (opsional) */
                line-clamp: 1;               /* Standard */
                box-orient: vertical;        /* Standard */
                
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">D - Rent a Car</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#cars">Cars</a></li>
                        <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <section class="hero">
            <?php if(!empty($cars)): ?>
                <?php foreach($cars as $i => $car): ?>
                    <div class="hero-slide <?php echo $i===0?'active':''; ?>" style="background-image:url('admin/uploads/<?php echo $car['photo']; ?>');"></div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold">Rent Your Dream Car Today</h1>
                <p class="lead">Fast, Easy, and Affordable Car Rentals</p>
                <a href="#cars" class="btn btn-primary btn-lg mt-3">View Cars</a>
            </div>
                <button class="hero-btn hero-prev"><i class="fas fa-chevron-left"></i></button>
                <button class="hero-btn hero-next"><i class="fas fa-chevron-right"></i></button>
        </section>

        <div class="container my-4">
            <form method="get" class="d-flex justify-content-center">
                <select name="category_id" class="form-select me-2">
                    <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if(isset($_GET['category_id']) && $_GET['category_id']==$cat['id']) echo 'selected'; ?>><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <section id="cars" class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Our Cars</h2>
                    <div class="row g-4">
                        <?php foreach($cars as $car): ?>
                            <div class="col-md-4">
                                <div class="card shadow-sm">
                                    <img src="admin/uploads/<?php echo $car['photo']; ?>" class="card-img-top" alt="<?php echo $car['car_name']; ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $car['car_name']; ?></h5>
                                            <p class="card-text"><?php echo $car['car_description']; ?></p>
                                            <p class="fw-bold">$<?php echo $car['price_per_day']; ?>/day</p>
                                            <p class="small">KM Limit per Day: <?php echo $car['km_limit_per_day'] ?? 'Unlimited'; ?></p>
                                            <p class="small">Contact: <?php echo $car['contact_phone']; ?></p>
                                            <a href="booknow.php?id=<?php echo $car['id']; ?>" class="btn btn-primary w-100">Book Now</a>
                                        </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <nav>
                        <ul class="pagination">
                            <?php for ($i=1; $i<=$totalPages; $i++): ?>
                                <li class="page-item <?php if($i==$page) echo 'active'; ?>">
                                    <a class="page-link" href="?<?php 
                                        $query = $_GET;
                                        $query['page'] = $i;
                                        echo http_build_query($query);
                                        ?>"><?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>

        <section id="features" class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-4">Why Choose Us</h2>
                    <div class="row text-center g-4">
                        <div class="col-md-4">
                            <i class="fas fa-car-side feature-icon mb-3"></i>
                            <h5>Wide Range of Cars</h5>
                            <p>Choose from a variety of vehicles to match your style and budget.</p>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-shield-alt feature-icon mb-3"></i>
                            <h5>Safe & Insured</h5>
                            <p>All our cars are fully insured and maintained to the highest standards.</p>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-clock feature-icon mb-3"></i>
                            <h5>24/7 Support</h5>
                            <p>Our team is always available to assist you, anytime and anywhere.</p>
                        </div>
                    </div>
            </div>
        </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
        <p>2025 -  D - Rent a Car. All rights reserved.</p>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Slider JS
    let slides = document.querySelectorAll('.hero-slide');
    let current = 0;
    let autoSlide = setInterval(nextSlide, 4000);
    function nextSlide() {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
    }
    function prevSlide() {
    slides[current].classList.remove('active');
    current = (current - 1 + slides.length) % slides.length;
    slides[current].classList.add('active');
    }
    document.querySelector('.hero-next').addEventListener('click', () => { clearInterval(autoSlide); nextSlide(); });
    document.querySelector('.hero-prev').addEventListener('click', () => { clearInterval(autoSlide); prevSlide(); });
</script>

</body>
</html>
