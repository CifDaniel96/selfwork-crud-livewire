<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1">Modifica articolo</h1>
            <p class="text-muted mb-0">Aggiorna titolo, contenuto o immagine dell’articolo.</p>
        </div>
        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Torna indietro</a>
    </div>

    <div class="card shadow-sm p-4">
        <form wire:submit.prevent="update">
            <div class="mb-3">
                <label class="form-label">Titolo articolo</label>
                <input type="text" wire:model="title" class="form-control">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Contenuto</label>
                <textarea wire:model="content" class="form-control" rows="6"></textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nuova immagine</label>
                <input type="file" wire:model="image" class="form-control">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            @if ($image)
                <div class="mb-3">
                    <p class="mb-2">Nuova anteprima:</p>
                    <img src="{{ $image->temporaryUrl() }}" width="250" class="rounded shadow-sm">
                </div>
            @elseif ($oldImage)
                <div class="mb-3">
                    <p class="mb-2">Immagine attuale:</p>
                    <img src="{{ asset('storage/' . $oldImage) }}" width="250" class="rounded shadow-sm">
                </div>
            @endif

            <button type="submit" class="btn btn-warning">Aggiorna articolo</button>
        </form>
    </div>
</div>