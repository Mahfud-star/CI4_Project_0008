<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 font-weight-bold text-dark">
          <i class="fas fa-tachometer-alt mr-2 text-primary"></i>Dashboard Utama
        </h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fas fa-home mr-1"></i>Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
  <div class="container-fluid">

    <!-- 4 Small Boxes (Statistik Akademik/Proyek) -->
    <div class="row">
      <!-- Box 1: NIM -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3 style="font-size: 1.8rem;"><?= esc($mahasiswa['nim']) ?></h3>
            <p>NIM Mahasiswa</p>
          </div>
          <div class="icon">
            <i class="fas fa-id-card"></i>
          </div>
          <a href="<?= base_url('profil') ?>" class="small-box-footer">
            Lihat Biodata <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- Box 2: Semester -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3 style="font-size: 1.8rem;"><?= esc($mahasiswa['semester']) ?></h3>
            <p>Tahun Akademik 2026/2027</p>
          </div>
          <div class="icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <a href="<?= base_url('profil') ?>" class="small-box-footer">
            Status Aktif <i class="fas fa-check-circle"></i>
          </a>
        </div>
      </div>

      <!-- Box 3: Program Studi -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3 style="font-size: 1.8rem;">S1 TI</h3>
            <p><?= esc($mahasiswa['prodi']) ?></p>
          </div>
          <div class="icon">
            <i class="fas fa-laptop-code"></i>
          </div>
          <a href="<?= base_url('profil') ?>" class="small-box-footer">
            Informasi Prodi <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <!-- Box 4: Kampus -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3 style="font-size: 1.8rem;">IWIMA</h3>
            <p>Pekalongan</p>
          </div>
          <div class="icon">
            <i class="fas fa-university"></i>
          </div>
          <a href="<?= base_url('profil') ?>" class="small-box-footer">
            Institut Widya Pratama <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
    </div>
    <!-- /.row -->

    <!-- Welcome Card & Quick Info Row -->
    <div class="row">
      <div class="col-lg-8 col-md-12">
        <!-- Welcome Card -->
        <div class="card card-primary card-outline shadow-sm">
          <div class="card-header">
            <h3 class="card-title font-weight-bold">
              <i class="fas fa-bullhorn mr-2 text-primary"></i>Selamat Datang di Portal Praktikum PBW 2
            </h3>
            <div class="card-tools">
              <span class="badge badge-primary">AdminLTE v3.2.0</span>
            </div>
          </div>
          <div class="card-body">
            <h4>Halo, <strong><?= esc($mahasiswa['nama']) ?></strong>!</h4>
            <p class="text-muted leading-relaxed">
              Selamat datang di dashboard template AdminLTE 3 yang telah berhasil diintegrasikan secara modular ke dalam framework <strong>CodeIgniter 4 (v4.7.6)</strong>. Seluruh aset template (CSS, JavaScript, Font Awesome, dan gambar) dipanggil secara terstruktur melalui direktori <code>public/assets/</code> dengan konfigurasi <em>Clean URL</em> tanpa <code>index.php</code>.
            </p>
            <div class="callout callout-info mb-4">
              <h5 class="font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Keunggulan Arsitektur Modular:</h5>
              <p class="mb-0">
                Struktur layout dipisahkan menjadi komponen <code>header.php</code>, <code>topbar.php</code>, <code>sidebar.php</code>, <code>footer.php</code>, dan <code>main.php</code> sehingga memudahkan pemeliharaan kode (maintainability) dan skalabilitas aplikasi di masa mendatang.
              </p>
            </div>
            <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-lg shadow-sm">
              <i class="fas fa-user-circle mr-1"></i> Buka Profil Lengkap Mahasiswa
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-12">
        <!-- System Status Card -->
        <div class="card card-outline card-secondary shadow-sm">
          <div class="card-header">
            <h3 class="card-title font-weight-bold">
              <i class="fas fa-cogs mr-2 text-secondary"></i>Status Lingkungan Proyek
            </h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped table-valign-middle mb-0">
              <tbody>
                <tr>
                  <td><strong>Framework</strong></td>
                  <td><span class="badge badge-success">CodeIgniter 4</span></td>
                </tr>
                <tr>
                  <td><strong>Template UI</strong></td>
                  <td><span class="badge badge-info">AdminLTE 3.2.0</span></td>
                </tr>
                <tr>
                  <td><strong>CSS Framework</strong></td>
                  <td><span class="badge badge-primary">Bootstrap 4</span></td>
                </tr>
                <tr>
                  <td><strong>URL Mode</strong></td>
                  <td><span class="badge badge-light border">Clean URL (No index.php)</span></td>
                </tr>
                <tr>
                  <td><strong>Base URL</strong></td>
                  <td><code>http://localhost:8080/</code></td>
                </tr>
                <tr>
                  <td><strong>Pengembang</strong></td>
                  <td><?= esc($mahasiswa['nama']) ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <!-- /.row -->

  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
<?= $this->endSection() ?>
