<?php

namespace App\Filament\Resources\ContratLocationResource\Pages;

use App\Filament\Resources\ContratLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateContratLocation extends CreateRecord
{
    protected static string $resource = ContratLocationResource::class;

     public function getTitle(): string
    {
        return 'Ajouter un Contrat';
    }

     protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Exemple : forcer plaque ou client_nom à un format (à adapter selon ton modèle)
        if (isset($data['numero_contrat'])) {
            $data['numero_contrat'] = strtoupper($data['numero_contrat']);
        }

           return $data;
    }

    protected function getFormActions(): array
    {
        return [
            // 🔘 Bouton standard "Créer"
            Actions\Action::make('save')
                ->label('Créer')
                ->submit('save')
                ->color('success')
                ->icon('heroicon-m-check-circle'),

            // 🔁 Bouton personnalisé "Créer et ajouter un autre"
            Actions\Action::make('createAndAddAnother')
                ->label('Créer et ajouter un autre')
                ->color('primary')
                ->icon('heroicon-m-plus-circle')
                ->action(function () {
                    $this->form->call('save'); // Sauvegarde
                    $this->redirect(static::getResource()::getUrl('create')); // Recharge
                }),

            // ❌ Bouton "Annuler"
            Actions\Action::make('cancel')
                ->label('Annuler')
                ->color('gray')
                ->icon('heroicon-m-x-circle')
                ->url(static::getResource()::getUrl('index')),
        ];
    }

      protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Contrat créé avec succès !';
    }

}
