<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpidDocumentResource\Pages;
use App\Filament\Resources\PpidDocumentResource\RelationManagers;
use App\Models\PpidDocument;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select; 
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\FileUpload;

class PpidDocumentResource extends Resource
{
    protected static ?string $model = PpidDocument::class;
    
    protected static ?string $modelLabel = 'Dokumen PPID';
    protected static ?string $pluralModelLabel = 'Dokumen PPID';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('Judul Dokumen')
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi Dokumen')
                    ->columnSpanFull(),
                Forms\Components\Select::make('category')
                    ->label('Kategori Dokumen')
                    ->options([
                        'Informasi Berkala' => 'Informasi Berkala',
                        'Informasi Setiap Saat' => 'Informasi Setiap Saat',
                        'Informasi Serta Merta' => 'Informasi Serta Merta',
                    ])
                    ->required()
                    ->searchable() // Opsional: membuat dropdown bisa dicari
                    ->native(false),
                Forms\Components\FileUpload::make('file_path')
                    ->label('Unggah Dokumen (PDF, Word, Excel)')
                    ->disk('public') // Menyimpan file di storage/app/public
                    ->directory('ppid-documents') // Membuat folder khusus untuk file PPID
                    ->visibility('public') // Memastikan file bisa diakses publik
                    ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                    ->downloadable(),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Tanggal Upload Dokumen'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Dokumen')
                    ->searchable()
                    ->description(fn (PpidDocument $record): ?string => $record->description), // Tampilkan deskripsi di bawah judul

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge() // Tampilkan sebagai badge/label berwarna
                    ->color(fn (string $state): string => match ($state) {
                        'Informasi Berkala' => 'success',
                        'Informasi Setiap Saat' => 'info',
                        'Informasi Serta Merta' => 'warning',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->dateTime('d F Y') // Format tanggal lebih ramah
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(), // Tambahkan action untuk melihat detail
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpidDocuments::route('/'),
            'create' => Pages\CreatePpidDocument::route('/create'),
            'edit' => Pages\EditPpidDocument::route('/{record}/edit'),
        ];
    }
}
