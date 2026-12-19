<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\AuditLog;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected array $rolesBefore = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->hidden(fn (): bool => $this->record->is(auth()->user())),
        ];
    }

    protected function beforeSave(): void
    {
        /** @var User $user */
        $user = $this->record;
        $this->rolesBefore = $user->roles()->pluck('name')->all();
    }

    protected function afterSave(): void
    {
        /** @var User $user */
        $user = $this->record;
        $after = $user->load('roles')->roles->pluck('name')->all();

        if (collect($this->rolesBefore)->sort()->values()->all() !== collect($after)->sort()->values()->all()) {
            AuditLog::record('roles.changed', $user, ['roles' => $this->rolesBefore], ['roles' => $after]);
        }
    }
}
