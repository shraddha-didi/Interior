<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the AnShra</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
	<header class="header">
        	<div class="logo-container">
        	<img src="logo.png" alt="AnShraLogo" class="logo">
            	<h1 class="site-title">AnShra</h1>
        	</div>

        	<div class="search-container">
      		<input type="text" id="searchInput" placeholder="Search for products...">
            	<button class="search-btn"><i class="fas fa-search"></i></button>
            	<ul class="search-results" id="searchResults"></ul>
        	</div>

        	<div class="header-icons">
            		<div class="categories-dropdown">
                	<button class="dropbtn"><i class="fas fa-th-large"></i> Categories ▼</button>

                		<div class="dropdown-content">
                   		<a href="#">Bedroom</a>
                    		<a href="#">Garden</a>
                    		<a href="#">Hall</a>
                   		<a href="#">Kitchen</a>
                   		<a href="#">Livingroom</a>
                    		<a href="#">Wardrobe</a>
                    		<a href="#">Kids Room</a>
                    		<a href="#">Guest Room</a>
                		</div>
           		</div>
			<span><a href="index.php">Home</a></span>
            		<i class="fas fa-info-circle"></i><span><a href="about.php">About Us</a></span>
           		<i class="fas fa-tags"></i><span><a href="portfolio.php">Portfolio</a></span>
            		<i class="fas fa-user"></i><span><a href="login.html">Login</a></span>
                    <i class="fas fa-user"></i><span><a href="register.html">register</a></span>

            		<!-- Cart with Badge -->
            		<div class="cart-container">
                	<a href="cart.html">
                	<i class="fas fa-shopping-cart cart-icon"></i>
                	<span class="cart-badge" id="cartCount">0</span>
                	</a>
            		</div>
        	</div>
    	</header>

    	<!-- Navbar Section -->
    	<nav class="navbar">
        <ul class="nav-links">
            <li class="nav-item">
                <span>Interiors</span>
            </li>
            <li class="nav-item">
                <span>Design Ideas</span>
            </li>
            <li class="nav-item">
                <span>Home Decore</span>
            </li>
            <li class="nav-item">
                <span>Lightning Ideas</span>
            </li>
            <li class="nav-item">
                <span>Furniture Ideas</span>
            </li>
            <li class="nav-item">
                <span>Wall Design Ideas </span>
            </li>
            <li class="nav-item">
                <span>Celing Ideas </span>
            </li>
            <li class="nav-item">
                <span>Material Guides</span>
            </li>
        </ul>
   	</nav>
    	</header>
