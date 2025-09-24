<?php

namespace App\Filament\Resources\VoitureResource\Pages;

use App\Filament\Resources\VoitureResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVoiture extends EditRecord
{
    protected static string $resource = VoitureResource::class;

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
        return 'Modifier une voiture';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
            ->label('Supprimer cette voiture')         // libellé du bouton
            ->color('danger')                         // couleur rouge
            ->icon('heroicon-o-trash')                // icône poubelle
            ->requiresConfirmation()                  // confirmation
            ->modalHeading('Confirmer la suppression')
            ->modalDescription('Êtes-vous sûr de vouloir supprimer cette voiture ? Cette action est irréversible.')
            ->modalSubmitActionLabel('Oui, supprimer')
            ->modalCancelActionLabel('Annuler'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

     protected function getSavedNotificationTitle(): ?string
    {
        return 'Véhicule modifié avec succès !';
    }

    /**
     * Mettre la plaque en majuscule automatiquement
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['plaque_immatriculation'])) {
            $data['plaque_immatriculation'] = strtoupper($data['plaque_immatriculation']);
        }

          return $data;
    }
}
