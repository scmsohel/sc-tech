<?php

namespace App\Filament\Resources\Showcase\Pages;

use App\Filament\Resources\Showcase\ShowcaseItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListShowcaseItems extends ListRecords
{
    protected static string $resource = ShowcaseItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'project' => Tab::make('Projects')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'project')),
            'bot' => Tab::make('Bots')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'bot')),
            'service' => Tab::make('Services')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('type', 'service')),
        ];
    }
}
