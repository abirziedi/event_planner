<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\UserMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserMessageController extends Controller
{
    public function inbox(Request $request): View
    {
        $messages = UserMessage::with(['event', 'responder'])
            ->where('user_id', $request->user()->id)
            ->whereIn('type', [
                UserMessage::TYPE_EVENT_QUESTION,
                UserMessage::TYPE_FEEDBACK,
            ])
            ->latest()
            ->paginate(15);

        return view('messages.inbox', compact('messages'));
    }

    public function update(Request $request, UserMessage $message): RedirectResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403);
        abort_unless(in_array($message->type, [
            UserMessage::TYPE_EVENT_QUESTION,
            UserMessage::TYPE_FEEDBACK,
        ], true), 404);

        $validated = $request->validate([
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $changes = ['message' => $validated['message']];

        if (array_key_exists('subject', $validated)) {
            $changes['subject'] = $validated['subject'];
        }

        if ($message->type === UserMessage::TYPE_EVENT_QUESTION) {
            $changes = array_merge($changes, [
                'admin_response' => null,
                'responded_at' => null,
                'responded_by' => null,
            ]);
        }

        $message->update($changes);

        return redirect()->route('messages.mine')->with('success', 'Votre message a été modifié.');
    }

    public function destroy(Request $request, UserMessage $message): RedirectResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403);
        abort_unless(in_array($message->type, [
            UserMessage::TYPE_EVENT_QUESTION,
            UserMessage::TYPE_FEEDBACK,
        ], true), 404);

        $message->delete();

        return redirect()->route('messages.mine')->with('success', 'Votre message a été supprimé.');
    }

    public function create(): View
    {
        $events = Event::where('is_active', true)->orderBy('title')->get(['id', 'title']);

        return view('messages.create', compact('events'));
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        UserMessage::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'type' => UserMessage::TYPE_FEEDBACK,
        ]);

        return back()->with('success', 'Votre avis a été envoyé à l’administrateur.');
    }

    public function storeEventQuestion(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->is_active, 404);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:10000'],
        ]);

        UserMessage::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
        ]);

        return back()->with('success', 'Votre question a été envoyée à l’administrateur.');
    }
}
