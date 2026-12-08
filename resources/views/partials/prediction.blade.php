<span class="badge">{{ $reg->predicted_diagnosis ?? '—' }}</span>@if ($reg->confidence !== null)<span class="pct">{{ round($reg->confidence) }}%</span>@endif
