<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User SignUp | SoulPeek</title>
  <link rel="stylesheet" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet" />
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<!-- Back to Home Icon (Top Left) -->
<div style="position: absolute; top: 20px; left: 20px; z-index: 1000;">
  <a href="login.php" style="color: #000;" title="Back to Home">
    <i class="fa-solid fa-rotate-left fa-2x"></i>
  </a>
</div>

<div class="page-wrapper">
  <div class="registration-container">
    <div class="registration-form">
      <img src="images/main-kids.jpg" alt="Main Kids" class="main-image" />
      <form action="submit_registration.php" method="POST">
        <h2>Create Your Account</h2>

        <label for="user-id">User ID</label>
        <input type="text" id="user-id" name="user_id" />

        <label for="user-name">User Name</label>
        <input type="text" id="user-name" name="user_name" required />

        <label for="phone">Phone Number</label>
        <div class="phone-wrapper">
          <input type="tel" id="phone" name="phone" pattern="^(7|2|9)[0-9]{7}$" required placeholder="+968" />
        </div>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />
		
		<div class="form-checkbox">
          <input id="checkbox-terms_and_conditions" type="checkbox" name="terms_and_conditions">
          <label for="checkbox-terms_and_conditions">
            I agree to the 
            <a href="privacy-policy.php" target="_blank" class="color-lightgrey">Privacy Policy</a> and 
            <a href="TermsOfUse.php" target="_blank" class="color-lightgrey">Terms of Use</a>
          </label>
        </div>

        <button type="submit">Register</button>
      </form>
    </div>

    <!-- Info Section -->
    <div class="info-section">
      <img src="images/info-img.jpg" alt="Information" class="info-image" onclick="openInfoModal()" />
    </div>

    <!-- Modal for Info -->
    <div id="infoModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeInfoModal()">&times;</span>
        <h3>How to Register</h3>
        <p>
          <b>To create your account:</b>
          <ul>
            <li>Enter your full name.</li>
            <li>Provide a valid Omani phone number starting with 7, 2, or 9.</li>
            <li>Use your email and a secure password.</li>
            <li>Click the "Register" button to finish.</li>
          </ul>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  function openInfoModal() {
    document.getElementById("infoModal").style.display = "block";
  }

  function closeInfoModal() {
    document.getElementById("infoModal").style.display = "none";
  }

  window.onclick = function(event) {
    const modal = document.getElementById("infoModal");
    if (event.target === modal) {
      modal.style.display = "none";
    }
  };
</script>
</body>
</html>
