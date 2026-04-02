<?php

namespace App\Filament\Resources\Messages\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sender.name')->label('Sender')->searchable()->sortable(),
                TextColumn::make('recipient.name')->label('Recipient')->searchable()->sortable(),
                TextColumn::make('body')->label('Message')->limit(60)->wrap()->searchable(),
                TextColumn::make('created_at')->label('Sent')->dateTime('M d, Y h:i A')->sortable(),
                TextColumn::make('read_at')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Read' : 'Unread')
                    ->color(fn ($state) => $state ? 'success' : 'warning'),
            ])
            ->filters([
                SelectFilter::make('read_state')
                    ->label('Read Status')
                    ->options([
                        'read' => 'Read',
                        'unread' => 'Unread',
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value'] ?? null) {
                            'read' => $query->whereNotNull('read_at'),
                            'unread' => $query->whereNull('read_at'),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading('Staff Message')
                    ->modalContent(fn ($record) => view('filament.messages.view-message', ['message' => $record])),
            ])
            ->toolbarActions([]);
    }
}
