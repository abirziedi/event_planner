<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\UserMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    private const REVIEW_TYPES = [
        UserMessage::TYPE_APPLICATION_REVIEW,
        UserMessage::TYPE_EVENT_REVIEW,
    ];

    public function home(): View
    {
        return view('welcome', [
            'userReviews' => $this->visibleReviews()->limit(6)->get(),
            'reviewEvents' => Event::where('is_active', true)->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function index(): View
    {
        return view('reviews.index', [
            'reviews' => $this->visibleReviews()->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target' => ['required', 'in:application,event'],
            'event_id' => [
                'nullable',
                'required_if:target,event',
                'integer',
                Rule::exists('events', 'id')->where('is_active', true),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $isEventReview = $validated['target'] === 'event';

        UserMessage::create([
            'user_id' => $request->user()->id,
            'event_id' => $isEventReview ? $validated['event_id'] : null,
            'type' => $isEventReview
                ? UserMessage::TYPE_EVENT_REVIEW
                : UserMessage::TYPE_APPLICATION_REVIEW,
            'rating' => $validated['rating'],
            'message' => $validated['message'],
            'is_visible' => true,
        ]);

        return back()->with('success', 'Merci pour votre avis.');
    }

    private function visibleReviews()
    {
        return UserMessage::with(['user', 'event'])
            ->whereIn('type', self::REVIEW_TYPES)
            ->where('is_visible', true)
            ->latest();
    }
}
