<?php

use App\Livewire\ArticleCreate;
use App\Livewire\ArticleEdit;
use App\Livewire\ArticleShow;
use App\Livewire\ArticlesIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', ArticlesIndex::class)->name('articles.index');
Route::get('/articles/create', ArticleCreate::class)->name('articles.create');
Route::get('/articles/{article}/edit', ArticleEdit::class)->name('articles.edit');
Route::get('/articles/{article}', ArticleShow::class)->name('articles.show');
