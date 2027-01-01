{{-- Pindah halaman pada daftar yang panjang --}}
@if($paginator->hasPages())
<nav class="hal" aria-label="Halaman">
    <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</span>
    <div>
        @unless($paginator->onFirstPage())<a class="tmb" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endunless
        @if($paginator->hasMorePages())<a class="tmb" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@endif
    </div>
</nav>
@endif
