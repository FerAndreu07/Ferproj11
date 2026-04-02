<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('M d, Y h:i A')->sortable(),
                TextColumn::make('causer.name')->label('User')->searchable()->placeholder('System'),
                TextColumn::make('action')->badge()->searchable(),
                TextColumn::make('description')->wrap()->searchable(),
                TextColumn::make('subject_label')->label('Subject')->badge(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->options([
                        'auth.login' => 'Login',
                        'auth.logout' => 'Logout',
                        'employee.created' => 'Employee Created',
                        'employee.updated' => 'Employee Updated',
                        'employee.deleted' => 'Employee Deleted',
                        'department.created' => 'Department Created',
                        'department.updated' => 'Department Updated',
                        'department.deleted' => 'Department Deleted',
                        'user.created' => 'User Created',
                        'user.updated' => 'User Updated',
                        'user.deleted' => 'User Deleted',
                        'message.sent' => 'Message Sent',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
