<?php

namespace App\Filament\Resources\ContratLocationResource\Pages;

use App\Filament\Resources\ContratLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContratLocation extends EditRecord
{
    protected static string $resource = ContratLocationResource::class;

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
        return 'Modifier un contrat';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
            ->label('Supprimer ce contrat')         // libellé du bouton
            ->color('danger')                         // couleur rouge
            ->icon('heroicon-o-trash')                // icône poubelle
            ->requiresConfirmation()                  // confirmation
            ->modalHeading('Confirmer la suppression')
            ->modalDescription('Êtes-vous sûr de vouloir supprimer ce contrat ? Cette action est irréversible.')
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
        return 'Contrat mis à jour avec succès !';
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['numero_contrat'])) {
            $data['numero_contrat'] = strtoupper($data['numero_contrat']);
        }

        return $data;
    }
}
