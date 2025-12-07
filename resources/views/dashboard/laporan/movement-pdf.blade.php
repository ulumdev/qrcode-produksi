<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stock - {{ date('d-m-Y') }}</title>
    <style>
        .kop-surat {
            display: table;
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
        }
        .kop-left, .kop-right {
            display: table-cell;
            vertical-align: middle;
        }
        .kop-right {
            text-align: right;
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
        <h1>LAPORAN STOCK</h1>
        <p>Periode: {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Semua' }} - {{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Semua' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Varietas</th>
                <th>Grade</th>
                <th class="text-right">Total Stock</th>
                <th class="text-right">IN</th>
                <th class="text-right">OUT</th>
                <th class="text-right">Return IN</th>
                <th class="text-right">Return OUT</th>
                <th class="text-right">Sisa Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->master_varietas->nama_varietas ?? $row->varietas }}</td>
                <td>{{ $row->grade->nama_grade ?? '-' }}</td>
                <td class="text-right">{{ number_format($row->total_stock, 1, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->in, 1, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->out, 1, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->return_in, 1, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->return_out, 1, ',', '.') }}</td>
                <td class="text-right">{{ number_format($row->sisa_stock, 1, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
