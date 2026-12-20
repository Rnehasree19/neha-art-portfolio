```php
<?php
$pageTitle = "Artist Profile";
require_once "includes/header.php";
?>

<main class="page-main section-wrap">

    <div class="page-intro">
        <p class="eyebrow">THE ARTIST BEHIND THE CREATIONS</p>
        <h1>Meet <em>Neha.</em></h1>
        <p>A little introduction to the person behind neha.ART & Creative Work.</p>
    </div>

    <section class="profile-layout">

        <!-- Artist Photograph -->
        <div class="profile-photo-frame">

            <?php if (file_exists(__DIR__ . '/images/neha-profile.jpeg')): ?>

                <img
                    src="images/neha-profile.jpeg"
                    alt="Portrait of Neha"
                    class="profile-photo"
                >

            <?php else: ?>

                <div class="profile-photo-placeholder">
                    <span>YOUR PHOTO</span>
                    <strong>N</strong>
                    <small>
                        Add your picture as
                        <code>neha-profile.jpeg</code>
                        inside the images folder.
                    </small>
                </div>

            <?php endif; ?>

        </div>

        <!-- Artist Information -->
        <div class="profile-details">

            <p class="eyebrow">HELLO, I'M</p>

            <h2>Neha <em>Sree.</em></h2>

            <p class="body-large">
                An art enthusiast and the creator behind this collection
                of handmade thread bangles.
            </p>

            <p>
                This portfolio brings together my creations and gives
                people a simple way to connect with me about creative
                ideas and collaborations.
            </p>

            <div class="profile-contact">
                <span>EMAIL</span>
                <a href="mailto:rnehasree@gmail.com">
                    rnehasree@gmail.com ↗
                </a>
            </div>

            <a class="button button-dark" href="collaborate.php">
                Get in touch <span>↗</span>
            </a>

        </div>

    </section>

</main>

<?php require_once "includes/footer.php"; ?>
```