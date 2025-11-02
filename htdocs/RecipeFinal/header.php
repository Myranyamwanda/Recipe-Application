<?php
session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION['username']);

// Check if user is an administrator
$is_admin = $is_logged_in && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Administrator';

// Check if user is a recipe owner
$is_recipe_owner = $is_logged_in && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Recipe Owner';
?>

<header>
    <div class="header-container">
        <img id="image" src="Pictures/cookinghub logo.png" alt="Logo" class="logo">
        <nav class="navbar">
            <ul>
                <li><a href="allrecipes.php" class="button">All Recipes</a></li>
                <li><a href="recipee.php#Search" class="button">Search</a></li>
                <?php if ($is_recipe_owner): ?>
                    <li><a href="recipee.php" class="button">Upload Recipe</a></li> <!-- Display upload link for recipe owners -->
                <?php endif; ?>
                <?php if ($is_admin): ?>
                    <li><a href="displayusers.php" class="button">View Users</a></li> <!-- Display users link for admin -->
                <?php endif; ?>
                <?php if ($is_logged_in): ?>
                    <li><a href="logout.php" class="button">Logout</a></li>
                    <li><a href="#" class="button">Welcome, <?php echo $_SESSION['username']; ?></a></li>
                <?php else: ?>
                    <li><a href="login.html" class="button">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
