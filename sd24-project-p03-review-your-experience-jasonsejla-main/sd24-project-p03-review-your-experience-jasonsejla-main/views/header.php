<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- header.php (opgeschoond) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="img/game%20review%20logo.webp" alt="Logo" height="40">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="categorie.php">Categorieën</a></li>
        <li class="nav-item"><a class="nav-link" href="about-us.php">Over ons</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
        <?php endif; ?>
        <?php if (isset($_SESSION['email']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')): ?>
          <li class="nav-item"><a class="nav-link" href="profiel.php">Mijn profiel</a></li>
        <?php endif; ?>
        <?php if (isset($_SESSION['email'])): ?>
          <li class="nav-item"><a class="nav-link" href="uitloggen.php">Uitloggen</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
