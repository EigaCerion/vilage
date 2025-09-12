<?php

namespace App\Livewire;

use App\Models\PpidDocument;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class PpidPage extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public function render()
    {
        $documents = PpidDocument::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->category, function ($query) {
                $query->where('category', $this->category);
            })
            ->latest('published_at')
            ->paginate(10);

        // Daftar Kategori untuk filter dropdown
        $categories = [
            'Informasi Berkala',
            'Informasi Setiap Saat',
            'Informasi Serta Merta',
        ];

        return view('livewire.ppid-page', [
            'documents' => $documents,
            'categories' => $categories,
        ]);
    }
}
