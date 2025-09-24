<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Filament\Resources\ClientResource\RelationManagers;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Str;


class ClientResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations personnelles')
                    ->schema([
                        TextInput::make('nom')
                            ->required()
                            ->maxLength(50)
                            ->columnSpan(1)
                            ->extraAttributes(['style' => 'text-transform: uppercase'])
                            ->afterStateHydrated(fn ($component, $state) => $component->state(strtoupper($state)))
                            ->dehydrateStateUsing(fn ($state) => strtoupper($state)),

                        TextInput::make('prenoms')
                            ->required()
                            ->maxLength(100)
                            ->columnSpan(1) 
                            ->afterStateHydrated(fn ($component, $state) => $component->state(Str::title($state)))
                            ->dehydrateStateUsing(fn ($state) => Str::title($state)),

                        TextInput::make('numero_cni')
                            ->label('Numéro CNI')
                            ->required()
                            ->maxLength(30)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),

                        FileUpload::make('photo_cni')
                            ->label('Photo CNI')
                            ->image()
                            ->directory('clients/cni')
                            ->disk('public')
                            ->visibility('public')
                            ->imagePreviewHeight(150)
                            ->previewable(true)
                            ->preserveFilenames()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
                            ->maxSize(2048) // 2MB
                            ->enableDownload()
                            ->enableOpen()
                            ->placeholder('Déposez ou sélectionnez une image de la CNI'),
                    ])
                    ->columns(2),

                Section::make('Contacts')
                    ->schema([
                        TextInput::make('contact_principal')
                            ->required()
                            ->tel()
                            ->maxLength(10)
                            ->minLength(10)
                            ->rule('regex:/^[0-9]{10}$/')
                            ->placeholder('Ex: 0707070707')
                            ->columnSpan(1),

                        TextInput::make('contact_secondaire')
                            ->label('Contact secondaire')
                            ->tel()
                            ->maxLength(10)
                            ->nullable()
                            ->placeholder('Ex: 0707070707')
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->prenoms),

                TextColumn::make('numero_cni')
                    ->label('numero_CNI')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('photo_cni')
                    ->label('Photo')
                    ->disk('public')
                    ->width(50)
                    ->height(50)
                    ->extraImgAttributes(['class' => 'rounded cursor-pointer',
                          // ✅ Ajout du wire:click pour ouvrir la modale
                         'x-on:click' => "window.dispatchEvent
                         (new CustomEvent('open-image-modal', { detail: { image: \$el.src } }))",
                            ]),


                TextColumn::make('contact_principal')
                    ->searchable()
                    ->icon('heroicon-o-phone')
                    ->iconColor('primary'),

                TextColumn::make('contact_secondaire')
                    ->label('Contact secondaire')
                    ->icon('heroicon-o-phone'),

                TextColumn::make('created_at')
                    ->label('Ajouté le')
                    ->dateTime('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                //Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                //Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            //'view' => Pages\ViewClient::route('/{record}'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
             ->withoutTrashed();
    }
}