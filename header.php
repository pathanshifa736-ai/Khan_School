<?php
// Current page detection
$current = basename($_SERVER['PHP_SELF']);

// Default Values
$pageTitle = isset($pageTitle) ? $pageTitle : "Khan School";
$pageDescription = isset($pageDescription)
    ? $pageDescription
    : "Khan School is one of the best schools in Surat offering Nursery to Class 12 education with experienced teachers, modern classrooms, sports facilities, and quality learning.";

$pageKeywords = isset($pageKeywords)
    ? $pageKeywords
    : "best school in Surat, CBSE school, GSEB school, English medium school, Khan School";
    //breadcrumb schema
    if (isset($breadcrumbSchema)) {
    echo $breadcrumbSchema;
}
if (isset($faqSchema)) {
    echo $faqSchema;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- for the google search console to verified ownership -->
         <meta name="google-site-verification" content="nKjTPDysSHxm8gLcMPh9FnNcpfM0Z9fJA9x_A6ZNJdg" />
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <meta name="description" content="<?php echo $pageDescription; ?>">
 
    <meta name="author" content="Khan School">
    <link rel="icon" type="image/png" sizes="500x500" href="images/khan-school-logo.png">
    <link rel="stylesheet" href="css/style.css">
        <!-- breadcrmub schema -->
         

</head>

<body>

    <!-- Top Information Bar -->
    <div class="top-bar">
        <div class="container">
            <div>📞 +91 98765 43210 &nbsp; | &nbsp; ✉️ info@khanschool.edu.in</div>
            <div>📍 Sunrise Road, Surat, Gujarat, India</div>
        </div>
    </div>

    <!-- Main Header / Navigation -->
 <!-- Main Header / Navigation -->
<header class="main-header">
    <div class="container navbar">
        <div class="logo">
            <img src="images/khan-school-logo.png" alt="Khan School Logo" class="logo-img">
        </div>
        <nav>
            <ul>
              <li>
    <a href="./" class="<?php echo ($current == 'index.php' || $current == '') ? 'active' : ''; ?>">
        Home
    </a>
</li>
                <li><a href="about-khan-school.php" class="<?php echo $current=='about-khan-school.php' ? 'active' : ''; ?>">About</a></li>
                <li><a href="school-academics-surat.php" class="<?php echo $current=='school-academics-surat.php' ? 'active' : ''; ?>">Academics</a></li>
                <li><a href="school-admission-surat.php" class="<?php echo $current=='school-admission-surat.php' ? 'active' : ''; ?>">Admissions</a></li>
                <li><a href="contact-khan-school-surat.php" class="<?php echo $current=='contact-khan-school-surat.php' ? 'active' : ''; ?>">Contact</a></li>
                <li><a href="khan-school-service.php" class="<?php echo $current=='khan-school-service.php' ? 'active' : ''; ?>">Services</a></li>
                <li><a href="khan-school-reviews.php" class="<?php echo $current=='khan-school-reviews.php' ? 'active' : ''; ?>">Reviews</a></li>
                <li><a href="khan-school-faqs.php" class="<?php echo $current=='khan-school-faqs.php' ? 'active' : ''; ?>">FAQ</a></li>
            </ul>
        </nav>
    </div>
</header>
