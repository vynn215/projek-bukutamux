<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:8px} h2{margin:0 0 6px}
table{width:100%;border-collapse:collapse} th,td{border:1px solid #999;padding:3px;text-align:left;vertical-align:top} th{background:#eee}
</style></head><body>
<h2>Rekap Kunjungan Tamu</h2><p>Dicetak {{ now()->format('d/m/Y H:i') }} · {{ $guests->count() }} data</p>
<table><thead><tr>@foreach(\App\Exports\GuestsExport::columns() as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
<tbody>@foreach($guests as $g)<tr>@foreach(\App\Exports\GuestsExport::row($g) as $c)<td>{{ $c }}</td>@endforeach</tr>@endforeach</tbody></table>
</body></html>
