<?php

namespace App\Livewire;

use App\Models\Gallery;
use Livewire\Component;

class GalleryIndex extends Component
{
    public string $selectedCategory = 'all';

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $category;
    }

    public function render()
    {
        $categories = Gallery::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $items = Gallery::active()
            ->when($this->selectedCategory !== 'all', fn ($q) => $q->where('category', $this->selectedCategory))
            ->ordered()
            ->get();

        return view('livewire.gallery-index', [
            'categories' => $categories,
            'items' => $items,
        ])->layout('components.layouts.app', [
            'title' => 'Galeri Dokumentasi Pelanggan',
            'metaDescription' => 'Dokumentasi serah terima unit, perjalanan wisata, tamu VIP, dan testimoni pelanggan setia Motive.id Sewa Mobil.',
        ]);
    }
}
