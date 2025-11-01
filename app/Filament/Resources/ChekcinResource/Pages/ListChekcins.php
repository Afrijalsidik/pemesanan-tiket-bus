<?php

namespace App\Filament\Resources\ChekcinResource\Pages;

use App\Filament\Resources\ChekcinResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChekcins extends ListRecords
{
    protected static string $resource = ChekcinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
