<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?= base_url('dashboard') ?>" class="brand-link">
    <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">CI4 AdminLTE</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <img src="<?= base_url('assets/img/profil.jpeg') ?>" class="img-circle elevation-2" alt="User Image" style="object-fit: cover; width: 34px; height: 34px;">
      </div>
      <div class="info">
        <a href="<?= base_url('profil') ?>" class="d-block font-weight-bold text-white mb-0">Machfud Sanjaya Putra</a>
        <small class="badge badge-info mt-1"><i class="fas fa-id-card mr-1"></i>25.240.0008</small>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-header text-uppercase font-weight-bold text-muted">Menu Utama</li>
        
        <li class="nav-item">
          <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (isset($menu) && $menu === 'dashboard') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Dashboard
              <span class="right badge badge-primary">Home</span>
            </p>
          </a>
        </li>
        
        <li class="nav-item">
          <a href="<?= base_url('profil') ?>" class="nav-link <?= (isset($menu) && $menu === 'profil') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-user-graduate"></i>
            <p>
              Profil Mahasiswa
              <span class="right badge badge-success">Data</span>
            </p>
          </a>
        </li>

        <li class="nav-header text-uppercase font-weight-bold text-muted mt-3">Informasi Sistem</li>
        <li class="nav-item">
          <a href="#" class="nav-link disabled text-muted">
            <i class="nav-icon fas fa-code"></i>
            <p>CodeIgniter 4.7.6</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link disabled text-muted">
            <i class="nav-icon fab fa-bootstrap"></i>
            <p>AdminLTE 3.2.0</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
