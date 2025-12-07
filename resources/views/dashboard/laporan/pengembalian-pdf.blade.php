<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stock - {{ date('d-m-Y') }}</title>
    <style>
          .kop-surat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .kop-left img {
            height: 60px;
        }
        .kop-left-text {
            font-weight: bold;
            font-size: 14px;
            line-height: 1.2;
        }
        .kop-left-text span {
            display: block;
        }
        .kop-right {
            text-align: right;
            font-size: 11px;
            line-height: 1.4;
        }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        .info { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
     <!-- KOP SURAT -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: middle; border: none;">
                <img
                    src="{{ public_path('image/Logo-dnt-new.webp') }}"
                    alt="Logo"
                    style="height: 90px; width: auto; display: block; margin: 0 auto; object-fit: contain;"
                >
            </td>
            <td style="width: 50%; text-align: right; vertical-align: middle; border: none;">
                <strong>Cigar Factory</strong><br>
                Dusun Krajan, Desa Karanganyar,<br>
                Kecamatan Ambulu, Jember
            </td>
        </tr>
    </table>
    <hr>
    <div class="header">
        <h1>Laporan Pengembalian Bahan Baku</h1>
        <p>Periode: {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Semua' }} - {{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Semua' }}</p>
    </div>
    <table border="1" cellspacing="0" cellpadding="5" width="100%">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No Ball</th>
                <th>Varietas</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->created_at->format('d-m-Y') }}</td>
                <td>{{ $row->source->no_ball ?? '-' }}</td>
                <td class="border p-2">{{ $row->source->master_varietas->jenis_varietas ?? '-' }}</td>
                <td>{{ number_format($row->qty,1,',','.') }}</td>
                <td>{{ $row->source->satuan->nama_satuan ?? '-' }}</td>
                <td>{{ $row->note }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
