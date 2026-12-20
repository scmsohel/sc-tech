<?php

namespace App\Filament\Resources\DocPages\Pages;

use App\Filament\Resources\DocPages\DocPageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDocPage extends EditRecord
{
    protected static string $resource = DocPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
