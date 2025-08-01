<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Burma Love</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rufina&display=swap" rel="stylesheet">

</head>

<body>

    <!-- Announcement Bar -->
    <div id="announcementBar" class="announcement-bar d-flex justify-content-between align-items-center px-4">
        <span class="mx-auto text-center">🎉 Win $500! Enter by writing a dish review to help others. Drawing 7/1.</span>
        <button class="close-btn" onclick="removeAnnouncementBar()">×</button>
    </div>

    <!-- Navbar -->
    <nav class="navbar sticky-top navbar-expand-lg">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <!-- Mobile: Logo Left -->
            <a class="navbar-brand d-lg-none order-0" href="/">
                <img src="https://popmenucloud.com/cdn-cgi/image/width=150,height=150,format=auto,fit=scale-down/acpnyldu/dce660f9-a12d-4683-8d68-c3ce7f7e02f5.png" alt="Logo">
            </a>

            <!-- Mobile: Icons Right -->
            <div class="d-flex d-lg-none order-1 ms-auto align-items-center">
                <i class="bi bi-person-circle fs-3 user-icon me-3"></i>
                <button class="navbar-toggler" type="button" onclick="openMenu()">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- Desktop: Full Navigation -->
            <div class="collapse navbar-collapse desktop-menu">
                <div class="desktop-wrapper">

                    <!-- Left Menu -->
                    <ul class="navbar-nav flex-row">
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="contact.php">Contact</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="contact.php">DOWNTOWN-CONTACT</a></li>
                                <li><a class="dropdown-item" href="contact.php">VALENCIA-CONTACT</a></li>
                                <li><a class="dropdown-item" href="contact.php">MENLO-PARK</a></li>

                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#">About Us</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="about.php">WHO WE ARE </a></li>
                                <li><a class="dropdown-item" href="our-foundation.php">OUR FOUNDATION</a></li>
                                <li><a class="dropdown-item" href="press.php">PRESS</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="locations.php">Locations</a></li>


                    </ul>

                    <!-- Center Logo -->
                    <a class="navbar-brand d-none d-lg-block" href="index.php">
                        <img src="https://popmenucloud.com/cdn-cgi/image/width=150,height=150,format=auto,fit=scale-down/acpnyldu/dce660f9-a12d-4683-8d68-c3ce7f7e02f5.png" alt="Logo">
                    </a>




                    <!-- Right Menu -->
                    <ul class="navbar-nav flex-row">
                        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#">Events & Catering</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="EventCatering.php">CATERING</a></li>
                                <li><a class="dropdown-item" href="private-events.php">Downtowon San Francisco</a></li>
                                <li><a class="dropdown-item" href="valenica-private-event.php"> VALENCIA ST - MISSION </a></li>


                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#">More</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="reservations.php">reservations</a></li>

                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Fullscreen Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <button class="close-btn" onclick="closeMenu()">×</button>
        <ul>
            <li><strong>Contact</strong>
                <ul>
                    <li><a class="dropdown-item" href="contact.php">DOWNTOWN-CONTACT</a></li>
                    <li><a class="dropdown-item" href="contact.php">VALENCIA-CONTACT</a></li>
                    <li><a class="dropdown-item" href="contact.php">MENLO-PARK</a></li>
                </ul>
            </li>
            <li><strong>About Us</strong>
                <ul>
                    <li><a class="dropdown-item" href="about.php">WHO WE ARE </a></li>
                    <li><a class="dropdown-item" href="our-foundation.php">OUR FOUNDATION</a></li>
                    <li><a class="dropdown-item" href="press.php">PRESS</a></li>
                </ul>
            </li>
            <li><strong>LOCATION</strong></li>
            <li><strong>MENU</strong></li>
             <li><strong>EVENT $ CATERING</strong></li>
                <ul>
                    <li><a class="dropdown-item" href="EventCatering.php">CATERING</a></li>
                                <li><a class="dropdown-item" href="private-events.php">Downtowon San Francisco</a></li>
                                <li><a class="dropdown-item" href="valenica-private-event.php"> VALENCIA ST - MISSION </a></li>
                </ul>
                
         <li><strong>MORE</strong></li>
          <ul>
                     <li><a class="dropdown-item" href="reservations.php">reservations</a></li>
                                
                </ul>
        </ul>
    </div>


    <!-- header end -->