<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">EuroClub Livewire</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Nuovo articolo</a>
    </div>

    <p class="text-muted mb-4">
        Notizie, analisi e curiosità sulle grandi squadre del calcio europeo.
    </p>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse ($articles as $article)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" style="height: 220px; object-fit: cover;" alt="{{ $article->title }}">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit($article->content, 120) }}</p>

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">Modifica</a>
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-primary btn-sm">Leggi</a>
                          <button
                            wire:click="delete({{ $article->id }})"
                            wire:confirm="Sei sicuro di voler eliminare questo articolo?"
                            class="btn btn-danger btn-sm"
                        >
                            Elimina
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Nessun articolo presente.</p>
        @endforelse
    </div>
</div>