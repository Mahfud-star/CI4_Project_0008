<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Toggle Sidebar">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (isset($menu) && $menu === 'dashboard') ? 'active font-weight-bold text-primary' : '' ?>">
        <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= base_url('profil') ?>" class="nav-link <?= (isset($menu) && $menu === 'profil') ? 'active font-weight-bold text-primary' : '' ?>">
        <i class="fas fa-user-graduate mr-1"></i> Profil Mahasiswa
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- User Profile Dropdown / Quick Info -->
    <li class="nav-item dropdown user-menu">
      <a href="<?= base_url('profil') ?>" class="nav-link d-flex align-items-center">
        <img src="<?= base_url('assets/img/profil.jpeg') ?>" class="user-image img-circle elevation-2 mr-2" alt="User Image" style="object-fit: cover; width: 34px; height: 34px;">
        <span class="d-none d-md-inline font-weight-bold text-dark mr-2">Machfud Sanjaya Putra</span>
        <span class="badge badge-primary px-2 py-1"><i class="fas fa-id-badge mr-1"></i>25.240.0008</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Full Screen">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>
  </ul>
</nav>
<!-- /.navbar -->
