<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_host = '74.208.74.11';
$db_name = 'db_a7c3bd_bizwov4';
$db_user = 'moodleguy';
$db_pass = 'T9WFrElkyc';

// Initialize variables
$message = '';
$messageType = '';
$isValid = false;
$documentType = '';
$dateIssued = '';
$studentName = '';
$program = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_code'])) {
    $code = trim($_POST['code']);

    if (empty($code)) {
        $message = 'Verification code is required.';
        $messageType = 'error';
    } elseif (strlen($code) < 3) {
        $message = 'Code must be at least 3 characters';
        $messageType = 'error';
    } else {
        try {
            // Create database connection
            $conn = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepare and execute query
            $stmt = $conn->prepare("SELECT hashcode, document, studentid, firstname, middlename, lastname, DateCreated, Program FROM vcode WHERE hashcode = :code");
            $stmt->bindParam(':code', $code);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $isValid = true;
                $message = 'The document you have is valid';
                $messageType = 'success';
                $documentType = $result['document'];
                $dateIssued = $result['DateCreated'];

                // Build full name
                $nameParts = array_filter([
                    $result['firstname'],
                    $result['middlename'],
                    $result['lastname']
                ]);
                $studentName = implode(' ', $nameParts);
                $program = $result['Program'];
            } else {
                $isValid = false;
                $message = 'The document does not exist in our system.';
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Verification Service has failed. Please contact support.';
            $messageType = 'error';
            

        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification - Richmindale College</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <?php
    // Services Page
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Services - Richmindale College</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Poppins', 'PT Sans', 'Lato', sans-serif;
                font-size: 0.9rem;
                background-color: #f9f9f9;
                overflow-x: hidden;
            }

            a {
                text-decoration: none;
                color: #de5757;
            }

            a:hover {
                color: #ff7d01;
            }

            /* Header Styles */
            .header-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                background-color: #37373d;
                padding: 16px 0 9px 0;
                z-index: 100;
            }

            .page-container {
                width: 80%;
                margin: 0 auto;
            }

            .main-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }

            .org {
                display: flex;
                align-items: center;
            }

            .logo-container {
                width: 60px;
            }

            .logo {
                width: 50px;
            }

            .org-name {
                color: #f6c802;
                font-size: 1.3rem;
                margin: 0;
                padding-bottom: 7px;
                letter-spacing: 1px;
            }

            input[type=text],
            input[type=password],
            input[type=email],
            input[type=number],
            input[type=date],
            input[type=file],
            input[type=search],
            textarea,
            select {
                border-radius: 5px !important;
                border: 1px solid #aeafb0 !important;
                font-family: "Noto Sans Light", "Twemoji", "Poppins", "PT Sans", "Lato", "Crimson";
                font-size: 1rem !important;
                cursor: pointer !important;
                transition: all 0.5s ease-in-out;
            }

            .top-nav {
                display: flex;
                column-gap: 24px;
                align-items: center;
                padding-bottom: 4px;
            }

            .top-nav a {
                display: grid;
                grid-template-columns: auto auto;
                column-gap: 8px;
                color: #e0e0e0;
                white-space: nowrap;
                font-size: 1rem;
            }

            .top-nav a:hover {
                color: #f6c802;
            }

            /* Navigation Bar */
            .nav-container {
                position: fixed;
                top: 84px;
                width: 100%;
                padding: 4px 0 3px 0;
                background: linear-gradient(90deg, #f6c802, #ff7d01);
                border-bottom: 4px solid #02050a;
                z-index: 98;
            }

            .nav {
                display: flex;
                justify-content: space-between;
                width: 100%;
                padding: 0;
                margin: 0;
                list-style: none;
            }

            .nav li {
                padding: 2px;
                display: list-item;
                border-bottom: 2px solid transparent;
            }

            .nav li a {
                color: #4f0802;
                font-size: 1rem;
                font-weight: bold;
                white-space: nowrap;
            }

            .nav li:hover {
                border-bottom: 2px solid #4f0802;
            }

            /* Services Wrapper */
            .services-wrapper {
                position: relative;
                width: 100vw;
                min-height: 100vh;
                padding-top: 120px;
                margin: 0;
                background-color: #f9f9f9;
                display: flex;
                flex-direction: column;
            }

            /* Page Banners */
            .page-banners {
                position: relative;
                padding-top: 60px;
                width: 100%;
                height: 200px;
                background-image: url("faq-bg-cover.jpg");
                background-position: right;
                background-color: #07070a;
                background-repeat: no-repeat;
                display: flex;
                justify-items: center;
            }


            .page-title-container {
                position: absolute;
                top: 65%;
                left: 10%;
                width: 90%;
            }

            .page-title {
                font-family: 'Barlow Condensed', sans-serif;
                font-size: 2rem;
                /* font-weight: bold; */
                color: #ffffff;
                text-shadow: 1px 1px 10px #37373d, 1px 1px 10px #37373d;
            }

            /* Sitemap Placeholder - Below Nav */
            .sitemap-placeholder {
                position: relative;
                width: 100%;
                background-color: #e0e0e0;
                padding: 10px 10%;
                color: #333;
                font-size: 14px;
                z-index: 97;
            }

            .sub-menu-container {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                gap: 20px;
            }

            .lspacer-6 {
                white-space: nowrap;
            }

            .lspacer-6 a {
                text-decoration: none;
                color: #333;
            }

            .lspacer-6 a:hover {
                text-decoration: underline;
            }

            .sub-menu {
                display: flex;
                align-items: center;
                gap: 15px;
                flex: 1;
                justify-content: flex-end;
            }

            .sub-menu-item {
                padding-right: 10px;
                border-right: 2px solid #9e9e9e;
            }

            .sub-menu-item.no-border {
                border-right: none;
            }

            .sub-menu-item.hidden-menu {
                display: none;
            }

            .sub-menu-item a {
                text-decoration: none;
                color: #333;
                white-space: nowrap;
                font-size: 14px;
            }

            .sub-menu-item a:hover {
                text-decoration: underline;
            }

            .dots-toggle {
                cursor: pointer;
                padding: 0 5px;
                border-right: none;
            }

            .dots-toggle i {
                font-size: 16px;
                color: #333;
            }

            /* Page Content */
            .page-content-container {
                width: 100%;
                padding: 30px 10% 50px;
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .card-3x {
                width: 30%;
                background-color: #ffffff;
                padding: 20px;
                display: flex;
                flex-direction: column;
                margin-bottom: 30px;
                border-radius: 0;
                border: 0;
                cursor: pointer;
                box-shadow: -2px 10px 41px 0px rgba(210, 210, 210, 0.4);
                transition: all 0.3s ease-in-out;
            }

            .card-3x:hover {
                box-shadow: -2px 10px 41px 0px rgba(138, 140, 146, 0.5);
            }

            .card-3x i {
                text-align: center;
                color: #ff7d01;
                font-size: 2rem;
                margin-bottom: 15px;
            }

            .form-title {
                color: #37373d;
                font-size: 1.2rem;
                font-weight: 600;
                letter-spacing: 1px;
                text-align: center;
                margin-bottom: 15px;
            }

            .form-label {
                display: block;
                font-family: "Noto Sans Light", "Twemoji", "Poppins", "PT Sans", "Lato", "Crimson";
                font-size: 0.9rem;
                color: #aeafb0;
                margin-bottom: 10px !important;
            }

            .card-3x p {
                font-size: 16px;
                text-align: center;
            }

            .card-3x a {
                text-align: center;
                text-decoration: none;
                color: #6f5efe;
            }

            .card-3x a:hover {
                color: #ff7d01;
            }

            /* Footer Styles */
            .footer {
                font-size: 0.75rem;
                color: #e0e0e0;
                background-color: #37373d;
                margin-top: 50px;
            }

            .footer-container {
                display: flex;
                flex-wrap: wrap;
                gap: 30px 50px;
                justify-content: center;
                padding: 30px 0 100px 0;
            }

            .footer-section {
                white-space: nowrap;
            }

            .footer-title {
                font-size: 0.75rem;
                color: #f2b007;
                margin: 7px 0;
            }

            .footer-title a {
                color: #f2b007;
            }

            .footer-title a:hover {
                color: #ff7d01;
            }

            .footer-line {
                margin: 5px 0;
            }

            .footer-line a {
                font-size: 0.75rem;
                color: #d8d8d8;
            }

            .footer-line a:hover {
                color: #f2b007;
            }

            .footer-container-fixed {
                position: fixed;
                bottom: 0;
                width: 100%;
                padding: 8px 0;
                background-color: #02050a;
                font-size: small;
                color: #e0e0e0;
            }

            .footer-wrapper {
                display: flex;
                justify-content: space-between;
                column-gap: 30px;
                flex-wrap: wrap;
            }

            .footer-nav a {
                font-size: small;
                color: #e0e0e0;
            }

            .footer-nav a:hover {
                color: #f2b007;
            }

            .footer-copyright {
                font-size: small;
                margin: 0 30px;
            }

            .nowrap {
                white-space: nowrap;
            }

            .sep {
                color: #808080;
                margin: 0 10px 0 8px;
            }

            .grid-bullet-2 {
                display: grid;
                grid-template-columns: fit-content(64px) auto;
                column-gap: 0;
            }

            .soc-med {
                display: flex;
                flex-direction: column;
                row-gap: 4px;
                font-size: 1.5rem;
                margin: 30px 2px 0 0;
            }

            .soc-med a {
                color: #cfcfcf;
            }

            .btn-primary {
                background-color: #37373d !important;
                color: #ff7101 !important;
            }

            .btn {
                padding: 10px 40px;
                font-family: "Noto Sans Light", "Twemoji", "Poppins", "PT Sans", "Lato", "Crimson";
                font-weight: 300;
                letter-spacing: 1px;
                transition: all 1s ease-in-out;
                border-radius: 0px;
                border: 0;
                font-size: 0.8rem;
            }

            h3 {
                margin-top: 0;
                margin-bottom: .5rem;
                font-weight: 500;
                line-height: 1.2;
            }

            /* Mobile Responsive */
            @media (max-width: 800px) {
                .page-container {
                    width: 90%;
                }

                .top-nav {
                    display: none;
                }

                .sub-menu-container {
                    align-items: flex-start;
                    gap: 10px;
                }

                .lspacer-6 {
                    width: 100%;
                }

                .sub-menu {
                    width: 100%;
                    flex-direction: column;
                    align-items: flex-end;
                    gap: 8px;
                }

                .sub-menu-item:not(.dots-toggle) {
                    width: auto;
                    padding-right: 0;
                    border-right: none;
                    border-bottom: 1px solid #9e9e9e;
                    padding-bottom: 8px;
                    text-align: right;
                }

                .sub-menu-item.no-border {
                    border-bottom: none;
                }

                .dots-toggle {
                    display: inline-block;
                }

                .card-3x {
                    width: 100%;
                }
            }

            @media (min-width: 801px) {
                .sub-menu-item:not(.dots-toggle) {
                    display: inline-block !important;
                }

                .dots-toggle {
                    display: none !important;
                }
            }
        </style>

    </head>

<body>

    <div class="header-wrapper">
        <div class="header-container">
            <div class="page-container">
                <div class="main-header">
                    <div class="org">
                        <div class="logo-container">
                            <a href="/"><img src="img/richmindale100px.webp" alt="richmindale logo" class="logo"></a>
                        </div>
                        <div class="org-name">Richmindale College</div>
                    </div>

                    <div class="top-nav">
                        <a href="https://richmindale.com/rims/login">
                            <div><i class="fa fa-user"></i></div>
                            <div>Student Login</div>
                        </a>
                        <a href="https://richmindale.com/announcement.htm">
                            <div><i class="fa fa-bullhorn"></i></div>
                            <div>Announcements</div>
                        </a>
                        <a href="https://richmindale.com/payment">
                            <div><i class="fa fa-credit-card"></i></div>
                            <div>Payments</div>
                        </a>
                        <a href="https://richmindale.com/verify.php">
                            <div><i class="fa fa-check-square"></i></div>
                            <div>Verify</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Bar -->
        <div class="nav-container">
            <div class="page-container">
                <ul class="nav">
                    <li><a href="/">Home</a></li>
                    <li><a href="https://richmindale.com/admissions/index.htm">Admissions</a></li>
                    <li><a href="https://richmindale.com/academics/index.htm">Academics</a></li>
                    <li><a href="https://richmindale.com/admissions/catalog.htm">Catalog</a></li>
                    <li><a href="https://richmindale.com/policies/index.htm">Policies</a></li>
                    <li><a href="https://richmindale.com/services/index.htm">Services</a></li>
                    <li><a href="https://richmindale.com/media/index.htm">Media &amp; Events</a></li>
                    <li><a href="https://richmindale.com/contact">Contact Us</a></li>
                    <li><a href="https://richmindale.com/alumni/">Alumni</a></li>
                    <li><a href="https://richmindale.com/jobsearch.htm">Job Search</a></li>
                    <li><a href="https://richmindale.com/faq.htm">FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Services Content -->
    <div class="services-wrapper">
        <div class="page-banners">
            <div class="page-title-container">
                <h1 class="page-title">Verify</h1>
            </div>
        </div>

        <!-- Sitemap/Breadcrumb with Submenu -->
        <div class="sitemap-placeholder">
            <div class="sub-menu-container">
                <div class="lspacer-6">
                    <a href="/">Home</a>
                    &raquo;
                    <a href="services">Verify</a>
                </div>
                <div class="sub-menu">
                    <!-- All menu items -->
                    <div class="sub-menu-item hidden-menu" id="menuItem1">
                        <a href="https://richmindale.com/admissions/catalog.htm">Catalog</a>
                    </div>
                    <div class="sub-menu-item hidden-menu" id="menuItem2">
                        <a href="https://richmindale.com/nauLibrary.htm">Library</a>
                    </div>
                    <div class="sub-menu-item hidden-menu" id="menuItem3">
                        <a href="https://richmindale.com/rims/login">Request of Transcripts</a>
                    </div>
                    <div class="sub-menu-item hidden-menu" id="menuItem4">
                        <a href="/rims/academics/programs">Degree Program</a>
                    </div>
                    <div class="sub-menu-item hidden-menu" id="menuItem5">
                        <a href="https://richmindale.com/rims/admissions">Apply for Admission</a>
                    </div>
                    <div class="sub-menu-item no-border hidden-menu" id="menuItem6">
                        <a href="rims/grievance">Raise Complaints/Grievance</a>
                    </div>
                    <!-- 3-dot or close icon -->
                    <div class="sub-menu-item no-border dots-toggle" id="toggleButton">
                        <i id="toggleIcon" class="fa fa-ellipsis-v"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container-fluid verification-container content-wrapper">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-5">
                            <h3 class="card-title text-center mb-5">Document Verification</h3>

                            <form method="POST" action="">
                                <div class="mb-4">
                                    <label for="code" class="form-label">Verification Code</label>
                                    <input
                                        type="text"
                                        id="code"
                                        name="code"
                                        class="form-control form-control-lg"
                                        placeholder="Enter your verification code"
                                        value="<?php echo isset($_POST['code']) ? htmlspecialchars($_POST['code']) : ''; ?>"
                                        required
                                        minlength="3" />
                                </div>

                                <!-- Success Message -->
                                <?php if ($messageType === 'success'): ?>
                                    <div class="alert alert-success mb-4" role="alert">
                                        <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($message); ?>
                                    </div>

                                <?php endif; ?>

                                <!-- Error Message -->
                                <?php if ($messageType === 'error'): ?>
                                    <div class="alert alert-danger mb-4" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($message); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="d-grid mt-4">
                                    <button type="submit" name="verify_code" class="btn btn-primary btn-lg">
                                        Verify Document
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="page-container">
                <div class="footer-container">
                    <div class="footer-section">
                        <div class="footer-title">
                            <a href="/">RICHMINDALE COLLEGE LLC</a>
                        </div>
                        <div class="footer-line"><a href="contact">Contact Us</a></div>
                        <div class="footer-line">
                            <div class="grid-bullet-2">
                                <div style="margin-left: 2px;">
                                    <span class="fas fa-map-marker-alt"></span>
                                </div>
                                <div>
                                    &nbsp; 185 N. Apache Trail, Suite 1, Apache Junction<br>
                                    &nbsp; Arizona 85120, United States of America
                                </div>
                            </div>
                        </div>
                        <div class="footer-line">
                            <a href="mailto:info@richmindale.com">
                                <span class="grid-bullet-2">
                                    <div><span class="fa fa-envelope"></span></div>
                                    <div class="left">&nbsp; info&#64;richmindale.com</div>
                                </span>
                            </a>
                        </div>
                        <div class="footer-line">
                            <div class="grid-bullet-2">
                                <div><span class="fas fa-phone"></span></div>
                                <div>
                                    Phone:
                                    <a href="tel:+19284993936">+1 (928) 499-3936</a> /
                                    <a href="tel:+16028814176">+1 (602) 881-4176</a>
                                </div>
                            </div>
                        </div>
                        <div class="footer-line">&nbsp;</div>
                        <div class="footer-line">Richmindale&reg;</div>
                        <div class="footer-line">Home of the rich minds.</div>
                        <div class="footer-line">Richmindale College LLC. All rights reserved.</div>
                        <div class="soc-med">
                            <a href="https://www.facebook.com/richmindale.us" title="www.facebook.com/richmindale.us">
                                <span class="fab fa-facebook"></span>
                            </a>
                        </div>
                    </div>

                    <div class="footer-section">
                        <div class="footer-title">QUICK ACCESS LINKS</div>
                        <div class="footer-line"><a href="https://richmindale.com/academics/programs/index.htm">View Degree Programs</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/catalog/course-descriptions">View Courses</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/admissions/catalog.htm">View Catalog</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/rims/admissions">Apply for Admission</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/enrollment">Enroll in Courses</a></div>
                    </div>

                    <div class="footer-section">
                        <div class="footer-title">EXPLORE RICHMINDALE</div>
                        <div class="footer-line"><a href="https://richmindale.com/">Home</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/admissions/index.htm">Admissions</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/enrollment">Enrollment</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/rims/academics">Academics</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/admissions/catalog.htm">Catalog</a></div>
                        <div class="footer-line"><a href="https://richmindale.com/contact">Contact Us</a></div>
                    </div>
                </div>
            </div>

            <!-- Sub Footer -->
            <div class="footer-container-fixed">
                <div class="page-container">
                    <div class="footer-wrapper">
                        <div class="footer-nav nowrap">
                            <a href="https://richmindale.com/terms.htm" class="nowrap">Terms of Use</a>
                            <span class="sep">|</span>
                            <a href="https://richmindale.com/privacy.htm" class="nowrap">Privacy Policy</a>
                        </div>
                        <div class="footer-copyright">
                            Copyright 2025 Richmindale College LLC
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

<!-- Submenu Toggle Script -->
<script>
    let isSubmenuOpen = false;

    document.getElementById('toggleButton').addEventListener('click', function() {
        isSubmenuOpen = !isSubmenuOpen;

        const icon = document.getElementById('toggleIcon');
        const menuItems = [
            document.getElementById('menuItem1'),
            document.getElementById('menuItem2'),
            document.getElementById('menuItem3'),
            document.getElementById('menuItem4'),
            document.getElementById('menuItem5'),
            document.getElementById('menuItem6')
        ];

        if (isSubmenuOpen) {
            icon.className = 'fa fa-times';
            menuItems.forEach(item => {
                item.classList.remove('hidden-menu');
            });
        } else {
            icon.className = 'fa fa-ellipsis-v';
            menuItems.forEach(item => {
                item.classList.add('hidden-menu');
            });
        }
    });
</script>

</html>