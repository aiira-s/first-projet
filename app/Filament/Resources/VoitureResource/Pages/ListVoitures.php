<?php

namespace App\Filament\Resources\VoitureResource\Pages;

use App\Filament\Resources\VoitureResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListVoitures extends ListRecords
{
    protected static string $resource = VoitureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //Actions\CreateAction::make(),
            Action::make('ajouterVoiture')
                ->label('Ajouter une nouvelle voiture')
                ->icon('heroicon-o-truck')
                ->color('success') // bouton vert
                ->url(VoitureResource::getUrl('create')) // redirige vers /create
                ->button(), // affiche comme
        ];
    }
}
