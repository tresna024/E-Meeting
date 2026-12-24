<nav class="table-pagination" role="navigation" aria-label="Navigasi halaman tabel">
    <div class="table-pagination-controls">
        @foreach (range(1, max(1, $paginator->lastPage())) as $page)
            @if ($page === $paginator->currentPage())
                <span class="is-current" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif
        @endforeach
    </div>
</nav>
