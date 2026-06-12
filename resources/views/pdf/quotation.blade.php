<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Penawaran Harga - RFQ #{{ $rfq->id }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333333;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .header-logo {
            font-size: 20px;
            font-weight: bold;
            color: #004B87;
        }
        .header-address {
            text-align: right;
            font-size: 10px;
            color: #666666;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            width: 120px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #004B87;
            color: #ffffff;
            font-weight: bold;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        .items-table td {
            padding: 8px;
            border-bottom: 1px solid #dddddd;
            font-size: 11px;
        }
        .text-right {
            text-align: right;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .summary-table td {
            padding: 5px 8px;
        }
        .summary-label {
            font-weight: bold;
            text-align: right;
        }
        .summary-value {
            text-align: right;
            font-weight: bold;
            width: 150px;
        }
        .grand-total {
            background-color: #f8f9fa;
            font-size: 13px;
            color: #004B87;
            border-top: 2px solid #004B87;
            border-bottom: 2px solid #004B87;
        }
        .footer {
            margin-top: 50px;
            font-size: 10px;
            color: #777777;
            text-align: center;
            border-top: 1px solid #eeeeee;
            padding-top: 10px;
        }
        .signature-section {
            margin-top: 40px;
            width: 100%;
        }
        .signature-box {
            width: 200px;
            text-align: center;
            float: right;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <div class="header-logo">CV GRIYA ALAM MULIA</div>
                <div style="font-size: 10px; color: #555;">Precision Manufacturing & Dies Services</div>
            </td>
            <td class="header-address">
                Kawasan Industri Cileungsi, Blok D No. 12B<br>
                Bogor, Jawa Barat, Indonesia<br>
                Email: info@griyaalammulia.co.id | Telp: +62 21-8240-XXXX
            </td>
        </tr>
    </table>

    <hr style="border: none; border-top: 2px solid #004B87; margin-top: -15px; margin-bottom: 20px;">

    <!-- Title -->
    <div class="title">SURAT PENAWARAN HARGA (QUOTATION)</div>

    <!-- Meta Information -->
    <table class="meta-table">
        <tr>
            <td style="width: 50%;">
                <table>
                    <tr>
                        <td class="meta-label">Nomor RFQ</td>
                        <td>: #RFQ-{{ $rfq->id }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tanggal Terbit</td>
                        <td>: {{ $rfq->updated_at->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Batas Pengiriman</td>
                        <td>: {{ \Carbon\Carbon::parse($rfq->desired_delivery_date)->format('d F Y') }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%;">
                <table>
                    <tr>
                        <td class="meta-label">Tujuan Klien</td>
                        <td>: {{ $rfq->user->name }}</td>
                    </tr>
                    @if($rfq->user->company_name)
                    <tr>
                        <td class="meta-label">Perusahaan</td>
                        <td>: {{ $rfq->user->company_name }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">NPWP</td>
                        <td>: {{ $rfq->user->company_npwp }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="meta-label">Kontak / HP</td>
                        <td>: {{ $rfq->user->phone_number }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Items -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Nama Komponen & Proses</th>
                <th style="width: 25%;">Spesifikasi Material</th>
                <th style="width: 15%;">Ukuran (LxWxH mm)</th>
                <th style="width: 8%; text-align: center;">Qty</th>
                <th style="width: 12%; text-align: right;">Unit (Rp)</th>
                <th style="width: 15%; text-align: right;">Subtotal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rfq->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->component_name }}</strong>
                        <div style="font-size: 9px; color: #666; margin-top: 2px;">
                            Proses: {{ $item->manufacturing_process }}<br>
                            Toleransi: {{ $item->tolerance_level }}
                        </div>
                    </td>
                    <td>{{ $item->material_type }}</td>
                    <td>{{ $item->dimension_length }} x {{ $item->dimension_width }} x {{ $item->dimension_height }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price_per_pcs) }}</td>
                    <td class="text-right">{{ number_format($item->price_per_pcs * $item->quantity) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Price Summary -->
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 45%; vertical-align: top; font-size: 10px; color: #666; padding-right: 20px;">
                <strong>Catatan Pembayaran & Pengiriman:</strong>
                <ul>
                    <li>Harga di atas belum termasuk PPN 11%.</li>
                    <li>Termin Pembayaran: 
                        <strong>
                            {{ $rfq->user->user_type === 'perusahaan' && $rfq->user->verification_status === 'verified' ? 'Net 30 Hari setelah PO disetujui' : 'Transfer Manual Lunas / DP 50%' }}
                        </strong>
                    </li>
                    <li>Surat penawaran ini berlaku selama 30 hari sejak tanggal diterbitkan.</li>
                </ul>
            </td>
            <td style="width: 55%; vertical-align: top;">
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">Biaya Setup & Cetakan (Setup/Molding Fee):</td>
                        <td class="summary-value">Rp {{ number_format($rfq->setup_molding_fee) }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">Total Harga Komponen:</td>
                        <td class="summary-value">Rp {{ number_format($rfq->total_components_price) }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">Biaya Pengiriman:</td>
                        <td class="summary-value">Rp {{ number_format($rfq->shipping_fee) }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td class="summary-label" style="padding: 8px;">TOTAL PENAWARAN (GRAND TOTAL):</td>
                        <td class="summary-value" style="padding: 8px;">Rp {{ number_format($rfq->grand_total_price) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p>Disetujui Oleh,</p>
            <p><strong>CV Griya Alam Mulia</strong></p>
            <div class="signature-space"></div>
            <p style="text-decoration: underline;"><strong>Ir. Hermawan S.</strong></p>
            <p style="font-size: 9px; color: #666; margin-top: -10px;">Direktur Manufaktur</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        Terima kasih atas kepercayaan Anda mempercayakan manufaktur presisi kepada CV Griya Alam Mulia.
    </div>

</body>
</html>
