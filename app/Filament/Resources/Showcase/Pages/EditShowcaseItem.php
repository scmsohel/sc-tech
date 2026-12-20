<?php

namespace App\Filament\Resources\Showcase\Pages;

use App\Filament\Resources\Showcase\ShowcaseItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShowcaseItem extends EditRecord
{
    protected static string $resource = ShowcaseItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
