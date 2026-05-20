<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eca Culinary App - Stok Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #94714D;
            --primary-hover: #7A5B3E;
            --sidebar-bg: #FFFFFF;
            --body-bg: #FDFBF9;
            --text-main: #333333;
            --text-muted: #887A6E;
            --border-color: #F0EAE3;
            --card-bg: #FFFFFF;
            --danger: #D9534F;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            padding: 24px 20px;
        }

        .sidebar-header {
            margin-bottom: 40px;
            padding-left: 12px;
        }

        .app-brand {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .user-role {
            font-size: 13px;
            color: var(--text-muted);
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
        }

        .menu-item {
            margin-bottom: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            text-decoration: none;
            color: #555555;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .menu-link svg {
            width: 18px;
            height: 18px;
            margin-right: 12px;
        }

        .menu-link:hover {
            background-color: var(--body-bg);
            color: var(--primary);
        }

        .menu-item.active .menu-link {
            background-color: var(--primary);
            color: white;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .logout-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--danger);
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        
        .logout-link svg {
            width: 18px;
            height: 18px;
            margin-right: 12px;
        }

        .logout-link:hover {
            background-color: #FEF0F0;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #333;
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            border: 1px solid var(--border-color);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .stat-icon svg {
            width: 22px;
            height: 22px;
            color: white;
        }

        .stat-icon.icon-1 { background-color: #94714D; }
        .stat-icon.icon-2 { background-color: #D1BFAE; }
        .stat-icon.icon-danger { background-color: #D9534F; }

        .stat-title {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 18px;
            font-weight: 500;
            color: #333;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            overflow: hidden;
            /* border: 1px solid var(--border-color); */
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background-color: #EBDCD0; /* Beige header background matching image */
            color: #4A3E33;
            font-weight: 600;
            font-size: 14px;
            padding: 16px 20px;
            text-align: left;
        }

        .data-table td {
            padding: 16px 20px;
            font-size: 14px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table .text-muted {
            color: var(--text-muted);
        }

        /* Badges */
        .badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-aman {
            background-color: var(--primary);
            color: white;
        }

        .badge-rendah {
            background-color: #D1BFAE;
            color: #4A3E33;
        }

        .badge-habis {
            background-color: var(--danger);
            color: white;
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header" style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-shrink: 0;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; transform: scale(1.15);">
            </div>
            <div>
                <div class="app-brand" style="margin-bottom: 0; line-height: 1.2;">Eca Culinary</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="/dashboard" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Dashboard
                </a>
            </li>
            <li class="menu-item">
                <a href="/produk" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    Data Produk
                </a>
            </li>
            <li class="menu-item">
                <a href="/transaksi" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    Transaksi
                </a>
            </li>
            <li class="menu-item active">
                <a href="/stok" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Stok Barang
                </a>
            </li>
            <li class="menu-item">
                <a href="/user" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    Kelola User
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="/logout" class="logout-link">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Keluar
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Stok Barang</h1>
            <p class="page-subtitle">Monitor dan kelola stok produk</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <div class="stat-title">Total Produk</div>
                <div class="stat-value">{{ $products->count() }} Item</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                </div>
                <div class="stat-title">Stok Rendah</div>
                <div class="stat-value">{{ $products->where('stok', '<=', 20)->where('stok', '>', 0)->count() }} Item</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                </div>
                <div class="stat-title">Stok Habis</div>
                <div class="stat-value">{{ $products->where('stok', 0)->count() }} Item</div>
            </div>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Stok Minimal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products->groupBy('kategori') as $kategori => $items)
                        <tr>
                            <td colspan="5" style="background-color: #FDFBF9; font-weight: 600; color: #7A5B3E; padding: 12px 20px; border-bottom: 2px solid #F0EAE3;">{{ ucfirst($kategori) }}</td>
                        </tr>
                        @foreach($items as $product)
                            @php
                                $statusClass = 'aman';
                                $statusText = 'Aman';
                                if ($product->stok <= 0) {
                                    $statusClass = 'habis';
                                    $statusText = 'Habis';
                                } elseif ($product->stok <= 20) {
                                    $statusClass = 'rendah';
                                    $statusText = 'Stok Rendah';
                                }
                            @endphp
                            <tr>
                                <td>{{ $product->nama_produk }}</td>
                                <td class="text-muted">{{ $product->kategori }}</td>
                                <td>{{ $product->stok }}</td>
                                <td class="text-muted">20</td>
                                <td><span class="badge badge-{{ $statusClass }}">{{ $statusText }}</span></td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
