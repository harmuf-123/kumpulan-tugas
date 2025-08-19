<?php
$title = "Data Siswa";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content">
  <header class="p-3 mb-3 ">
    <div class="container">

    </div>
  </header>
  <hr>
    <h4>Siswa</h4>
    <p>Selamat datang di Dashboard Siswa.</p>

    <!-- Search & Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input type="text" class="form-control w-50" placeholder="Ketik nama siswa">
      <div>
        <button class="btn btn-warning me-2"><i class="bi bi-wallet2 me-1"></i>Saldo Siswa</button>
        <button class="btn btn-primary me-2"><i class="bi bi-arrow-left-right me-1"></i>Pencairan</button>
        <button class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Siswa</button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th><input type="checkbox"></th>
            <th>#NIS</th>
            <th>Nama Siswa</th>
            <th>Koneksi Kartu</th>  
            <th>PIN</th>
            <th>Saldo</th>
            <th>Tambah Saldo</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox"></td>
            <td>#109228282727274</td>
            <td><span class="text-danger">●</span> Dummy Data</td>
            <td><span class="status-badge bg-warning text-dark">NOT CONNECTED</span></td>
            <td>123456</td>
            <td>Rp 0</td>
            <td>
              <button class="btn btn-warning btn-sm">+ Saldo</button>
              <button class="btn btn-info btn-sm">Edupay <span class="badge bg-danger">NEW</span></button>
              <button class="btn btn-primary btn-sm">Pencairan</button>
            </td>
          </tr>
          <!-- Tambah data sesuai kebutuhan -->
        </tbody>
      </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
