<?php
include 'db.php';

$reviews = mysqli_query($conn, "SELECT * FROM reviews ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GreenCities - Promoting a sustainable future through eco-friendly initiatives.">
    <title>GreenCities | Sustainability for a Better Tomorrow</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="glass-header">
    <div class="header-container">

        <div class="logo-space">
            <img src="images/GreenCitiesLogo.png" alt="GreenCities Logo" class="logo">
            <span class="logo-text">GreenCities</span>
        </div>

        <nav>
            <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="features.html">Features</a></li>
                    <li><a href="contact.html" class="btn-primary">Join Us</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <section id="home" class="hero">
        <div class="hero-content">

            <div class="badge">Eco-Friendly Future</div>

            <h1>
                Building Sustainable
                <span class="highlight">Communities</span>
            </h1>

            <p>
                Join the movement towards a greener, cleaner,
                and more sustainable future.
            </p>

            <div class="hero-actions">
                <a href="#reviews" class="btn-primary">Read Reviews</a>
                <a href="#submit-review" class="btn-secondary">Share Story</a>
            </div>
        </div>
    </section>


    <section id="initiatives" class="initiative-section">

        <div class="initiative-container">

            <div class="section-header">
                <h2>What is this initiative about?</h2>

                <p>
                    This initiative emphasizes the vital role
                    of nature and greenery in urban spaces.
                </p>
            </div>

        </div>

        <div class="initiative-image-wrapper">
            <img src="images/initiative.jpg" alt="Community tree planting initiative">
        </div>

        <div class="hero-actions initiative-actions">
            <a href="about.html" class="btn-primary">Learn More</a>
        </div>

    </section>

    <section id="submit-review" class="review-form-section">

        <div class="form-container">

            <h2>Share Your Success Story</h2>
            <p>Tell us about your eco-friendly achievements, sustainable 
                actions, and positive impact on the environment.</p>

            <?php if(isset($_GET['success'])): ?>
                <div class="success-message">
                    Review submitted successfully!
                </div>
            <?php endif; ?>

            <form action="submit_review.php" method="POST" enctype="multipart/form-data">

                <input type="text" name="name" placeholder="Your Name" required>

                <input type="text" name="location" placeholder="Your Location (e.g. Manila, Philippines)">

                <textarea
                    name="review"
                    placeholder="Share your environmental success story..."
                    required>
                </textarea>

                <input type="file" name="image" accept="image/*">

                <button type="submit" class="btn-primary">
                    Submit Review
                </button>
            </form>
        </div>
    </section>

    <section id="reviews" class="reviews-section">
        <div class="section-header">
            <h2>Community Reviews & Success Stories</h2>
            <p>See what people are saying about GreenCities.</p>
        </div>

        <div class="user-story-grid">
            <?php while ($row = mysqli_fetch_assoc($reviews)): ?>
                <article class="user-story-card">

                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                            alt="<?php echo htmlspecialchars($row['name']); ?> story image">
                    <?php endif; ?>

                    <div class="user-story-content">
                        
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                        <!-- ✅ LOCATION ADDED HERE -->
                        <?php if (!empty($row['location'])): ?>
                            <div style="color:#2ECC71; font-weight:600; margin-bottom:8px;">
                                📍 <?php echo htmlspecialchars($row['location']); ?>
                            </div>
                        <?php endif; ?>

                        <p><?php echo nl2br(htmlspecialchars($row['review'])); ?></p>

                        <div class="user-story-date">
                            Posted on <?php echo date('F d, Y', strtotime($row['created_at'])); ?>
                        </div>

                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </section>

</main>


    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <div class="logo-space footer-logo">
                    <img src="images/GreenCitiesLogo.png" alt="GreenCities Logo" class="logo">
                    <span class="logo-text">GreenCities</span>
                </div>
                <p>Promoting a sustainable and eco-friendly future, one city at a time.</p>
            </div>
            <div class="footer-links">
                <div class="link-group">
                    <h4>Company</h4>
                    <a href="about.html">About Us</a>
                    <a href="features.html">Features</a>
                    <a href="contact.html">Contact</a>
                </div>

            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 GreenCities. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>