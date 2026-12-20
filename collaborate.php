<?php $pageTitle = "Collaborate"; require_once "includes/header.php"; ?>
<main class="page-main section-wrap">
  <div class="page-intro"><p class="eyebrow">LET'S CREATE SOMETHING</p><h1>Work with <em>me.</em></h1><p>Have a project, collaboration idea or question? Tell me a little about it. I'd love to hear from you.</p></div>
  <div class="contact-layout">
    <aside class="contact-aside"><p class="eyebrow">SAY HELLO</p><h2>Good things<br>start with a<br><em>conversation.</em></h2><p>For collaborations, creative projects and general enquiries:</p><a class="email-link" href="mailto:rnehasree@gmail.com">rnehasree@gmail.com ↗</a></aside>
    <form id="contactForm" class="contact-form">
      <label>Your name<input type="text" name="name" required maxlength="100" placeholder="What should I call you?"></label>
      <label>Email address<input type="email" name="email" required maxlength="150" placeholder="you@example.com"></label>
      <label>What is this about?
        <select name="purpose" required><option value="">Choose an enquiry type</option><option>Art collaboration</option><option>Custom artwork idea</option><option>Creative project</option><option>General question</option></select>
      </label>
      <label>Tell me more<textarea name="message" rows="5" required maxlength="2000" placeholder="Share your idea or message..."></textarea></label>
      <button class="button button-dark" type="submit" id="sendButton">Send message <span>↗</span></button>
      <div id="formMessage" class="form-message" role="status"></div>
    </form>
  </div>
</main>
<?php require_once "includes/footer.php"; ?>