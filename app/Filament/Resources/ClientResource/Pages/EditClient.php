<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditClient extends EditRecord
{
    protected static string $resource = ClientResource::class;

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('Enregistrer les modifications')
                ->submit('save')
                ->color('success')
                ->icon('heroicon-m-check-circle'),

            \Filament\Actions\Action::make('cancel')
                ->label('Annuler')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-m-x-circle'),
        ];
    }

    public function getTitle(): string
    {
        return 'Modifier un client';
    }

    protected function getHeaderActions(): array
    {
        return [
             Actions\DeleteAction::make()
            ->label('Supprimer ce client')         // libellé du bouton
            ->color('danger')                         // couleur rouge
            ->icon('heroicon-o-trash')                // icône poubelle
            ->requiresConfirmation()                  // confirmation
            ->modalHeading('Confirmer la suppression')
            ->modalDescription('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.')
            ->modalSubmitActionLabel('Oui, supprimer')
            ->modalCancelActionLabel('Annuler'),
        ];
    }

     /**
     * Redirection après modification réussie
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

     /**
     * Message de succès après enregistrement
     */
    protected function getSavedNotificationTitle(): ?string
    {
        return 'Client modifié avec succès !';
    }

     /**
     * Transformation des données avant sauvegarde
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {

         // Mettre le nom en majuscules
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }

         // Mettre le nom en majuscules
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }

        // Tu peux aussi ajouter d'autres formats si besoin (ex : numéro de téléphone...)

        return $data;
    }

}
