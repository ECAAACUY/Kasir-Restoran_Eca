<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eca Culinary App - Transaksi</title>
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

        /* Transaction Layout */
        .transaction-layout {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        /* Menu Section */
        .menu-section {
            flex: 1;
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }

        .menu-card {
            background-color: #FBF8F5; /* Light beige matching image */
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 16px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .menu-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .menu-price {
            font-size: 14px;
            font-weight: 500;
            color: var(--primary);
        }

        /* Cart Section */
        .cart-section {
            width: 350px;
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            position: sticky;
            top: 40px;
        }

        .cart-header {
            display: flex;
            align-items: center;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .cart-header svg {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            color: var(--text-main);
            background-color: #F5EFE6; /* Matching login input bg */
        }
        
        .form-control::placeholder {
            color: #A89E92;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background-color: white;
        }

        .cart-empty {
            text-align: center;
            padding: 60px 0;
            color: var(--text-muted);
            font-size: 14px;
            border-bottom: 1px dashed var(--border-color);
            margin-bottom: 20px;
        }

        .cart-summary {
            margin-bottom: 24px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-row.total {
            font-weight: 600;
            font-size: 15px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--border-color);
        }

        .summary-label.muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .summary-value.muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .btn-process {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.2s;
        }

        .btn-process:hover {
            background-color: var(--primary-hover);
        }

        .btn-process svg {
            width: 18px;
            height: 18px;
            margin-right: 8px;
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
            <li class="menu-item active">
                <a href="/transaksi" class="menu-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    Transaksi
                </a>
            </li>
            <li class="menu-item">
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
            <h1 class="page-title">Transaksi Pesanan</h1>
            <p class="page-subtitle">Kelola pesanan dan transaksi pelanggan</p>
        </div>

        <div class="transaction-layout">
            
            <!-- Menu List -->
            <div class="menu-section">
                <h2 class="section-title">Pilih Menu</h2>
                
                @foreach($products->groupBy('kategori') as $kategori => $items)
                <h3 style="font-size: 15px; font-weight: 600; color: #555; margin-bottom: 12px; margin-top: {{ $loop->first ? '0' : '24px' }};">{{ ucfirst($kategori) }}</h3>
                <div class="menu-grid">
                    @foreach($items as $product)
                        @if($product->stok > 0)
                            <div class="menu-card" onclick="addToCart('{{ $product->id }}', '{{ addslashes($product->nama_produk) }}', {{ $product->harga }}, {{ $product->stok }})">
                                <div class="menu-name">{{ $product->nama_produk }}</div>
                                <div class="menu-price">Rp {{ number_format($product->harga, 0, ',', '.') }} <span style="font-size: 11px; color: var(--text-muted); font-weight: normal; float: right;">Stok: {{ $product->stok }}</span></div>
                            </div>
                        @else
                            <div class="menu-card" style="opacity: 0.6; cursor: not-allowed; background-color: #f5f5f5; border-color: #ddd;">
                                <div class="menu-name" style="color: #999;">{{ $product->nama_produk }}</div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div class="menu-price" style="color: #999; text-decoration: line-through;">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                                    <span style="background-color: var(--danger); color: white; font-size: 11px; font-weight: bold; padding: 2px 6px; border-radius: 4px;">HABIS</span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                @endforeach
            </div>

            <!-- Shopping Cart -->
            <div class="cart-section">
                <div class="cart-header">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    Keranjang Pesanan
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" id="customer-name" class="form-control" placeholder="Masukkan nama pelanggan">
                </div>

                <div id="cart-items"></div>

                <div class="cart-empty" id="cart-empty">
                    Keranjang kosong
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotal-val">Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label muted">Pajak (10%)</span>
                        <span class="summary-value muted" id="tax-val">Rp 0</span>
                    </div>
                    <div class="summary-row total">
                        <span class="summary-label">Total</span>
                        <span class="summary-value" id="total-val">Rp 0</span>
                    </div>
                </div>

                <button class="btn-process" onclick="printReceipt()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    Proses Transaksi
                </button>
            </div>

        </div>
    </main>

    <script>
        let cart = [];

        function addToCart(id, name, price, stok) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty >= stok) {
                    alert('Maaf, stok tidak mencukupi! Sisa stok: ' + stok);
                    return;
                }
                existing.qty++;
            } else {
                if (stok <= 0) {
                    alert('Maaf, stok habis!');
                    return;
                }
                cart.push({ id, name, price: parseFloat(price), qty: 1, stok: parseInt(stok) });
            }
            renderCart();
        }

        function updateQty(id, delta) {
            const item = cart.find(item => item.id === id);
            if (item) {
                const newQty = item.qty + delta;
                if (newQty > item.stok) {
                    alert('Maaf, stok tidak mencukupi! Sisa stok: ' + item.stok);
                    return;
                }
                item.qty = newQty;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
                renderCart();
            }
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const emptyMsg = document.getElementById('cart-empty');
            
            if (cart.length === 0) {
                container.innerHTML = '';
                emptyMsg.style.display = 'block';
                updateSummary(0);
                return;
            }
            
            emptyMsg.style.display = 'none';
            let html = '';
            let subtotal = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                html += `
                    <div class="cart-item" style="display: flex; justify-content: space-between; margin-bottom: 12px; align-items: center; font-size: 14px;">
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">${item.name}</div>
                            <div style="color: var(--primary);">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" onclick="updateQty('${item.id}', -1)" style="width: 24px; height: 24px; border-radius: 4px; border: 1px solid var(--border-color); background: white; cursor: pointer; display: flex; align-items: center; justify-content: center;">-</button>
                            <span style="font-weight: 500; min-width: 20px; text-align: center;">${item.qty}</span>
                            <button type="button" onclick="updateQty('${item.id}', 1)" style="width: 24px; height: 24px; border-radius: 4px; border: 1px solid var(--border-color); background: white; cursor: pointer; display: flex; align-items: center; justify-content: center;">+</button>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
            updateSummary(subtotal);
        }

        function updateSummary(subtotal) {
            const tax = subtotal * 0.10;
            const total = subtotal + tax;
            
            document.getElementById('subtotal-val').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('tax-val').innerText = 'Rp ' + tax.toLocaleString('id-ID');
            document.getElementById('total-val').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        async function printReceipt() {
            const customerName = document.getElementById('customer-name').value;
            if (!customerName) {
                alert('Silakan masukkan nama pelanggan!');
                return;
            }
            if (cart.length === 0) {
                alert('Keranjang masih kosong!');
                return;
            }

            // Proses checkout ke backend untuk mengurangi stok
            try {
                const response = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_name: customerName,
                        cart: cart.map(item => ({ id: item.id, qty: item.qty }))
                    })
                });
                
                const data = await response.json();
                
                if (!response.ok || !data.success) {
                    alert(data.message || 'Terjadi kesalahan saat memproses transaksi.');
                    return;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem saat memproses transaksi.');
                return;
            }

            let subtotal = 0;
            let itemsHtml = '';
            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                itemsHtml += `
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px dashed #ccc;">${item.name}<br><small>${item.qty} x Rp ${item.price.toLocaleString('id-ID')}</small></td>
                        <td style="padding: 8px 0; border-bottom: 1px dashed #ccc; text-align: right;">Rp ${itemTotal.toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });
            const tax = subtotal * 0.10;
            const total = subtotal + tax;

            const receiptHtml = `
                <html>
                <head>
                    <title>Nota Pembelian</title>
                    <style>
                        body { font-family: monospace; width: 300px; margin: 0 auto; color: #333; padding: 20px; }
                        .text-center { text-align: center; }
                        .font-bold { font-weight: bold; }
                        table { width: 100%; border-collapse: collapse; }
                        .divider { border-top: 2px dashed #333; margin: 10px 0; }
                        @media print {
                            body { margin: 0; padding: 0; width: 100%; }
                        }
                    </style>
                </head>
                <body>
                    <div class="text-center">
                        <h2>Eca Culinary</h2>
                        <p>Jl. Contoh No. 123, Kota</p>
                    </div>
                    <div class="divider"></div>
                    <p style="font-size: 14px;">Tanggal: ${new Date().toLocaleString('id-ID')}<br>
                       Pelanggan: ${customerName}</p>
                    <div class="divider"></div>
                    <table style="font-size: 14px;">
                        ${itemsHtml}
                    </table>
                    <table style="margin-top: 10px; font-size: 14px;">
                        <tr>
                            <td>Subtotal</td>
                            <td style="text-align: right;">Rp ${subtotal.toLocaleString('id-ID')}</td>
                        </tr>
                        <tr>
                            <td>Pajak (10%)</td>
                            <td style="text-align: right;">Rp ${tax.toLocaleString('id-ID')}</td>
                        </tr>
                        <tr>
                            <td class="font-bold">Total</td>
                            <td class="font-bold" style="text-align: right;">Rp ${total.toLocaleString('id-ID')}</td>
                        </tr>
                    </table>
                    <div class="divider"></div>
                    <div class="text-center" style="font-size: 14px;">
                        <p>Terima Kasih Atas Kunjungan Anda!</p>
                    </div>
                    <script>
                        window.onload = function() { window.print(); window.onafterprint = function() { window.close(); } }
                    <\/script>
                </body>
                </html>
            `;

            const printWin = window.open('', '', 'width=400,height=600');
            printWin.document.open();
            printWin.document.write(receiptHtml);
            printWin.document.close();

            // Clear cart
            cart = [];
            document.getElementById('customer-name').value = '';
            renderCart();

            // Refresh halaman setelah transaksi sukses untuk update sisa stok
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }
    </script>
</body>
</html>
