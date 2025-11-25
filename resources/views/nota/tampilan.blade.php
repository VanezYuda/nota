<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Belanja Tokeshope</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="receipt-body">

<div class="receipt-container shadow-lg">
    <div class="text-center">

        <img src="{{ asset('image/Indomaret.svg') }}" class="logo" alt="Logo Minimarket Tokeshope">

        <h3 class="shop-name">TOKESHOPE</h3>
        <small class="address-text">
            Jl. Diponegoro No. 5, Sidomukti,<br>
            Kec. Kraksaan, Kab. Probolinggo, Jawa Timur
        </small>

        <div class="divider"></div>

        <div class="text-start">

            <div class="info-row">
                <span class="info-label">Kode Nota:</span>
                <span class="info-value">MJ250121-015</span>
            </div>

            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value">2025-01-21 10:40</span>
            </div>

            <div class="divider my-3"></div>

            <div class="info-row total-amount">
                <span class="info-label">Total Belanja:</span>
                <span class="info-value">Rp 85.000,00</span>
            </div>

            <div class="divider my-3"></div>

            <div class="info-row">
                <span class="info-label">Bayar:</span>
                <span class="info-value">Rp 90.000,00</span>
            </div>

            <div class="info-row change-amount">
                <span class="info-label">Kembalian:</span>
                <span class="info-value">Rp 5.000,00</span>
            </div>

            <div class="info-row">
                <span class="info-label">Metode Pembayaran:</span>
                <span class="info-value">Cash</span>
            </div>

        </div>

        <div class="divider"></div>

        <p class="thank-you-text">Terima Kasih Atas Kunjungan Anda!</p>
        <small class="text-muted">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</small>

    </div>
</div>

</body>
</html>
