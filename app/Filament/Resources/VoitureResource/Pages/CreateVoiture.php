<?php

namespace App\Filament\Resources\VoitureResource\Pages;

use App\Filament\Resources\VoitureResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateVoiture extends CreateRecord
{
    protected static string $resource = VoitureResource::class;

     public function getTitle(): string
    {
        return 'Ajouter une Voiture';
    }

     protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['plaque_immatriculation'])) {
            $data['plaque_immatriculation'] = strtoupper($data['plaque_immatriculation']);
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
        return 'Véhicule ajouté avec succès !';
    }

}
