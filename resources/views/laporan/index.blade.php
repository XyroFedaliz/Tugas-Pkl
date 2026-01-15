<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Tahunan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border: 1px solid #dee2e6; 
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #ffffff; 
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
        }

        .card-header h4 {
            margin: 0;
            font-size: 1.25rem;
            color: #333;
        }

        .table-custom {
            font-size: 12px;
            margin-bottom: 0;
        }

        .table-dark th {
            background-color: #212529 !important;
            color: white !important;
            text-align: center !important; /* Header tetap Rata Tengah */
            vertical-align: middle !important;
            padding: 10px 5px;
        }

        .bg-category td {
            background-color: #e2e3e5 !important;
            font-weight: bold;
            text-align: left;
            padding-left: 15px;
            color: #000;
        }

        .table-custom td {
            text-align: left; 
            vertical-align: middle;
            padding: 8px 10px;
        }
        
        .table-custom tfoot th {
            text-align: left !important; 
            padding-left: 10px;
        }

        .form-control-custom {
            height: 38px;
            font-size: 16px;
        }
    </style>
</head>

<body class="p-4">
    
    <div class="card">
        <div class="card-header">
            <h4>Laporan Penjualan Tahunan</h4>
        </div>

        <div class="card-body">
            
            <form action="{{ url('/') }}" method="GET" class="d-flex gap-2 mb-4">
                <input type="number" name="tahun" class="form-control form-control-custom" style="width: 200px;" placeholder="2021" value="{{ $tahun ?? '' }}" required>
                <button type="submit" class="btn btn-primary px-4">Tampilkan</button>
                <a href="{{ url('/download-db') }}" class="btn btn-success px-3">Download Database</a>
            </form>

            @if ($tahun)
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-custom">
                        <thead class="table-dark">
                            <tr>
                                <th rowspan="2" style="width:200px;">Menu</th>
                                <th colspan="12">Periode Pada {{ $tahun }}</th>
                                <th rowspan="2" style="width:100px;">Total</th>
                            </tr>
                            <tr>
                                @foreach (range(1, 12) as $b)
                                    <th>{{ DateTime::createFromFormat('!m', $b)->format('M') }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $currentKategori = null;
                                $grandTotalPerBulan = array_fill(1, 12, 0);
                                $grandTotalAll = 0;
                            @endphp

                            @foreach ($menus as $menu)
                                {{-- KATEGORI --}}
                                @if ($currentKategori != $menu->kategori)
                                    <tr class="bg-category">
                                        <td colspan="14">
                                            {{ ucfirst($menu->kategori) }}
                                        </td>
                                    </tr>
                                    @php $currentKategori = $menu->kategori; @endphp
                                @endif

                                <tr>
                                    <td class="ps-3">{{ $menu->nama }}</td>

                                    @php $totalPerBaris = 0; @endphp

                                    @foreach (range(1, 12) as $b)
                                        @php
                                            $val = $transaksi[$menu->id][$b] ?? 0;
                                            $totalPerBaris += $val;
                                            $grandTotalPerBulan[$b] += $val;
                                        @endphp
                                        <td>{{ $val > 0 ? number_format($val) : '0' }}</td>
                                    @endforeach

                                    <td class="fw-bold">{{ number_format($totalPerBaris) }}</td>
                                    @php $grandTotalAll += $totalPerBaris; @endphp
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="table-dark">
                            <tr>
                                <th class="ps-3">Grand Total</th>
                                @foreach (range(1, 12) as $b)
                                    <th>{{ number_format($grandTotalPerBulan[$b]) }}</th>
                                @endforeach
                                <th>{{ number_format($grandTotalAll) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif

        </div>
    </div>

</body>
</html>