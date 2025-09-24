<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;

class ListClients extends ListRecords
{
    protected static string $resource = ClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(),
           Action::make('ajouterClient')
                ->label('Ajouter un client')
                ->icon('heroicon-m-user-plus')
                ->color('success') // bouton vert
                ->url(ClientResource::getUrl('create')) // redirige vers /create
                ->button(), // affiche comme
        ];
    }
}
