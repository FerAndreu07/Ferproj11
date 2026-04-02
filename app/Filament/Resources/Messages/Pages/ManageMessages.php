<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use App\Models\User;
use App\Support\ActivityLogger;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;

class ManageMessages extends Page
{
    protected static string $resource = MessageResource::class;

    protected string $view = 'filament.messages.pages.manage-messages';

    public ?int $selectedContactId = null;

    public string $replyBody = '';

    public string $search = '';

    public function mount(): void
    {
        $firstContact = $this->allContacts->first();

        $this->selectedContactId = $firstContact['id'] ?? null;
        $this->markConversationAsRead();
    }

    public function selectContact(int $contactId): void
    {
        abort_unless($this->allContacts->contains(fn (array $contact) => $contact['id'] === $contactId), 404);

        $this->selectedContactId = $contactId;
        $this->markConversationAsRead();
    }

    public function sendReply(): void
    {
        $validated = Validator::make(
            ['replyBody' => $this->replyBody],
            ['replyBody' => ['required', 'string', 'max:2000']],
            ['replyBody.required' => 'Write a message before sending.']
        )->validate();

        $contact = $this->selectedContact;

        if (! $contact) {
            Notification::make()
                ->title('Select a staff member first.')
                ->warning()
                ->send();

            return;
        }

        $message = Message::query()->create([
            'sender_id' => auth()->id(),
            'recipient_id' => $contact['id'],
            'body' => trim($validated['replyBody']),
        ]);

        ActivityLogger::log('message.sent', 'Sent a message to ' . $contact['name'], $message, ['recipient_id' => $contact['id']]);

        $this->replyBody = '';
        $this->refreshConversationData();

        Notification::make()
            ->title('Reply sent.')
            ->success()
            ->send();
    }

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    #[Computed]
    public function allContacts(): Collection
    {
        $users = User::query()
            ->whereHas('roles', fn (Builder $query) => $query->whereIn('name', ['HR Staff', 'Employee']))
            ->with(['employee', 'roles:name'])
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $userIds = $users->modelKeys();

        if ($userIds === []) {
            return collect();
        }

        $adminId = auth()->id();
        $messageSummary = Message::query()
            ->where(function (Builder $query) use ($adminId, $userIds): void {
                $query->where(function (Builder $thread) use ($adminId, $userIds): void {
                    $thread->where('sender_id', $adminId)->whereIn('recipient_id', $userIds);
                })->orWhere(function (Builder $thread) use ($adminId, $userIds): void {
                    $thread->where('recipient_id', $adminId)->whereIn('sender_id', $userIds);
                });
            })
            ->latest('created_at')
            ->get(['id', 'sender_id', 'recipient_id', 'body', 'created_at', 'read_at']);

        $latestByContact = [];
        $unreadByContact = array_fill_keys($userIds, 0);

        foreach ($messageSummary as $message) {
            $contactId = $message->sender_id === $adminId ? $message->recipient_id : $message->sender_id;

            if (! array_key_exists($contactId, $latestByContact)) {
                $latestByContact[$contactId] = $message;
            }

            if ($message->recipient_id === $adminId && $message->read_at === null) {
                $unreadByContact[$contactId] = ($unreadByContact[$contactId] ?? 0) + 1;
            }
        }

        return $users
            ->map(function (User $user) use ($latestByContact, $unreadByContact) {
                $latestMessage = $latestByContact[$user->id] ?? null;

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roles->pluck('name')->join(', '),
                    'avatar_url' => $user->employee?->avatar_url,
                    'initials' => Str::of($user->name)
                        ->explode(' ')
                        ->filter()
                        ->take(2)
                        ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
                        ->implode(''),
                    'last_message' => $latestMessage?->body,
                    'last_message_at' => $latestMessage?->created_at?->diffForHumans(),
                    'last_message_sort' => $latestMessage?->created_at?->timestamp ?? 0,
                    'unread_count' => $unreadByContact[$user->id] ?? 0,
                ];
            })
            ->sortByDesc('last_message_sort')
            ->values();
    }

    #[Computed]
    public function contacts(): Collection
    {
        $search = Str::of($this->search)->trim()->lower()->value();

        if ($search === '') {
            return $this->allContacts;
        }

        return $this->allContacts
            ->filter(function (array $contact) use ($search) {
                return collect([$contact['name'], $contact['email'], $contact['role'], $contact['last_message']])
                    ->filter()
                    ->contains(fn (string $value) => Str::of($value)->lower()->contains($search));
            })
            ->values();
    }

    #[Computed]
    public function selectedContact(): ?array
    {
        if ($this->selectedContactId === null) {
            return $this->allContacts->first();
        }

        return $this->allContacts->firstWhere('id', $this->selectedContactId)
            ?? $this->allContacts->first();
    }

    #[Computed]
    public function messages(): Collection
    {
        $contact = $this->selectedContact;

        if (! $contact) {
            return collect();
        }

        $adminId = auth()->id();

        return Message::query()
            ->with('sender:id,name')
            ->where(function (Builder $query) use ($adminId, $contact): void {
                $query->where('sender_id', $adminId)->where('recipient_id', $contact['id']);
            })
            ->orWhere(function (Builder $query) use ($adminId, $contact): void {
                $query->where('sender_id', $contact['id'])->where('recipient_id', $adminId);
            })
            ->orderBy('created_at')
            ->get()
            ->map(fn (Message $message) => [
                'id' => $message->id,
                'body' => $message->body,
                'mine' => $message->sender_id === $adminId,
                'sender_name' => $message->sender?->name ?? 'User',
                'sent_at' => $message->created_at->format('M d, Y h:i A'),
            ]);
    }

    #[Computed]
    public function unreadCount(): int
    {
        return (int) $this->allContacts->sum('unread_count');
    }

    protected function markConversationAsRead(): void
    {
        $contact = $this->selectedContact;

        if (! $contact) {
            return;
        }

        Message::query()
            ->where('sender_id', $contact['id'])
            ->where('recipient_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $this->refreshConversationData();
    }

    protected function refreshConversationData(): void
    {
        unset($this->allContacts, $this->contacts, $this->selectedContact, $this->messages, $this->unreadCount);
    }
}
