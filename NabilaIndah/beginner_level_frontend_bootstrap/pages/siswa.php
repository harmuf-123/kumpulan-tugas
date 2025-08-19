<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="asset/css/style.css" rel="stylesheet">
</head>
<body>
<div class="content p-4">
  <!-- Header Page -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h3 class="fw-bold mb-1">Data Siswa</h3>
      <small class="text-muted">Selamat datang di Dashboard Siswa</small>
    </div>
    <div>
      <button class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Siswa</button>
    </div>
  </div>

  <!-- Search & Buttons -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center">
        <input type="text" class="form-control w-50" placeholder="🔍 Cari nama siswa">
        <div>
          <button class="btn btn-warning me-2"><i class="bi bi-wallet2 me-1"></i>Saldo Siswa</button>
          <button class="btn btn-primary me-2"><i class="bi bi-arrow-left-right me-1"></i>Pencairan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-light text-center">
            <tr>
              <th><input type="checkbox"></th>
              <th>#NIS</th>
              <th>Nama Siswa</th>
              <th>Koneksi Kartu</th>  
              <th>PIN</th>
              <th>Saldo</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center"><input type="checkbox"></td>
              <td>#3227274</td>
              <td><span class="text-danger">●</span> BELLA</td>
              <td><span class="badge bg-warning text-dark">NOT CONNECTED</span></td>
              <td>56456</td>
              <td>Rp 0</td>
              <td class="text-center">
                <button class="btn btn-warning btn-sm me-1">+ Saldo</button>
                <button class="btn btn-info btn-sm me-1">Edupay <span class="badge bg-danger">NEW</span></button>
                <button class="btn btn-primary btn-sm">Pencairan</button>
              </td>


              </thead>
          <tbody>
            <tr>
              <td class="text-center"><input type="checkbox"></td>
              <td>#6737274</td>
              <td><span class="text-danger">●</span> ILA</td>
              <td><span class="badge bg-warning text-dark">NOT CONNECTED</span></td>
              <td>8989</td>
              <td>Rp 0</td>
              <td class="text-center">
                <button class="btn btn-warning btn-sm me-1">+ Saldo</button>
                <button class="btn btn-info btn-sm me-1">Edupay <span class="badge bg-danger">NEW</span></button>
                <button class="btn btn-primary btn-sm">Pencairan</button>
              </td>

              </thead>
          <tbody>
            <tr>
              <td class="text-center"><input type="checkbox"></td>
              <td>#21274</td>
              <td><span class="text-danger">●</span> BILA</td>
              <td><span class="badge bg-warning text-dark">NOT CONNECTED</span></td>
              <td>888</td>
              <td>Rp 0</td>
              <td class="text-center">
                <button class="btn btn-warning btn-sm me-1">+ Saldo</button>
                <button class="btn btn-info btn-sm me-1">Edupay <span class="badge bg-danger">NEW</span></button>
                <button class="btn btn-primary btn-sm">Pencairan</button>
              </td>
            </tr>
            <!-- Tambah data sesuai kebutuhan -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  
</body>
</html>
