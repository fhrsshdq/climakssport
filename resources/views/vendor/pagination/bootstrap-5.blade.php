@if ($paginator->hasPages())
    <nav class="pagination-wrapper-card d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 w-100" aria-label="Navigasi Halaman">
        <!-- Informasi Status Data (Showing X to Y of Z) -->
        <div class="pagination-meta-text d-flex align-items-center gap-2">
            <span class="badge bg-light text-secondary border px-2 py-1 rounded-3" style="font-size: 0.78rem;">
                <i class="bi bi-layers-half text-danger me-1"></i> Data
            </span>
            <span class="text-secondary small">
                Menampilkan <strong class="text-dark">{{ $paginator->firstItem() }}</strong> &ndash; <strong class="text-dark">{{ $paginator->lastItem() }}</strong> dari <strong class="text-dark">{{ $paginator->total() }}</strong> hasil
            </span>
        </div>

        <!-- Tombol Pagination -->
        <div>
            <ul class="pagination mb-0">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="Halaman Sebelumnya">
                        <span class="page-link" aria-hidden="true" title="Halaman Sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman Sebelumnya" title="Halaman Sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link border-0 bg-transparent text-muted px-2">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman Selanjutnya" title="Halaman Selanjutnya">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="Halaman Selanjutnya">
                        <span class="page-link" aria-hidden="true" title="Halaman Selanjutnya">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
