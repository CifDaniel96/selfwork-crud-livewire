<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleCreate extends Component
{
    use WithFileUploads;

    public $title = '';
    public $content = '';
    public $image;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function store()
    {
        $validated = $this->validate();

        if ($this->image) {
            $validated['image'] = $this->image->store('articles', 'public');
        }

        Article::create($validated);

        session()->flash('success', 'Articolo creato con successo.');

        return redirect()->route('articles.index');
    }

    public function render()
    {
        return view('livewire.article-create')
            ->layout('components.layouts.app');
    }
}