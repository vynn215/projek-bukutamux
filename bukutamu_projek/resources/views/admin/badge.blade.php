<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Badge {{ $guest->name }}</title>
<style>
  @page { size: 90mm 60mm; margin: 0 }
  *{box-sizing:border-box} body{margin:0;font-family:Arial,Helvetica,sans-serif}
  .b{width:90mm;height:60mm;padding:4mm;display:flex;gap:3mm;border:1px solid #ccc}
  .l{flex:1;min-width:0;display:flex;flex-direction:column} .ev{font-size:8pt;color:#555}
  .nm{font-size:17pt;font-weight:700;line-height:1.1;margin:2mm 0} .in{font-size:9pt} .tag{display:inline-block;background:{{ $brand['color'] }};color:#fff;font-size:8pt;padding:1mm 2mm;border-radius:1mm;margin-top:auto;align-self:flex-start}
  .r{width:28mm;text-align:center} .r img{width:100%;border-radius:1mm} .meta{font-size:7pt;color:#444;margin-top:1mm}
  @media print{.b{border:none}}
</style></head><body>
<div class="b">
  <div class="l"><div class="ev">{{ $guest->event->name }}</div><div class="nm">{{ $guest->name }}</div>
    <div class="in">{{ $guest->institution }}</div>
    @if($guest->host_name)<div class="in">Bertemu: {{ $guest->host_name }}</div>@endif
    <div class="meta">Masuk: {{ ($guest->checked_in_at ?? now())->format('d/m/Y H:i') }}</div>
    <div class="tag">{{ $guest->category==='vip' ? 'VIP' : 'TAMU' }}</div></div>
  <div class="r">@if($guest->selfie_url)<img src="{{ $guest->selfie_url }}"><br>@endif{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->generate($guest->code) !!}<div class="meta">{{ $guest->code }}</div></div>
</div>
@if($print)<script>addEventListener('load',()=>setTimeout(()=>print(),400))</script>@endif
</body></html>
