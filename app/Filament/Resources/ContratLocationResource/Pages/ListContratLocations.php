<?php

namespace App\Filament\Resources\ContratLocationResource\Pages;

use App\Filament\Resources\ContratLocationResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListContratLocations extends ListRecords
{
    protected static string $resource = ContratLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //Actions\CreateAction::make(),
            Action::make('ajouterVoiture')
                ->label('Ajouter un nouveau contrat')
                ->icon('heroicon-o-document-text')
                ->color('success') // bouton vert
                ->url(ContratLocationResource::getUrl('create')) // redirige vers /create
                ->button(), // affiche comme
        ];
    }
}
