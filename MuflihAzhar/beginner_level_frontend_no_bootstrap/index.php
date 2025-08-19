<?php
$title = "Dashboard Siswa";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>siswa</title>
    <link rel="stylesheet" href="asset/css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>
    <div class="main-content">
    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div class="org-info">
                <div class="org-avatar">P</div>
                <div class="org-details">
                    <h3>PESANTREN DEMO</h3>
                    <p>INDONESIA</p>
                </div>
            </div>
        </div>
        <div class="header-right">
            <div class="notification">
                🔔
                <div class="notification-badge">0</div>
            </div>
            <div class="user-info">
                <span>PESANTRENDEMO</span>
                <p style="font-size: 12px; color: #6b7280;">Host</p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="page-header">
            <h1 class="page-title">Siswa</h1>
            <p>Selamat datang di Dashboard Siswa.</p>
        </div>
        <div class="action-bar">
                    <div class="search-box">
                        <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i> </div>
                        <input type="text" class="search-input" placeholder="Ketik nama siswa">
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-warning"><i class="fa-solid fa-table"></i> Saldo Siswa</button>
                        <button class="btn btn-secondary"> <i class="fa-solid fa-right-left"></i> Pencairan</button>
                        <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Siswa</button>
                    </div>
        </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" class="checkbox"></th>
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
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#109228282727274</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Dummy Data
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo" style="transform: translateY(0px);"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay" style="transform: translateY(0px);">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan" style="transform: translateY(0px);"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo" style="transform: translateY(0px);"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay" style="transform: translateY(0px);">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115234</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Siti Aminah
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#115233</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Ahmad Rizki
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114234</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Siti Aminah
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#114233</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Ahmad Rizki
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><input type="checkbox" class="checkbox"></td>
                                <td>#113235</td>
                                <td>
                                    <div class="student-name">
                                        <div class="offline-indicator"></div>
                                        Iqbal Mahatma Putra
                                    </div>
                                </td>
                                <td><span class="status-badge status-not-connected">🟡 NOT CONNECTED</span></td>
                                <td>123456</td>
                                <td>Rp 0</td>
                                <td>
                                    <button class="action-btn btn-saldo"><i class="fa-solid fa-plus"></i> Saldo</button>
                                    <button class="action-btn btn-edupay">Edupay<span class="new-badge">NEW</span></button>
                                    <button class="action-btn btn-pencairan"><i class="fa-solid fa-right-left"></i> Pencarian</button>
                                </td>
                            </tr>
                    </tbody>
                </table>
            </div>
    </div>
     <?php include 'includes/footer.php'; ?>
</div>
</body>
</html>



