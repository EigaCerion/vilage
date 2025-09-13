<?php

namespace App\Livewire;

use App\Models\Berita;
use Livewire\Component;
use Livewire\WithPagination;

class PublicBeritaPage extends Component
{
    use WithPagination;

    public function render()
    {
        $beritas = Berita::whereNotNull('published_at')
            ->where('published_at', '<', now())
            ->latest('published_at')
            ->paginate(9); // 9 berita per halaman untuk grid 3x3

        return view('livewire.public-berita-page', [
            'beritas' => $beritas,
        ])->layout('layouts.app');
    }
}