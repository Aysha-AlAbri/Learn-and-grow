<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User SignUp</title>
  <link rel="stylesheet" href="css/style.css" />
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<div class="page-wrapper">
  <div class="registration-container">
    <div class="registration-form">
      <img src="images/login-image.jpg" alt="Login image" class="login-image" />
      <form action="submit_registration.php" method="POST">
        <h2>Create Your Account</h2>

        <!-- Sign up message with centered link -->
        <div class="signup-message">
          <p>Need an account? <a href="registration.php">Create One</a></p>
        </div>

        <!-- User Name -->
        <label for="user-name">Email</label>
        <input type="email" id="email" name="email" required />

        <!-- Password -->
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <button type="submit">Login</button>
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
        <h3>How to Login</h3>
        <p>
          <b>To login:</b>
          <ul>
            <li>Enter your username.</li>
            <li>Use your secure password.</li>
            <li>Click the "Login" button to finish.</li>
          </ul>
        </p>
      </div>
    </div>
  </div>

  
<!-- Back to Home Icon (Top Left) -->
<div style="position: absolute; top: 20px; left: 20px; z-index: 1000;">
  <a href="index.php" style="color: #000;" title="Back to Home">
    <i class="fa-solid fa-rotate-left fa-2x"></i>
  </a>
</div>


  </div>
</div>

<script>
  // Function to open the modal
  function openInfoModal() {
    document.getElementById("infoModal").style.display = "block";
  }

  // Function to close the modal
  function closeInfoModal() {
    document.getElementById("infoModal").style.display = "none";
  }

  // Close modal if clicked outside
  window.onclick = function(event) {
    const modal = document.getElementById("infoModal");
    if (event.target === modal) {
      modal.style.display = "none";
    }
  };
</script>
</body>
</html>
