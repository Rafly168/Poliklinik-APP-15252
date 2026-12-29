<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:5px;text-align:left}th{background:#eee}</style></head><body>
    <h2>{{ $judul }} - Poliklinik</h2>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        <thead><tr>@foreach($kolom as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
        <tbody>
            @foreach($baris as $row)
            <tr>@foreach($row as $sel)<td>{{ $sel }}</td>@endforeach</tr>
            @endforeach
        </tbody>
    </table>
</body></html>
