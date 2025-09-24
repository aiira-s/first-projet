<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoitureResource\Pages;
use App\Filament\Resources\VoitureResource\RelationManagers;
use App\Models\Voiture;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VoitureResource extends Resource
{
    protected static ?string $model = Voiture::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                
                Forms\Components\Section::make('Informations véhicule')
                    ->schema([
                        Forms\Components\TextInput::make('plaque_immatriculation')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),
                            
                        Forms\Components\TextInput::make('marque')
                            ->required()
                            ->maxLength(50),
                            
                        Forms\Components\TextInput::make('modele')
                            ->required()
                            ->maxLength(50),

                        Forms\Components\TextInput::make('annee')
                            ->numeric()
                            ->required()
                            ->minValue(1900)
                            ->maxValue(date('Y'))
                            ->label('Année de fabrication'),
                            
                        Forms\Components\Select::make('type_alimentation')
                            ->options([
                                'essence' => 'Essence',
                                'gasoil' => 'Gasoil'
                            ])
                            ->required(),
                            
                        Forms\Components\TextInput::make('couleur')
                            ->required()
                            ->maxLength(30),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Données techniques')
                    ->schema([
                        Forms\Components\TextInput::make('kilometrage')
                            ->numeric()
                            ->required()
                            ->suffix(' km'),
                            
                        Forms\Components\TextInput::make('prix_journalier')
                            ->numeric()
                            ->required()
                            ->prefix('FCF')
                            ->step(0.01),
                            
                        Forms\Components\Toggle::make('disponible')
                            ->default(true)
                            ->inline(false),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plaque_immatriculation')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('marque')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('modele')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('annee')
                     ->label('Année')
                     ->sortable()
                     ->searchable()
                     ->alignCenter()
                     ->color(fn ($record) => ($record->annee >= (date('Y') - 5) ? 'success' : 'gray')
                     ),

                Tables\Columns\TextColumn::make('type_alimentation')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'essence' => 'success',
                        'gasoil' => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('prix_journalier')
                    ->money('XOF')
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('disponible')
                    ->boolean()
                    ->sortable()
                    ->action(function ($record, $column) {
                        $record->disponible = !$record->disponible;
                        $record->save();
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_alimentation')
                    ->options([
                        'essence' => 'Essence',
                        'gasoil' => 'Gasoil'
                    ]),
                    
                Tables\Filters\Filter::make('disponible')
                    ->query(fn (Builder $query): Builder => $query->where('disponible', true))
                    ->label('Uniquement disponibles'),
            ])
            ->filters([
                //Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListVoitures::route('/'),
            'create' => Pages\CreateVoiture::route('/create'),
            'edit' => Pages\EditVoiture::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
    return static::getModel()::count();
    }

    public static function getWidgets(): array
    {
    return [
       //
    ];
   }
}
