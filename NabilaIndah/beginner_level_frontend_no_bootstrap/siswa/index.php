<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .header {
            margin-bottom: 20px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .title {
            font-size: 20px;
            font-weight: 600;
            color: #64748b;
        }

        .breadcrumb-icon {
            color: #22d3ee;
            font-size: 16px;
        }

        .breadcrumb-text {
            color: #94a3b8;
            font-size: 16px;
        }

        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 45px;
            border: 1px solid #e2e8f0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
        }

        .search-input:focus {
            border-color: #3b82f6;
            background: white;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-yellow {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
        }

        .btn-blue {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .btn-green {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        tr:hover {
            background: #f8fafc;
        }

        .checkbox-cell {
            width: 40px;
        }

        .nis-cell {
            font-family: 'Monaco', 'Menlo', monospace;
            font-weight: 600;
            color: #475569;
            font-size: 13px;
        }

        .student-name {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-connected {
            background: #d1fae5;
            color: #065f46;
        }

        .status-not-connected {
            background: #fef3c7;
            color: #92400e;
        }

        .status-dot-connected {
            background: #10b981;
        }

        .status-dot-not-connected {
            background: #f59e0b;
        }

        .pin-cell {
            font-family: 'Monaco', 'Menlo', monospace;
            font-weight: 500;
            color: #64748b;
        }

        .balance-cell {
            font-weight: 600;
            color: #1e293b;
        }

        .action-buttons-cell {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-saldo {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-edupay {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
            border: none;
            cursor: pointer;
            position: relative;
        }

        .btn-pencairan {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            cursor: pointer;
        }

        .new-badge {
            background: #ef4444;
            color: white;
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 8px;
            margin-left: 6px;
            font-weight: 600;
        }

        input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #3b82f6;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .controls {
                flex-direction: column;
                gap: 16px;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="breadcrumb">
                <span class="title">Siswa</span>
                <span class="breadcrumb-icon">🏠</span>
                <span class="breadcrumb-text">› Daftar Siswa</span>
            </div>
            
            <div class="controls">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" class="search-input" placeholder="Ketik nama siswa" id="searchInput">
                </div>
                
                <div class="action-buttons">
                    <button class="btn btn-yellow">
                        💰 Saldo Siswa
                    </button>
                    <button class="btn btn-blue">
                        ⇄ Pencairan
                    </button>
                    <button class="btn btn-green">
                        ➕ Tambah Siswa
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th class="checkbox-cell">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>#NIS</th>
                        <th>Nama siswa</th>
                        <th>Koneksi Kartu</th>
                        <th>PIN</th>
                        <th>Saldo</th>
                        <th>Tambah Saldo</th>
                    </tr>
                </thead>
                <tbody id="studentTable">
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#1092282827272274</td>
                        <td>
                            <div class="student-name">
                                Dummy Data
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#115235</td>
                        <td>
                            <div class="student-name">
                                Iqbal Mahatma Putra
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#115234</td>
                        <td>
                            <div class="student-name">
                                Siti Aminah
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#115233</td>
                        <td>
                            <div class="student-name">
                                Ahmad Rizki
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#114235</td>
                        <td>
                            <div class="student-name">
                                Iqbal Mahatma Putra
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#114234</td>
                        <td>
                            <div class="student-name">
                                Siti Aminah
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#114233</td>
                        <td>
                            <div class="student-name">
                                Ahmad Rizki
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#113235</td>
                        <td>
                            <div class="student-name">
                                Iqbal Mahatma Putra
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#113234</td>
                        <td>
                            <div class="student-name">
                                Siti Aminah
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-not-connected">
                                <span class="status-dot status-dot-not-connected"></span>
                                NOT CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="checkbox-cell"><input type="checkbox" class="student-checkbox"></td>
                        <td class="nis-cell">#113233</td>
                        <td>
                            <div class="student-name">
                                Ahmad Rizki
                                <span class="status-dot"></span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-connected">
                                <span class="status-dot status-dot-connected"></span>
                                CONNECTED
                            </span>
                        </td>
                        <td class="pin-cell">123456</td>
                        <td class="balance-cell">Rp 0</td>
                        <td>
                            <div class="action-buttons-cell">
                                <button class="btn-sm btn-saldo" onclick="addBalance(this)">➕ Saldo</button>
                                <button class="btn-sm btn-edupay" onclick="toggleConnection(this)">
                                    Edupay <span class="new-badge">NEW</span>
                                </button>
                                <button class="btn-sm btn-pencairan">⇄ Pencairan</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#studentTable tr');
            
            rows.forEach(row => {
                const name = row.querySelector('.student-name')?.textContent.toLowerCase() || '';
                const nis = row.querySelector('.nis-cell')?.textContent.toLowerCase() || '';
                
                if (name.includes(searchTerm) || nis.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Select all functionality
        document.getElementById('selectAll').addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
        });

        // Add balance function
        function addBalance(button) {
            const row = button.closest('tr');
            const balanceCell = row.querySelector('.balance-cell');
            const currentBalance = parseInt(balanceCell.textContent.replace(/[^\d]/g, '')) || 0;
            const newBalance = currentBalance + 10000;
            balanceCell.textContent = `Rp ${newBalance.toLocaleString('id-ID')}`;
        }

        // Toggle connection status
        function toggleConnection(button) {
            const row = button.closest('tr');
            const statusBadge = row.querySelector('.status-badge');
            const statusDot = statusBadge.querySelector('.status-dot');
            
            if (statusBadge.classList.contains('status-connected')) {
                statusBadge.className = 'status-badge status-not-connected';
                statusBadge.innerHTML = '<span class="status-dot status-dot-not-connected"></span>NOT CONNECTED';
            } else {
                statusBadge.className = 'status-badge status-connected';
                statusBadge.innerHTML = '<span class="status-dot status-dot-connected"></span>CONNECTED';
            }
        }
    </script>
</body>
</html>