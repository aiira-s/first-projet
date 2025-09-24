<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateClient extends CreateRecord
{
    protected static string $resource = ClientResource::class;

    public function getTitle(): string
    {
        return 'Ajouter un client';
    }

     /**
     * Traitement des données avant sauvegarde
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['nom'])) {
            $data['nom'] = strtoupper($data['nom']);
        }

        if (isset($data['prenoms'])) {
            $data['prenoms'] = Str::title($data['prenoms']);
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
        // Redirection automatique vers la liste après création
        return static::getResource()::getUrl('index');
    }

     protected function getCreatedNotificationTitle(): ?string
    {
        return 'Client créé avec succès !';
    }

}
