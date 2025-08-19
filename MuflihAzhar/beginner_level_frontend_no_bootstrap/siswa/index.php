<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; margin: 20px;
         }
        h1 {
             font-size: 28px;
             }
        .btn {
             border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; color: white; font-weight: bold; 
            }
        .btn-orange { 
            background-color: orange; 
        }
        .btn-blue {
             background-color: #007bff;
         }
        .btn-green {
             background-color: green;
             }
        .btn-yellow {
             background-color: orange;
             }
        .btn-edupay { 
            background-color: #00aaff; 
        }
        .table { 
            width: 100%; border-collapse: collapse; margin-top: 20px;
            border: 1px #ccc;
         }
         .table th{
            background-color: #ccc;
         }
        .table th, .table td {
             border-bottom: 1px solid #ddd; padding: 10px; text-align: left; 
             
            }
        .status-not-connected { 
            background-color: #f7e1a0; padding: 5px 10px; border-radius: 15px; display: inline-block; color: #b38b00; font-weight: bold; 
        }
        .dot-red { 
            height: 10px; width: 10px; background-color: red; border-radius: 50%; display: inline-block; margin-right: 5px;
         }
        .search-box { 
            padding: 10px; width: 300px; margin-top: 10px; border-radius: 5px; border: 1px solid #ccc; 
        }
    </style>
</head>
<body>

    <h1>Siswa</h1>
    <p>Selamat datang di Dashboard Siswa.</p>

    <input type="text" class="search-box" placeholder="Ketik nama siswa">

    <div style="margin-top: 15px;">
        <button class="btn btn-orange"><i class="fas fa-wallet"></i> Saldo Siswa</button>
        <button class="btn btn-blue"><i class="fas fa-sync-alt"></i> Pencairan</button>
        <button class="btn btn-green"><i class="fas fa-user-plus"></i> Tambah Siswa</button>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th></th>
                <th>#NIS</th>
                <th>Nama siswa</th>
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
                <td><span class="dot-red"></span> Dummy Data</td>
                <td><span class="status-not-connected"><i class="fas fa-circle"></i> NOT CONNECTED</span></td>
                <td>123456</td>
                <td>Rp 0</td>
                <td>
                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                </td>
            </tr>
            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115234</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Siti Aminah
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115233</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Ahmad Rizki
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114234</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Siti Aminah
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                   <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114233</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Ahmad Rizki
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#113235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        <span class="dot-red"></span>Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="btn btn-yellow"><i class="fas fa-plus"></i> Saldo</button>
                                    <button class="btn btn-edupay"><i class="fas fa-graduation-cap"></i> Edupay <span style="background:red;color:white;padding:2px 5px;border-radius:5px;font-size:12px;">NEW</span></button>
                                    <button class="btn btn-blue"><i class="fas fa-search"></i> Pencarian</button>
                                </td>
                            </tr>
        </tbody>
    </table>

</body>
</html>
