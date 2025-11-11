<nav class="navbar navbar-light navbar-expand-md fixed-top text-dark bg-white shadow py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <strong><i class="fas fa-store ms-2 me-2"></i> Petshop</strong>
    </a>
    <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav ms-auto mb-1 mb-md-0 ml-2 mx-4">
        <li class="nav-item ms-2"><a class="nav-link active" data-aos="zoom-in" href="index.php"><strong>Home</strong></a></li>
        <li class="nav-item ms-2"><a class="nav-link active" data-aos="zoom-in" href="service.php" target="_parent"><strong>Services</strong></a></li>
        <li class="nav-item ms-2"><a class="nav-link active" data-aos="zoom-in" href="product.php"><strong>Product</strong></a></li>
        <li class="nav-item ms-2"><a class="nav-link active" data-aos="zoom-in" href="blog.php"><strong>Blog</strong></a></li>
        <li class="nav-item ms-2"><a class="nav-link active" data-aos="zoom-in" href="about.php"><strong>About</strong></a></li>
      </ul>

      <form action="search.php" method="get" class="navbar-form mx-2">
        <div class="d-flex">
          <input type="text" class="form-control me-2" name="keyword">
          <button class="btn btn-outline-primary me-2">Search</button>
        </div>
      </form>

      <div class="ml-auto ms-2 me-md-2 mx-1">
        <?php
        if (isset($_SESSION['pelanggan']) && isset($_SESSION['pelanggan']['nama_pelanggan'])) {
          echo "<h6 class='mb-0'> " . $_SESSION['pelanggan']['nama_pelanggan'] . "</h6>";
        } else {
          echo "<h6 class='mb-0'>User</h6>";
        }
        ?>
      </div>

      <div class="nav-item dropdown no-arrow mx-1">
        <a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#">
          <img class="border rounded-circle img-profile" src="assets/img/ava1.jpg" style="width: 40px; height: 40px;">
        </a>
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
          <?php if (isset($_SESSION["pelanggan"])): ?>
            <a class="dropdown-item" href="history.php"><i class="fas fa-history me-2"></i>History</a>
            <a class="dropdown-item" href="settings.php"><i class="fas fa-cogs me-2"></i>Settings</a>
            <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            <hr class="dropdown-divider">
          <?php else: ?>
            <a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt me-2"></i> Login</a>
            <a class="dropdown-item" href="register.php"><i class="fas fa-user-edit me-2"></i>Register</a>
            <hr class="dropdown-divider">
          <?php endif ?>
          <a class="dropdown-item" href="keranjang.php"><i class="fas fa-shopping-basket me-2"></i>Keranjang</a>
          <a class="dropdown-item" href="checkout.php"><i class="fas fa-shopping-bag me-2"></i>Checkout</a>
          <a class="dropdown-item" href="historyboarding.php"><i class="fas fa-cat me-2"></i>Boarding</a>
        </div>
      </div>
    </div>
  </div>
</nav>
