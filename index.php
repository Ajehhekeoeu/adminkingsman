<?php
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kingsman Hotel</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Loading Bar -->
    <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
    <link rel="stylesheet" href="./css/flash.css">
    <link rel="stylesheet" href="./css/login.css">
    
    <style>
        .form-container {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
        }
        .carousel {
            height: 100vh;
        }
        .carousel-inner {
            height: 100%;
        }
        .carousel-item {
            height: 100%;
        }
        .carousel-image {
            height: 100%;
            object-fit: cover;
            width: 100%;
        }
        .form-floating {
            margin-bottom: 1em;
        }
        .nav-tabs .nav-link {
            cursor: pointer;
            color: #333;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
        }
        .auth-section {
            padding: 40px 20px;
        }
        .bluebirdlogo {
            width: 80px;
            border-radius: 50%;
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .form-control {
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            padding: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<!-- Carousel Section -->
<section class="carousel slide" id="carouselExampleControls" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="./image/k.jpg" class="d-block w-100 carousel-image" alt="Hotel Image 1">
        </div>
        <div class="carousel-item">
            <img src="./image/hotel.jpg" class="d-block w-100 carousel-image" alt="Hotel Image 2">
        </div>
    </div>
</section>

<!-- Authentication Section -->
<section class="auth-section">
    <div class="text-center">
        <h2>Kingsman Hotel</h2>
    </div>

    <div class="form-container">
        <!-- Tabs for Login and Sign Up -->
        <ul class="nav nav-tabs mb-4 justify-content-center" id="authTabs">
            <li class="nav-item">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button">Login</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" type="button">Sign Up</button>
            </li>
        </ul>

        <div class="tab-content" id="authTabsContent">
            <!-- Login Form -->
            <div class="tab-pane fade show active" id="login">
                <form class="p-4" action="php/login.php" method="post">
                    <h4 class="text-center mb-4">Welcome Back</h4>
                    <?php if(isset($_GET['error'])){ ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $_GET['error']; ?>
                        </div>
                    <?php } ?>

                    <div class="mb-3">
                        <label class="form-label">Username or Email</label>
                        <input type="text" 
                               class="form-control"
                               name="uname"
                               required
                               value="<?php echo (isset($_GET['uname']))?$_GET['uname']:"" ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" 
                               class="form-control"
                               name="pass"
                               required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>

            <!-- Signup Form -->
            <div class="tab-pane fade" id="signup">
                <form class="p-4" 
                      action="php/signup.php" 
                      method="post"
                      enctype="multipart/form-data">

                    <h4 class="text-center mb-4">Create Account</h4>
                    <?php if(isset($_GET['error'])){ ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $_GET['error']; ?>
                        </div>
                    <?php } ?>

                    <?php if(isset($_GET['success'])){ ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $_GET['success']; ?>
                        </div>
                    <?php } ?>

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" 
                               class="form-control"
                               name="fname"
                               required
                               value="<?php echo (isset($_GET['fname']))?$_GET['fname']:"" ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" 
                               class="form-control"
                               name="email"
                               required
                               value="<?php echo (isset($_GET['email']))?$_GET['email']:"" ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" 
                               class="form-control"
                               name="uname"
                               required
                               value="<?php echo (isset($_GET['uname']))?$_GET['uname']:"" ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" 
                               class="form-control"
                               name="pass"
                               required
                               minlength="6">
                        <div class="form-text">Password must be at least 6 characters long</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" 
                               class="form-control"
                               name="confirm_pass"
                               required
                               minlength="6">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Create Account</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>
