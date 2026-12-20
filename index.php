<?php $pageTitle = "Home"; require_once "includes/header.php"; ?>
<main>
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow">A LITTLE WORLD OF ART & IDEAS</p>
      <h1>Art that feels<br><em>like you.</em></h1>
      <p class="hero-text">A little collection of handmade thread bangles, where colour, thread and tiny details come together.</p>
      <div class="hero-actions">
        <a class="button button-dark" href="gallery.php">Explore my work</a>
        <a class="text-link" href="collaborate.php">Let's collaborate <span>↗</span></a>
      </div>
    </div>
    <div class="hero-art hero-photo-wrap"><img class="hero-photo" src="images/pastel-floral.webp" alt="Handmade pastel thread bangles with floral details"></div>
    <span class="hero-index">01 — 04</span>
  </section>

  <section class="intro section-wrap">
    <p class="eyebrow">HELLO, I'M NEHA</p>
    <div class="intro-grid">
      <h2>Creating things<br>with <em>meaning.</em></h2>
      <div><p class="body-large">Welcome to my creative corner. I make handmade thread bangles, exploring colours, patterns and embellishments one design at a time.</p><a class="text-link" href="about.php">A little about me <span>↗</span></a></div>
    </div>
  </section>

  <section class="featured section-wrap">
    <div class="section-heading"><div><p class="eyebrow">A FEW FAVOURITES</p><h2>Selected <em>work</em></h2></div><a class="text-link" href="gallery.php">View the gallery <span>↗</span></a></div>
    <div class="work-grid">
      <a class="work-card work-a" href="gallery.php"><img class="work-photo" src="images/thread-gold-brown.webp" alt="Brown and gold handmade thread bangles" loading="lazy"><div class="work-caption"><h3>Thread & antique gold</h3><p>Handmade thread bangles</p></div></a>
      <a class="work-card work-b" href="gallery.php"><img class="work-photo" src="images/floral-multicolour.webp" alt="Colourful floral embroidered bangles" loading="lazy"><div class="work-caption"><h3>Floral threadwork</h3><p>Handmade thread bangles</p></div></a>
      <a class="work-card work-c" href="gallery.php"><img class="work-photo" src="images/rainbow-thread.webp" alt="Bright rainbow-coloured thread bangles" loading="lazy"><div class="work-caption"><h3>A spectrum of colour</h3><p>Handmade thread bangles</p></div></a>
    </div>
  </section>

  <section class="collab-band">
    <div><p class="eyebrow">HAVE AN IDEA IN MIND?</p><h2>Let's make<br><em>something together.</em></h2></div>
    <a class="button button-light" href="collaborate.php">Start a conversation <span>↗</span></a>
  </section>
</main>
<?php require_once "includes/footer.php"; ?>