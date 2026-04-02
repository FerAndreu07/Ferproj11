<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class MessageController extends Controller
{
    public function index(): View
    {
        return view('pages.messages');
    }

    public function data(): JsonResponse
    {
        $user = request()->user();
        $selectedUserId = (int) request()->integer('user_id');

        $contacts = User::query()
            ->whereKeyNot($user->id)
            ->with(['employee', 'roles'])
            ->orderBy('name')
            ->get()
            ->map(function (User $contact) use ($user) {
                $lastMessage = Message::query()
                    ->where(function ($query) use ($user, $contact): void {
                        $query->where('sender_id', $user->id)->where('recipient_id', $contact->id);
                    })
                    ->orWhere(function ($query) use ($user, $contact): void {
                        $query->where('sender_id', $contact->id)->where('recipient_id', $user->id);
                    })
                    ->latest()
                    ->first();

                return [
                    'id' => $contact->id,
                    'name' => $contact->name,
                    'email' => $contact->email,
                    'role' => $contact->roles->pluck('name')->join(', '),
                    'avatar_url' => $contact->employee?->avatar_url,
                    'initials' => $this->initials($contact->name),
                    'last_message' => $lastMessage?->body,
                    'last_message_at' => $lastMessage?->created_at?->diffForHumans(),
                    'last_message_sort' => $lastMessage?->created_at?->timestamp ?? 0,
                    'unread_count' => Message::query()
                        ->where('sender_id', $contact->id)
                        ->where('recipient_id', $user->id)
                        ->whereNull('read_at')
                        ->count(),
                ];
            })
            ->sortByDesc('last_message_sort')
            ->values()
            ->map(function (array $contact) {
                unset($contact['last_message_sort']);

                return $contact;
            });

        if (! $selectedUserId) {
            $selectedUserId = (int) ($contacts->first()['id'] ?? 0);
        }

        $selectedUser = $selectedUserId
            ? User::query()->with(['employee', 'roles'])->find($selectedUserId)
            : null;

        if ($selectedUser) {
            Message::query()
                ->where('sender_id', $selectedUser->id)
                ->where('recipient_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $messages = $selectedUser
            ? Message::query()
                ->with(['sender:id,name'])
                ->where(function ($query) use ($user, $selectedUser): void {
                    $query->where('sender_id', $user->id)->where('recipient_id', $selectedUser->id);
                })
                ->orWhere(function ($query) use ($user, $selectedUser): void {
                    $query->where('sender_id', $selectedUser->id)->where('recipient_id', $user->id);
                })
                ->orderBy('created_at')
                ->get()
                ->map(fn (Message $message) => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender->name,
                    'mine' => $message->sender_id === $user->id,
                    'sent_at' => $message->created_at->format('M d, Y h:i A'),
                ])
            : collect();

        return response()->json([
            'contacts' => $contacts,
            'selected_contact' => $selectedUser ? [
                'id' => $selectedUser->id,
                'name' => $selectedUser->name,
                'email' => $selectedUser->email,
                'role' => $selectedUser->roles->pluck('name')->join(', '),
                'avatar_url' => $selectedUser->employee?->avatar_url,
                'initials' => $this->initials($selectedUser->name),
            ] : null,
            'messages' => $messages,
        ]);
    }

    public function store(SendMessageRequest $request): JsonResponse
    {
        $message = Message::query()->create([
            'sender_id' => $request->user()->id,
            'recipient_id' => (int) $request->validated()['recipient_id'],
            'body' => $request->validated()['body'],
        ]);

        $recipient = User::query()->find($message->recipient_id);
        ActivityLogger::log('message.sent', 'Sent a message to ' . ($recipient?->name ?? 'a user'), $message, ['recipient_id' => $message->recipient_id]);

        return response()->json([
            'message' => 'Message sent.',
            'payload' => [
                'id' => $message->id,
                'body' => $message->body,
                'sender_id' => $message->sender_id,
                'sender_name' => $request->user()->name,
                'mine' => true,
                'sent_at' => $message->created_at->format('M d, Y h:i A'),
            ],
        ]);
    }

    private function initials(string $name): string
    {
        return Collection::make(explode(' ', $name))
            ->filter()
            ->map(fn (string $part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');
    }
}
