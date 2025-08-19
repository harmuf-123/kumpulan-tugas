<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>
  <div class="p-4 flex-grow-1">
    <h2>Data Siswa</h2>
    <p>Halaman ini menampilkan daftar siswa.</p>
     <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th><input type="checkbox"></th>
            <th>NIS</th>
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
            <td><span class="text-danger"></span>nabila</td>
            <td><span class="status-badge bg-warning text-dark">NOT CONNECTED</span></td>
            <td>123456</td>
            <td>Rp 0</td>
            <td>
              <button class="btn btn-warning btn-sm">+ Saldo</button>
              <button class="btn btn-info btn-sm">Edupay <span class="badge bg-danger"></span></button>
              <button class="btn btn-primary btn-sm">Pencairan</button>
            </td>
          </tr>
          <tr>
             <td><input type="checkbox"></td>
            <td>#109228283243252</td>
            <td><span class="text-danger"></span>shelby</td>
            <td><span class="status-badge bg-warning text-dark">NOT CONNECTED</span></td>
            <td>123456</td>
            <td>Rp 0</td>
            <td>
              <button class="btn btn-warning btn-sm">+ Saldo</button>
              <button class="btn btn-info btn-sm">Edupay <span class="badge bg-danger"></span></button>
              <button class="btn btn-primary btn-sm">Pencairan</button>
            </td>
          </tr>

          
          <!-- Tambah data sesuai kebutuhan -->
        </tbody>
      </table>
</div>
</div>
</div>

<?php include('../includes/footer.php'); ?>