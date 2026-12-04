<!DOCTYPE html> 
<html lang="en">
<?php include('includes/header.php'); ?>
<head>
  <meta charset="UTF-8">
  <title>Contact Us | SoulPeek</title>
  <link rel="stylesheet" href="css/style.css">
  <!-- Font Awesome (if not already in header.php) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<section class="contact-section">
  <div class="contact-container">
    <div class="contact-form-box">
      <h2>Contact Us</h2>
      <form action="send_contact.php" method="POST">
        <label for="name">👤 Your Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">📧 Your Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">💬 Message</label>
        <textarea id="message" name="message" required></textarea>

        <button type="submit">Send Message 🚀</button>
      </form>
    </div>
    <div class="contact-info-box">
      <img src="images/kid-wave.jpg" alt="Happy Kid" />
      <p class="message">We’d love to hear from you!</p>
    </div>
  </div>
</section>

<div style="position: fixed; top: 15px; right: 15px; z-index: 1000;">
    <a href="index.php" style="color: #000;" title="Back to Home">
      <i class="fa-solid fa-rotate-left fa-2x"></i>
    </a>
  </div>

<br><br>
<?php include('includes/footer.php'); ?>
</html>
