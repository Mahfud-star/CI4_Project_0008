<?= $this->include('layout/header') ?>
<?= $this->include('layout/topbar') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <?= $this->renderSection('content') ?>
</div>
<!-- /.content-wrapper -->

<?= $this->include('layout/footer') ?>
