<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eca Culinary App - Dashboard Petugas</title>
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

        .page-subtitle {
            font-size: 15px;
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
        .stat-icon.icon-3 { background-color: #D1BFAE; }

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

        /* Transaction List */
        .transaction-list-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .transaction-items {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            background-color: #FBF8F5; /* Light beige matching image */
            border-radius: 8px;
        }

        .item-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .item-id {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .item-desc {
            font-size: 13px;
            color: var(--text-muted);
        }

        .item-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .item-price {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .item-time {
            font-size: 13px;
            color: var(--text-muted);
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
                <div class="user-role">Petugas</div>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-item active">
                <a href="/dashboard-petugas" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Dashboard
                </a>
            </li>
            <li class="menu-item">
                <a href="/produk-petugas" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    Data Produk
                </a>
            </li>
            <li class="menu-item">
                <a href="/transaksi-petugas" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    Transaksi
                </a>
            </li>
            <li class="menu-item">
                <a href="/stok-petugas" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    Stok Barang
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
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang di Eca Culinary App</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <div class="stat-title">Total Produk</div>
                <div class="stat-value">{{ $totalProduk }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
                <div class="stat-title">Transaksi Hari Ini</div>
                <div class="stat-value">{{ $transaksiHariIni }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                </div>
                <div class="stat-title">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="transaction-list-card">
            <h2 class="section-title">Transaksi Terakhir</h2>
            
            <div class="transaction-items">
                @forelse($transaksiTerakhir as $tx)
                <div class="transaction-item">
                    <div class="item-info">
                        <div class="item-id">{{ $tx->invoice_number }} - {{ $tx->customer_name }}</div>
                        <div class="item-desc">
                            {{ $tx->details->pluck('product_name')->implode(', ') }}
                        </div>
                    </div>
                    <div class="item-meta">
                        <div class="item-price">Rp {{ number_format($tx->total, 0, ',', '.') }}</div>
                        <div class="item-time">{{ $tx->created_at->format('H:i') }}</div>
                    </div>
                </div>
                @empty
                <div style="text-align: center; color: var(--text-muted); padding: 20px;">
                    Belum ada transaksi hari ini
                </div>
                @endforelse
            </div>
        </div>

    </main>

</body>
</html>
