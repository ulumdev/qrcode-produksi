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
        <h1>Laporan Sortasi Bahan Baku</h1>
        <p>Periode: {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Semua' }} - {{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Semua' }}</p>
    </div>
    <table class="table-auto w-full border mt-4">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">No Ball</th>
                    <th class="border p-2">Varietas</th>
                    <th class="border p-2">Grade</th>
                    <th class="border p-2">Qty Kotor</th>
                    <th class="border p-2">Qty Bersih</th>
                    <th class="border p-2">Selisih</th>
                    <th class="border p-2">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                @php
                    $selisih = (float) $row->qty / (70 / 100)
                @endphp
                <tr>
                    <td class="border p-2">{{ $row->created_at->format('d-m-Y') }}</td>
                    <td class="border p-2">{{ $row->no_ball ?? '-' }}</td>
                    <td class="border p-2">{{ $row->master_varietas->jenis_varietas }}</td>
                    <td class="border p-2">{{ $row->grade->kode_grade }}</td>
                    <td class="border p-2">{{ number_format($row->qty_awal,1,',','.') }}</td>
                    <td class="border p-2">{{ number_format($row->qty,1,',','.') }}</td>
                    <td class="border p-2">{{ number_format($selisih,1,',','.') }}</td>
                    <td class="border p-2">{{ $row->satuan->nama_satuan }}</td>
                </tr>
                @endforeach
            </tbody>
    </table>
     <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
