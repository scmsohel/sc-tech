<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\AuditLog;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        // Role changes are not model changes, so log them here.
        AuditLog::record('roles.assigned', $this->record, null, [
            'roles' => $this->record->load('roles')->roles->pluck('name')->all(),
        ]);
    }
}
