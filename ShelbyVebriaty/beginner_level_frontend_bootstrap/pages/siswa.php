<?php

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content">
  <header class="p-3 mb-3">
    <div class="container-fluid">
      <h4 class="mb-0">📚 Data Siswa</h4>
    </div>
  </header>
  <hr>

  <p>Selamat datang di Dashboard Siswa.</p>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <input type="text" class="form-control w-50 shadow-sm" placeholder="🔍 Ketik nama siswa...">
    <div>
      <button class="btn btn-warning me-2"><i class="bi bi-wallet2 me-1"></i>Saldo Siswa</button>
      <button class="btn btn-primary me-2"><i class="bi bi-arrow-left-right me-1"></i>Pencairan</button>
      <button class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Siswa</button>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive shadow-sm rounded">
    <table class="table table-hover table-striped table-bordered table-sm align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th style="width: 40px;"><input type="checkbox"></th>
          <th>#NIS</th>
          <th>Nama Siswa</th>
          <th>Koneksi Kartu</th>  
          <th>PIN</th>
          <th>Saldo</th>
          <th style="width: 250px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center"><input type="checkbox"></td>
          <td class="fw-bold text-nowrap">#109228282727274</td>
          <td><span class="text-danger me-1">●</span> Dummy Data</td>
          <td>
            <span class="badge rounded-pill bg-warning text-dark px-3">NOT CONNECTED</span>
          </td>
          <td class="text-center">123456</td>
          <td class="fw-semibold text-success">Rp 0</td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-warning"><i class="bi bi-plus-circle"></i> Saldo</button>
              <button class="btn btn-info text-white">Edupay <span class="badge bg-danger">NEW</span></button>
              <button class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Pencairan</button>
            </div>

            <tr>
          <td class="text-center"><input type="checkbox"></td>
          <td class="fw-bold text-nowrap">#109228282727274</td>
          <td><span class="text-danger me-1">●</span>Rakia Aila</td>
          <td>
            <span class="badge rounded-pill bg-warning text-dark px-3">NOT CONNECTED</span>
          </td>
          <td class="text-center">123456</td>
          <td class="fw-semibold text-success">Rp 0</td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-warning"><i class="bi bi-plus-circle"></i> Saldo</button>
              <button class="btn btn-info text-white">Edupay <span class="badge bg-danger">NEW</span></button>
              <button class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Pencairan</button>
            </div>

            <tr>
          <td class="text-center"><input type="checkbox"></td>
          <td class="fw-bold text-nowrap">#109228282727274</td>
          <td><span class="text-danger me-1">●</span> Ifuet padang</td>
          <td>
            <span class="badge rounded-pill bg-warning text-dark px-3">NOT CONNECTED</span>
          </td>
          <td class="text-center">123456</td>
          <td class="fw-semibold text-success">Rp 0</td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-warning"><i class="bi bi-plus-circle"></i> Saldo</button>
              <button class="btn btn-info text-white">Edupay <span class="badge bg-danger">NEW</span></button>
              <button class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Pencairan</button>
            </div>

            <tr>
          <td class="text-center"><input type="checkbox"></td>
          <td class="fw-bold text-nowrap">#109228282727274</td>
          <td><span class="text-danger me-1">●</span> Shelby</td>
          <td>
            <span class="badge rounded-pill bg-warning text-dark px-3">NOT CONNECTED</span>
          </td>
          <td class="text-center">123456</td>
          <td class="fw-semibold text-success">Rp 0</td>
          <td>
            <div class="btn-group btn-group-sm" role="group">
              <button class="btn btn-warning"><i class="bi bi-plus-circle"></i> Saldo</button>
              <button class="btn btn-info text-white">Edupay <span class="badge bg-danger">NEW</span></button>
              <button class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Pencairan</button>
            </div>

            

          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?> 
