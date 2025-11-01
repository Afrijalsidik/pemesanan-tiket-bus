<?php

namespace App\Filament\Resources\ChekcinResource\Pages;

use App\Filament\Resources\ChekcinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChekcin extends EditRecord
{
    protected static string $resource = ChekcinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
