<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1">Crea articolo</h1>
            <p class="text-muted mb-0">Inserisci una nuova notizia o approfondimento su una squadra europea.</p>
        </div>
        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Torna indietro</a>
    </div>

    <div class="card shadow-sm p-4">
        <form wire:submit.prevent="store">
            <div class="mb-3">
                <label class="form-label">Titolo articolo</label>
                <input type="text" wire:model="title" class="form-control" placeholder="Es. Real Madrid: nuova era a centrocampo">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Contenuto</label>
                <textarea wire:model="content" class="form-control" rows="6" placeholder="Scrivi il contenuto dell’articolo..."></textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Immagine della squadra o dell’articolo</label>
                <input type="file" wire:model="image" class="form-control">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            @if ($image)
                <div class="mb-3">
                    <p class="mb-2">Anteprima immagine:</p>
                    <img src="{{ $image->temporaryUrl() }}" width="250" class="rounded shadow-sm">
                </div>
            @endif

            <button type="submit" class="btn btn-primary">Salva articolo</button>
        </form>
    </div>
</div>