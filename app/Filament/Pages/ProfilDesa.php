<?php

namespace App\Filament\Pages;

use App\Models\Profile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ProfilDesa extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static string $view = 'filament.pages.profil-desa';

    protected static ?string $navigationLabel = 'Profil Desa';

    protected static ?string $title = 'Profil Desa';

    public ?array $data = [];

    public function mount(): void
    {
        $profile = Profile::first();
        if ($profile) {
            $this->form->fill($profile->toArray());
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_desa')
                    ->label('Nama Desa')
                    ->required(),
                RichEditor::make('sejarah')
                    ->label('Sejarah'),
                Textarea::make('visi')
                    ->label('Visi'),
                RichEditor::make('misi')
                    ->label('Misi'),
                RichEditor::make('geografis')
                    ->label('Geografis'),
                RichEditor::make('demografi')
                    ->label('Demografi'),
                TextInput::make('alamat')
                    ->label('Alamat'),
                TextInput::make('telepon')
                    ->label('Telepon'),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    ->directory('logos'),
                Textarea::make('map_embed')
                    ->label('Peta (Embed)'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $profile = Profile::first();

        if ($profile) {
            $profile->update($data);
        } else {
            Profile::create($data);
        }

        Notification::make()
            ->title('Profil Desa berhasil disimpan')
            ->success()
            ->send();
    }
}