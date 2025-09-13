<?php

namespace App\Livewire;

use App\Models\PpidDocument;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class PublicPpidPage extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    // Reset halaman setiap kali filter/search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $documents = PpidDocument::query()
            ->when($this->search, fn($q) =>
                $q->where(function ($query) {
                    $query->where('title', 'like', '%' . $this->search . '%')
                          ->orWhere('description', 'like', '%' . $this->search . '%');
                })
            )
            ->when($this->category, fn($q) => $q->where('category', $this->category))
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        $categories = [
            'Informasi Berkala',
            'Informasi Setiap Saat',
            'Informasi Serta Merta',
        ];

        return view('livewire.public-ppid-page', compact('documents', 'categories'))
            ->layout('layouts.app');
    }

}
