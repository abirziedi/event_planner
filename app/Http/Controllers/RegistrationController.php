<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RegistrationController extends Controller
{
    /**
     * Register user for an event.
     */
    public function register(Request $request, Event $event)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Check if user is already registered
        if ($event->isUserRegistered(Auth::id())) {
            return back()->with('error', 'You are already registered for this event.');
        }

        // Check if event has available places
        if (!$event->hasAvailablePlaces()) {
            return back()->with('error', 'No available places for this event.');
        }

        // Create registration
        Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Successfully registered for the event.');
    }

    /**
     * Unregister user from an event.
     */
    public function unregister(Request $request, Event $event)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $registration = Registration::where('user_id', Auth::id())
                                     ->where('event_id', $event->id)
                                     ->first();

        if (!$registration) {
            return back()->with('error', 'You are not registered for this event.');
        }

        $registration->delete();

        return back()->with('success', 'Successfully unregistered from the event.');
    }

    /**
     * Show user's registrations.
     */
    public function myRegistrations(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Load registrations (with event) and allow ordering by event start_date while keeping
        // registrations even if event is missing (leftJoin). Select registrations.* so model hydration works.
        $registrations = Registration::with('event')
            ->leftJoin('events', 'registrations.event_id', '=', 'events.id')
            ->where('registrations.user_id', Auth::id())
            ->orderBy('events.start_date', 'asc')
            ->select('registrations.*')
            ->paginate(9);

        return view('user.my-registrations', compact('registrations'));
    }

    /**
     * Delete (cancel) a registration belonging to the authenticated user.
     */
    public function destroy(Registration $registration)
    {
        if (!Auth::check() || $registration->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $registration->delete();

        // If request expects JSON (AJAX), return JSON, otherwise redirect back
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Registration deleted.']);
        }

        return redirect()->route('registrations.my')->with('success', 'Inscription supprimée avec succès.');
    }

    /**
     * Record a payment and create/update the registration.
     * This endpoint is intended to be called via AJAX from the event show page.
     *
     * Note: For real payment providers (PayPal/Stripe) validate the payment via webhooks / provider APIs
     * before marking registrations as paid.
     */
    public function recordPayment(Request $request, Event $event)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Authentication required.'], 401);
        }

        $userId = Auth::id();

        $validated = $request->validate([
            'method'    => 'required|string|in:paypal,cash,card,other',
            'amount'    => 'nullable|numeric|min:0',
            'reference' => 'nullable|string|max:255',
        ]);

        // Try to find existing registration
        $registration = Registration::where('user_id', $userId)
            ->where('event_id', $event->id)
            ->first();

        // If no registration exists, create one (but check availability)
        if (!$registration) {
            if (!$event->hasAvailablePlaces()) {
                return response()->json(['message' => 'No available places.'], 400);
            }

            $registration = Registration::create([
                'user_id' => $userId,
                'event_id' => $event->id,
            ]);
        }

        // Mark registration as paid and store payment metadata
        // Ensure your registrations table has the columns: is_paid, payment_method, paid_at, payment_reference
        $registration->is_paid = true;
        $registration->payment_method = $validated['method'] ?? null;
        $registration->payment_reference = $validated['reference'] ?? null;
        $registration->paid_at = Carbon::now();
        $registration->save();

        // Refresh event model (to recompute available places accessor)
        $event->refresh();

        return response()->json([
            'message' => 'Payment recorded and registration updated.',
            'registration_id' => $registration->id,
            'is_paid' => (bool) $registration->is_paid,
            'paid_at' => $registration->paid_at ? $registration->paid_at->toDateTimeString() : null,
            'payment_method' => $registration->payment_method,
            'available_places' => $event->available_places,
        ], 200);
    }
}