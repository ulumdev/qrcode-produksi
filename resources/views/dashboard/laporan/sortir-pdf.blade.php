<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Sortasi Bahan Baku - {{ date('d-m-Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .group-title {
            background-color: #ddd;
            font-weight: bold;
        }
        .subtotal {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .total {
            background-color: #d9edf7;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: middle; border: none;">
                <img src="{{ public_path('image/Logo-dnt-new.webp') }}" alt="Logo"
                     style="height: 90px; width: auto; display: block; margin: 0 auto; object-fit: contain;">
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
        <p>Periode:
            {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Semua' }}
            -
            {{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Semua' }}
        </p>
    </div>

    @php
        $lastKelompok = null;
        $subtotalByGrade = [];
        $subtotalBySatuan = [];
    @endphp

    <table width="100%" border="1" cellspacing="0" cellpadding="4">
        <tr>
            <th>No Ball</th>
            <th>Kelompok</th>
            <th>Varietas</th>
            <th>Grade</th>
            <th>Qty</th>
            <th>Satuan</th>
            <th>Tanggal</th>
        </tr>

        @foreach($data as $row)

            {{-- Ganti kelompok --}}
            @if ($lastKelompok !== ($row->master_varietas->kelompok->nama ?? 'Tanpa Kelompok'))

                {{-- Jika bukan kelompok pertama → tampilkan subtotal sebelumnya --}}
                @if ($lastKelompok !== null)

                    {{-- SUBTOTAL PER GRADE --}}
                    @foreach ($subtotalByGrade as $grade => $subtotal)
                        <tr class="subtotal">
                            <td colspan="4" class="text-right"><strong>{{ $grade }}</strong></td>
                            <td class="text-right"><strong>{{ number_format($subtotal, 1, ',', '.') }}</strong></td>
                            <td colspan="2"></td>
                        </tr>
                    @endforeach

                    {{-- SUBTOTAL PER SATUAN --}}
                    @foreach ($subtotalBySatuan as $sat => $qtySat)
                        <tr class="subtotal">
                            <td colspan="4" class="text-right">
                                <strong>Total {{ $sat }}</strong>
                            </td>
                            <td class="text-right">
                                <strong>{{ number_format($qtySat, 1, ',', '.') }}</strong>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    @endforeach

                    {{-- TOTAL BESAR --}}
                    <tr class="total">
                        <td colspan="4" class="text-right"><strong>TOTAL</strong></td>
                        <td class="text-right">
                            <strong>{{ number_format(array_sum($subtotalByGrade), 1, ',', '.') }}</strong>
                        </td>
                        <td colspan="2"></td>
                    </tr>

                @endif
                {{-- HEADER KELOMPOK --}}
                <tr>
                    <td colspan="7" class="text-center" style="font-weight:bold; background:#f2f2f2;">
                        {{ strtoupper($row->master_varietas->kelompok->nama ?? 'Tanpa Kelompok') }}
                    </td>
                </tr>


                {{-- reset subtotal --}}
                @php
                    $subtotalByGrade = [];
                    $subtotalBySatuan = [];
                    $lastKelompok = $row->master_varietas->kelompok->nama ?? 'Tanpa Kelompok';
                @endphp

            @endif

            {{-- BARIS DATA --}}
            <tr>
                <td>{{ $row->no_ball ?? '-' }}</td>
                <td>{{ $row->master_varietas->kelompok->nama ?? '-' }}</td>
                <td>{{ $row->master_varietas->jenis_varietas ?? '-' }}</td>
                <td>{{ $row->grade->kode_grade ?? '-' }}</td>
                <td class="text-right">{{ number_format($row->qty, 1, ',', '.') }}</td>
                <td>{{ $row->satuan->nama_satuan ?? '-' }}</td>
                <td>{{ $row->created_at?->format('d-m-Y') ?? '-' }}</td>
            </tr>

            @php
                // Update subtotal per grade
                $grade = $row->grade->kode_grade ?? '-';
                $subtotalByGrade[$grade] = ($subtotalByGrade[$grade] ?? 0) + $row->qty;

                // Update subtotal per satuan
                $sat = $row->satuan->nama_satuan ?? '-';
                $subtotalBySatuan[$sat] = ($subtotalBySatuan[$sat] ?? 0) + $row->qty;
            @endphp

        @endforeach


        {{-- SUBTOTAL TERAKHIR --}}
        @if (!empty($subtotalByGrade))

            {{-- Grade --}}
            @foreach ($subtotalByGrade as $grade => $subtotal)
                <tr class="subtotal">
                    <td colspan="4" class="text-right"><strong>{{ $grade }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($subtotal, 1, ',', '.') }}</strong></td>
                    <td colspan="2"></td>
                </tr>
            @endforeach

            {{-- Satuan --}}
            @foreach ($subtotalBySatuan as $sat => $qtySat)
                <tr class="subtotal">
                    <td colspan="4" class="text-right">
                        <strong>Total {{ $sat }}</strong>
                    </td>
                    <td class="text-right">
                        <strong>{{ number_format($qtySat, 1, ',', '.') }}</strong>
                    </td>
                    <td colspan="2"></td>
                </tr>
            @endforeach

            {{-- TOTAL BESAR --}}
            <tr class="total">
                <td colspan="4" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right">
                    <strong>{{ number_format(array_sum($subtotalByGrade), 1, ',', '.') }}</strong>
                </td>
                <td colspan="2"></td>
            </tr>

        @endif

    </table>




    <div class="footer" style="margin-top: 30px; text-align: right; font-size: 11px; color: #666;">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>

</body>
</html>
