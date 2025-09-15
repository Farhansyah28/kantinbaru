<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan Kantin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 10px 0;
            text-transform: uppercase;
        }
        
        .header .period {
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .header .month {
            font-size: 12px;
            color: #666;
            margin: 5px 0;
        }
        
        .financial-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 12px;
            text-align: left;
            margin: 10px 0 5px 0;
        }
        
        .financial-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }
        
        .financial-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .financial-table .label {
            width: 60%;
        }
        
        .financial-table .colon {
            width: 5%;
            text-align: center;
        }
        
        .financial-table .amount {
            width: 35%;
            text-align: right;
            font-weight: normal;
        }
        
        .financial-table .amount.bold {
            font-weight: bold !important;
        }
        
        .financial-table .subtotal {
            border-top: 1px solid #000;
            font-weight: bold;
            padding-top: 5px;
        }
        
        .financial-table .total {
            font-weight: bold;
            text-align: left;
            font-size: 12px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        
        
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .font-bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Laporan Bulanan <?php echo strtoupper($kantin_name); ?> Daar El Manshur</h1>
        <div class="period">per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></div>
        <div class="month">Bulan <?php echo date('F Y', strtotime($tanggal_awal)); ?></div>
    </div>

    <!-- Financial Summary -->
    <div class="financial-section">
        <!-- KANTIN Section -->
        <div class="section-title">KANTIN</div>
        <table class="financial-table">
            <tr>
                <td class="label">Penjualan bersih kantin</td>
                <td class="colon">:</td>
                <td class="amount">Rp <?php echo number_format($laba_keuangan->laba_kantin->penjualan_bersih ?? 0); ?></td>
            </tr>
            <tr>
                <td class="label">Dikurangi :</td>
                <td class="colon"></td>
                <td class="amount"></td>
            </tr>
            <tr>
                <td class="label">Harga Pokok kantin</td>
                <td class="colon">:</td>
                <td class="amount">Rp <?php echo number_format($laba_keuangan->laba_kantin->harga_pokok ?? 0); ?></td>
            </tr>
            <tr class="subtotal">
                <td class="label">Laba Bersih</td>
                <td class="colon">:</td>
                <td class="amount"><strong>Rp <?php echo number_format($laba_keuangan->laba_kantin->laba_bersih ?? 0); ?></strong></td>
            </tr>
        </table>
        
        <!-- Spacer between KANTIN and KONSINYASI -->
        <div style="height: 15px;"></div>
        
        <!-- KONSINYASI Section -->
        <div class="section-title">KONSINYASI</div>
        <table class="financial-table">
            <tr>
                <td class="label">Penjualan Bersih Konsinyasi</td>
                <td class="colon">:</td>
                <td class="amount">Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->penjualan_bersih ?? 0); ?></td>
            </tr>
            <tr>
                <td class="label">Dikurangi :</td>
                <td class="colon"></td>
                <td class="amount"></td>
            </tr>
            <tr>
                <td class="label">Pembayaran ke Konsinyee</td>
                <td class="colon">:</td>
                <td class="amount">Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->pembayaran_konsinyee ?? 0); ?></td>
            </tr>
            <tr class="subtotal">
                <td class="label">Laba Bersih Konsinyasi</td>
                <td class="colon">:</td>
                <td class="amount"><strong>Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->laba_bersih ?? 0); ?></strong></td>
            </tr>
        </table>
        
        <!-- Spacer between KONSINYASI and Total -->
        <div style="height: 15px;"></div>
        
        <!-- Total Section -->
        <table class="financial-table">
            <tr class="total">
                <td class="label">Lab. per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></td>
                <td class="colon">:</td>
                <td class="amount"><strong>Rp <?php echo number_format($laba_keuangan->total_laba ?? 0); ?></strong></td>
            </tr>
        </table>
    </div>

    <!-- Approval Section -->
    <div style="margin-top: 50px;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <!-- Row 1: Role Headers -->
            <tr>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; width: 33.33%; font-weight: bold; font-size: 12px;">Dibuat oleh</td>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; width: 33.33%; font-weight: bold; font-size: 12px;">Diperiksa oleh</td>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; width: 33.33%; font-weight: bold; font-size: 12px;">Disetujui oleh</td>
            </tr>
            
            <!-- Row 2: Departments -->
            <tr>
                <td style="border: 1px solid #000; padding: 10px 8px; text-align: center; vertical-align: middle; font-size: 11px;">Bagian Kantin</td>
                <td style="border: 1px solid #000; padding: 10px 8px; text-align: center; vertical-align: middle; font-size: 11px;">Bagian Keuangan</td>
                <td style="border: 1px solid #000; padding: 10px 8px; text-align: center; vertical-align: middle; font-size: 11px;">Sumber Daya Insani</td>
            </tr>
            
            <!-- Row 3: Signature Space -->
            <tr>
                <td style="border: 1px solid #000; height: 100px; vertical-align: top; padding: 20px 15px;"></td>
                <td style="border: 1px solid #000; height: 100px; vertical-align: top; padding: 20px 15px;"></td>
                <td style="border: 1px solid #000; height: 100px; vertical-align: top; padding: 20px 15px;"></td>
            </tr>
            
            <!-- Row 4: Names -->
            <tr>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; font-size: 11px; font-weight: bold;"><?php echo $signature_data['kantin_name']; ?></td>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; font-size: 11px; font-weight: bold;"><?php echo $signature_data['keuangan_name']; ?></td>
                <td style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; font-size: 11px; font-weight: bold;"><?php echo $signature_data['sdi_name']; ?></td>
            </tr>
            
            <!-- Row 5: Date -->
            <tr>
                <td colspan="3" style="border: 1px solid #000; padding: 12px 8px; text-align: center; vertical-align: middle; font-size: 11px;">
                    Tanggal: <?php echo date('d/m/Y'); ?>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
