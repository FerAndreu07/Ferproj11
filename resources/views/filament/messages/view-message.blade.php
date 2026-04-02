<div class="space-y-4">
    <div>
        <p class="text-sm font-semibold">From</p>
        <p>{{ $message->sender?->name }}</p>
    </div>
    <div>
        <p class="text-sm font-semibold">To</p>
        <p>{{ $message->recipient?->name }}</p>
    </div>
    <div>
        <p class="text-sm font-semibold">Sent</p>
        <p>{{ $message->created_at?->format('M d, Y h:i A') }}</p>
    </div>
    <div>
        <p class="text-sm font-semibold">Message</p>
        <div class="rounded-lg border p-4">
            {{ $message->body }}
        </div>
    </div>
</div>
