<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ArticlesIndex extends Component
{
    public function delete($id)
    {
        $article = Article::findOrFail($id);

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        session()->flash('success', 'Articolo eliminato con successo.');
    }
    public function render()
    {
        $articles = Article::latest()->get();

        return view('livewire.articles-index', compact('articles'))
            ->layout('components.layouts.app');
}
}