<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContratLocationResource\Pages;
use App\Filament\Resources\ContratLocationResource\RelationManagers;
use App\Models\ContratLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Carbon\Carbon;

class ContratLocationResource extends Resource
{
    protected static ?string $model = ContratLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Select::make('client_id')
                     ->label('Client')
                    ->relationship('client', 'nom')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('voiture_id')
                    ->label('Voiture')
                    ->relationship('voiture', 'plaque_immatriculation')
                    ->searchable()
                    ->required()
                    ->reactive(),

                Forms\Components\DateTimePicker::make('date_debut')
                    ->label('Date de début')
                    ->required()
                    ->reactive(),

                Forms\Components\DateTimePicker::make('date_fin')
                    ->label('Date de fin')
                    ->required()
                    ->reactive()
                    ->after('date_debut'),

                Forms\Components\TextInput::make('nombre_jours')
                      ->label('Nombre de jours')
                       ->numeric()
                       ->readOnly()
                       ->dehydrated(false)
                       ->afterStateHydrated(function ($component, $state, $record) {
                     if ($record && $record->date_debut && $record->date_fin) {
                          $component->state($record->date_debut->diffInDays($record->date_fin));
                     }
                     })
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, $get) {
                        $dateDebut = $get('date_debut');
                        $dateFin = $get('date_fin');

                   if ($dateDebut && $dateFin) {
                     $jours = \Carbon\Carbon::parse($dateDebut)->diffInDays(\Carbon\Carbon::parse($dateFin));
                     $set('nombre_jours', $jours);

                       $voiture = \App\Models\Voiture::find($get('voiture_id'));
                        if ($voiture) {
                            $set('total_montant', $jours * $voiture->prix_journalier);

                            $set('prix_journalier', $voiture->prix_journalier);
                        }
                      }
                    }),

                Forms\Components\TextInput::make('prix_journalier')
                        ->label('Prix journalier')
                        ->prefix('FCFA')
                        ->numeric()
                        ->readOnly()
                        ->dehydrated(),

                Forms\Components\TextInput::make('total_montant')
                        ->label('Montant total')
                        ->prefix('FCFA')
                        ->numeric()
                        ->readOnly()
                       ->dehydrated(),
             ]);
            }
    

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.nom')
                    ->label('Client')
                    ->searchable(),

                Tables\Columns\TextColumn::make('voiture.plaque_immatriculation')
                    ->label('Voiture')
                    ->searchable(),

                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Début')
                    ->dateTime(),

                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Fin')
                    ->dateTime(),

                Tables\Columns\TextColumn::make('nombre_jours')
                    ->label('Jours'),

                Tables\Columns\TextColumn::make('total_montant')
                    ->label('Montant')
                    ->money('XOF')
                    ->sortable()
                    ->alignRight()
                    ->description(fn ($record) => $record->nombre_jours.' jours × '.number_format($record->voiture->prix_journalier, 0, ',', ' ').' FCFA/j') // Ajoute le détail du calcul
                 ])
                 ->defaultSort('date_debut', 'desc')
                 ->emptyStateHeading('Aucun contrat trouvé')

            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('Aperçu PDF')
                      ->icon('heroicon-o-eye')
                      ->label('Aperçu')
                      ->url(fn ($record) => route('contrat.pdf', ['contrat' => $record->id]))
                      ->openUrlInNewTab(),
                
                Tables\Actions\Action::make('Télécharger PDF')
                      ->icon('heroicon-o-arrow-down-tray')
                      ->label('Télécharger')
                      ->url(fn ($record) => route('contrat.pdf.download', ['contrat' => $record->id]))
                      ->openUrlInNewTab(),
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

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContratLocations::route('/'),
            'create' => Pages\CreateContratLocation::route('/create'),
            'edit' => Pages\EditContratLocation::route('/{record}/edit'),
        ];
    }
}
