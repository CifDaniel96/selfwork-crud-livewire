<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-dark mb-2">Top Club Europeo</span>
            <h1 class="fw-bold mb-2" style="max-width: 800px;">{{ $article->title }}</h1>
            <p class="text-muted mb-0">Approfondimento completo sul club</p>
        </div>

        <div class="d-flex gap-2 justify-content-center align-items-center">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary ">Torna agli articoli</a>
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning ">Modifica</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        @if ($article->image)
            <img 
                src="{{ asset('storage/' . $article->image) }}" 
                class="card-img-top"
                style="height: 220px; object-fit: contain; background-color: #f8f9fa;"
            >
        @endif

        <div class="card-body p-4">
            <p class="mb-0" style="line-height: 1.8; font-size: 1.05rem;">
                {{ $article->content }}
            </p>
        </div>
    </div>
</div>