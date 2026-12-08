@if ($reg->isOnline())
    <span class="badge badge-online">Online</span>
    @unless ($reg->isVerified())<span class="badge badge-wait">Belum dikonfirmasi</span>@endunless
@endif
