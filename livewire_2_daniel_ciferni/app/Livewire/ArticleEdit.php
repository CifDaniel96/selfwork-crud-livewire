<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleEdit extends Component
{
    use WithFileUploads;

    public Article $article;
    public $title = '';
    public $content = '';
    public $image;
    public $oldImage = null;

    public function mount(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->content = $article->content;
        $this->oldImage = $article->image;
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function update()
    {
        $validated = $this->validate();

        if ($this->image) {
            if ($this->oldImage) {
                Storage::disk('public')->delete($this->oldImage);
            }

            $validated['image'] = $this->image->store('articles', 'public');
        } else {
            $validated['image'] = $this->oldImage;
        }

        $this->article->update($validated);

        session()->flash('success', 'Articolo aggiornato con successo.');

        return redirect()->route('articles.index');
    }

    public function render()
    {
        return view('livewire.article-edit')
            ->layout('components.layouts.app');
    }
}
