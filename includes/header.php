<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : "RuralNet Installers | Professional Starlink Satellite Setup"; ?></title>
    <meta name="description" content="<?php echo isset($metaDescription) ? htmlspecialchars($metaDescription) : "Expert professional installation, custom roof/pole mounting, and network alignment for Starlink satellite internet in Hayward, California, and surrounding areas."; ?>">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/style.css">
    
    <!-- Feather Icons for modern vector icons -->
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>

    <!-- Header Navigation -->
    <header class="header">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <i data-feather="radio"></i>
                <span>RuralNet</span>Installers
            </a>
            
            <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation">
                <i data-feather="menu"></i>
            </button>
            
            <ul class="nav-menu" id="nav-menu">
                <li><a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="plans.php" class="nav-link <?php echo ($current_page == 'plans.php') ? 'active' : ''; ?>">Plans & Pricing</a></li>
                <li><a href="about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About & FAQ</a></li>
                <li><a href="contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                <li><a href="contact.php" class="nav-cta">Get Started</a></li>
            </ul>
        </div>
    </header>
