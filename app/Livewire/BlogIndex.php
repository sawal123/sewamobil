<?php

namespace App\Livewire;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Livewire\Component;
use Livewire\WithPagination;

class BlogIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $selectedCategory = 'all';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $slug): void
    {
        $this->selectedCategory = $slug;
        $this->resetPage();
    }

    public function render()
    {
        $categories = BlogCategory::withCount(['posts' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $baseQuery = BlogPost::query()
            ->with(['category', 'author'])
            ->published()
            ->when($this->selectedCategory !== 'all', function ($q) {
                $q->whereHas('category', fn ($cat) => $cat->where('slug', $this->selectedCategory));
            })
            ->when(filled($this->search), function ($q) {
                $q->where(function ($sub) {
                    $sub->where('title', 'like', "%{$this->search}%")
                        ->orWhere('excerpt', 'like', "%{$this->search}%")
                        ->orWhere('content', 'like', "%{$this->search}%");
                });
            })
            ->latest('published_at');

        $featuredPost = null;
        if ($this->selectedCategory === 'all' && blank($this->search) && $this->getPage() === 1) {
            $featuredPost = (clone $baseQuery)->first();
        }

        $posts = $baseQuery
            ->when($featuredPost, fn ($q) => $q->where('id', '!=', $featuredPost->id))
            ->paginate(9);

        return view('livewire.blog-index', [
            'categories' => $categories,
            'featuredPost' => $featuredPost,
            'posts' => $posts,
        ])->layout('components.layouts.app', [
            'title' => 'Blog & Tips Perjalanan Rental Mobil',
            'metaDescription' => 'Baca artikel panduan sewa mobil lepas kunci, tips perjalanan wisata, review armada terbaru, dan promo menarik dari Motive.id.',
        ]);
    }
}
