<?php

namespace App\Filament\Resources\Showcase\Pages;

use App\Filament\Resources\Showcase\ShowcaseItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateShowcaseItem extends CreateRecord
{
    protected static string $resource = ShowcaseItemResource::class;
}
