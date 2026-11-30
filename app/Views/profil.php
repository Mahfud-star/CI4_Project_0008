<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 font-weight-bold text-dark">
          <i class="fas fa-user-graduate mr-2 text-primary"></i>Profil Mahasiswa
        </h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fas fa-home mr-1"></i>Home</a></li>
          <li class="breadcrumb-item active">Profil Mahasiswa</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">

      <!-- Kolom Kiri: Kartu Foto Profil & Ringkasan Akademik -->
      <div class="col-md-4">
        <!-- Profile Image Card -->
        <div class="card card-primary card-outline shadow-sm">
          <div class="card-body box-profile text-center">
            <div class="text-center mb-3">
              <img class="profile-user-img img-fluid img-circle elevation-2"
                   src="<?= base_url('assets/img/profil.jpeg') ?>"
                   alt="Foto Profil Mahasiswa"
                   style="width: 130px; height: 130px; border: 3px solid #007bff; object-fit: cover;">
            </div>

            <h3 class="profile-username text-center font-weight-bold mb-1">
              <?= esc($mahasiswa['nama']) ?>
            </h3>

            <p class="text-muted text-center mb-3">
              <span class="badge badge-primary px-3 py-1 font-weight-normal" style="font-size: 0.95rem;">
                <i class="fas fa-id-badge mr-1"></i> NIM: <?= esc($mahasiswa['nim']) ?>
              </span>
            </p>

            <ul class="list-group list-group-unbordered mb-3 text-left">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-university mr-2 text-muted"></i><b>Perguruan Tinggi</b></span>
                <span class="text-right text-dark font-weight-bold">IWIMA Pekalongan</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-graduation-cap mr-2 text-muted"></i><b>Jenjang / Prodi</b></span>
                <span class="text-right text-dark">S1 Teknik Informatika</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-check mr-2 text-muted"></i><b>Semester</b></span>
                <span class="badge badge-success px-2 py-1">Semester 3 (Aktif)</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-venus-mars mr-2 text-muted"></i><b>Jenis Kelamin</b></span>
                <span class="text-right text-dark"><?= esc($mahasiswa['jk']) ?></span>
              </li>
            </ul>

            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-primary btn-block">
              <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
            </a>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->

        <!-- Fokus & Minat Card -->
        <div class="card card-info card-outline shadow-sm">
          <div class="card-header">
            <h3 class="card-title font-weight-bold">
              <i class="fas fa-lightbulb mr-2 text-warning"></i>Fokus & Minat Karir
            </h3>
          </div>
          <div class="card-body">
            <p class="text-muted mb-2 font-weight-bold"><i class="fas fa-laptop-code mr-1"></i> Bidang Peminatan:</p>
            <div class="d-flex flex-wrap" style="gap: 6px;">
              <span class="badge badge-info p-2"><i class="fas fa-palette mr-1"></i>UI/UX Design</span>
              <span class="badge badge-primary p-2"><i class="fas fa-code mr-1"></i>Frontend Web Dev</span>
              <span class="badge badge-success p-2"><i class="fas fa-server mr-1"></i>Backend CI4</span>
              <span class="badge badge-dark p-2"><i class="fas fa-mobile-alt mr-1"></i>Mobile App Dev</span>
            </div>
          </div>
        </div>
      </div>
      <!-- /.col-md-4 -->

      <!-- Kolom Kanan: Tabel Biodata Lengkap -->
      <div class="col-md-8">
        <div class="card card-primary card-outline card-outline-tabs shadow-sm">
          <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" id="profileTabs" role="tablist">
              <li class="nav-item">
                <a class="nav-link active font-weight-bold" id="biodata-tab" data-toggle="pill" href="#biodata" role="tab" aria-controls="biodata" aria-selected="true">
                  <i class="fas fa-user-circle mr-1 text-primary"></i> Biodata Lengkap
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link font-weight-bold" id="keahlian-tab" data-toggle="pill" href="#keahlian" role="tab" aria-controls="keahlian" aria-selected="false">
                  <i class="fas fa-tools mr-1 text-info"></i> Keahlian & Teknologi
                </a>
              </li>
            </ul>
          </div>
          <div class="card-body">
            <div class="tab-content" id="profileTabsContent">

              <!-- Tab Biodata Lengkap -->
              <div class="tab-pane fade show active" id="biodata" role="tabpanel" aria-labelledby="biodata-tab">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <tbody>
                      <tr>
                        <th style="width: 32%; background-color: #f8f9fa;">
                          <i class="fas fa-user mr-2 text-primary"></i>Nama Lengkap
                        </th>
                        <td class="font-weight-bold text-dark"><?= esc($mahasiswa['nama']) ?></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-id-badge mr-2 text-info"></i>Nomor Induk Mahasiswa (NIM)
                        </th>
                        <td><span class="badge badge-primary px-2 py-1 font-weight-bold"><?= esc($mahasiswa['nim']) ?></span></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-calendar-alt mr-2 text-success"></i>Tempat, Tanggal Lahir
                        </th>
                        <td><?= esc($mahasiswa['ttl']) ?></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-venus-mars mr-2 text-secondary"></i>Jenis Kelamin
                        </th>
                        <td><?= esc($mahasiswa['jk']) ?></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-map-marker-alt mr-2 text-danger"></i>Alamat Domisili
                        </th>
                        <td><?= esc($mahasiswa['alamat']) ?></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-graduation-cap mr-2 text-warning"></i>Program Studi
                        </th>
                        <td><?= esc($mahasiswa['prodi']) ?></td>
                      </tr>
                      <tr>
                        <th style="background-color: #f8f9fa;">
                          <i class="fas fa-university mr-2 text-info"></i>Perguruan Tinggi
                        </th>
                        <td class="font-weight-bold"><?= esc($mahasiswa['kampus']) ?></td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="mt-4 p-3 bg-light rounded border">
                  <h6 class="font-weight-bold mb-1 text-primary">
                    <i class="fas fa-info-circle mr-1"></i> Catatan Praktikum PBW 2:
                  </h6>
                  <p class="small text-muted mb-0">
                    Proyek <code>CI4_Project_0008</code> ini dibuat untuk memenuhi tugas praktikum Pemrograman Berbasis Web 2 dengan menerapkan konsep arsitektur Model-View-Controller (MVC) berbasis CodeIgniter 4 dan templating modular AdminLTE 3.
                  </p>
                </div>
              </div>

              <!-- Tab Keahlian & Teknologi -->
              <div class="tab-pane fade" id="keahlian" role="tabpanel" aria-labelledby="keahlian-tab">
                <p class="text-muted mb-3">
                  Berikut daftar kompetensi teknis, bahasa pemrograman, dan framework yang dikuasai oleh <strong><?= esc($mahasiswa['nama']) ?></strong>:
                </p>
                <div class="list-group">
                  <?php foreach ($mahasiswa['keahlian'] as $index => $skill): ?>
                    <div class="list-group-item list-group-item-action d-flex align-items-center">
                      <span class="badge badge-secondary badge-pill mr-3" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                        <?= $index + 1 ?>
                      </span>
                      <div>
                        <strong><?= esc($skill) ?></strong>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

            </div>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col-md-8 -->

    </div>
    <!-- /.row -->
  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
<?= $this->endSection() ?>
