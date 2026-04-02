<?php

namespace App\Filament\Resources\Messages;

use App\Filament\Resources\Messages\Pages\ManageMessages;
use App\Models\Message;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Staff Messages';

    protected static string|\UnitEnum|null $navigationGroup = 'Management';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['sender.roles:name', 'recipient.roles:name'])
            ->where(function (Builder $query): void {
                $query->whereHas('sender.roles', fn (Builder $roleQuery) => $roleQuery->whereIn('name', ['HR Staff', 'Employee']));
            })
            ->where(function (Builder $query): void {
                $query->whereHas('recipient.roles', fn (Builder $roleQuery) => $roleQuery->whereIn('name', ['HR Staff', 'Employee']));
            })
            ->latest();
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasRole('Admin') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $adminId = auth()->id();

        if (! $adminId) {
            return null;
        }

        $count = Message::query()
            ->where('recipient_id', $adminId)
            ->whereNull('read_at')
            ->whereHas('sender.roles', fn (Builder $query) => $query->whereIn('name', ['HR Staff', 'Employee']))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMessages::route('/'),
        ];
    }
}
