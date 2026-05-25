<!-- footer.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .footer-custom {
    background-color: #e3f2fd;
    color: #000;
    padding: 30px 0 20px;
    font-weight: 500;
    border-top: 1px solid #ccc;
  }

  .footer-custom a {
    color: #000;
    text-decoration: none;
    margin: 0 10px;
    transition: color 0.3s ease;
  }

  .footer-custom a:hover {
    color: #0d6efd;
  }

  .footer-social i {
    font-size: 1.3rem;
    margin: 0 8px;
  }

  @media (max-width: 576px) {
    .footer-links,
    .footer-social {
      flex-direction: column;
      gap: 10px;
    }
  }
</style>

<div class="footer-custom text-center">
  <div class="container">
    <!-- Navigation Links -->
    <div class="d-flex justify-content-center mb-2 footer-links flex-wrap">
      <a href="about.php">About Us</a>
      <a href="contact.php">Contact</a>
      <a href="privacy.php">Privacy Policy</a>
    </div>

    <!-- Social Icons -->
    <div class="d-flex justify-content-center mb-2 footer-social flex-wrap">
      <a href="#"><i class="bi bi-facebook"></i></a>
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-twitter-x"></i></a>
      <a href="#"><i class="bi bi-linkedin"></i></a>
    </div>

    <!-- Copyright -->
    <p>© 2025 <strong>GoDrive</strong> 🚗 | All rights reserved.</p>
  </div>
</div>
