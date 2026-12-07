<?php

namespace App\Livewire;

use App\Models\BlogPost;
use Livewire\Component;

class BlogShow extends Component
{
    public BlogPost $post;

    public function mount(string $slug): void
    {
        $this->post = BlogPost::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $sessionKey = 'blog_viewed_' . $this->post->id;
        if (! session()->has($sessionKey)) {
            $this->post->increment('views_count');
            session([$sessionKey => true]);
        }
    }

    public function render()
    {
        $relatedPosts = BlogPost::with(['category'])
            ->published()
            ->where('id', '!=', $this->post->id)
            ->orderByRaw('CASE WHEN blog_category_id = ? THEN 0 ELSE 1 END', [$this->post->blog_category_id])
            ->latest('published_at')
            ->limit(3)
            ->get();

        $description = $this->post->meta_description
            ?: ($this->post->excerpt ?: str(strip_tags($this->post->content))->limit(155)->toString());

        return view('livewire.blog-show', [
            'relatedPosts' => $relatedPosts,
        ])->layout('components.layouts.app', [
            'title' => $this->post->meta_title ?: $this->post->title,
            'metaDescription' => $description,
            'metaKeywords' => $this->post->meta_keywords,
            'ogImage' => $this->post->thumbnail ? asset('storage/' . $this->post->thumbnail) : null,
        ]);
    }
}
