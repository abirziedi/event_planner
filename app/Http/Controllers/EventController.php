<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\User;
use App\Notifications\NewEventNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Display a listing of events for users (page publique)
     */
    public function index(Request $request)
    {
        $query = Event::where('is_active', true);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(9);
        $categories = Category::all();

        return view('events.index', compact('events', 'categories'));
    }

    /**
     * Show event details (page show.blade.php)
     */
    public function show(Event $event)
    {
        if (!$event->is_active) {
            abort(404);
        }

        $isRegistered = false;
        $isPaid = false;
        $registration = null;
        $availablePlaces = $event->available_places;

        if (Auth::check()) {
            $registration = $event->registrations()
                ->where('user_id', Auth::id())
                ->first();

            $isRegistered = (bool) $registration;
            $isPaid = $registration ? (bool) $registration->is_paid : false;
        }

        return view('events.show', compact(
            'event',
            'isRegistered',
            'isPaid',
            'registration',
            'availablePlaces'
        ));
    }

    /**
     * Admin: list all events
     */
    public function adminIndex()
    {
        $this->authorizeAdmin();

        $events = Event::with(['category', 'creator', 'registrations'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.events.index', compact('events'));
    }

    /**
     * Admin: show create form
     */
    public function create()
    {
        $this->authorizeAdmin();

        $categories = Category::all();
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date',
            'place'       => 'required|string|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'capacity'    => 'required|integer|min:1',
            'price'       => 'nullable|numeric|min:0',
            'is_free'     => 'boolean',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        // Formatage correct des dates
        $validated['start_date'] = Carbon::parse($validated['start_date'])->format('Y-m-d H:i:s');
        $validated['end_date']   = Carbon::parse($validated['end_date'])->format('Y-m-d H:i:s');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['created_by'] = Auth::id();
        $validated['is_free']    = $request->boolean('is_free', false);
        $validated['is_active']  = $request->boolean('is_active', true);

        $event = Event::create($validated);

        User::whereNull('blocked_at')
            ->orderBy('id')
            ->chunkById(100, function ($users) use ($event): void {
                Notification::send($users, new NewEventNotification($event));
            });

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    /**
     * Admin: show edit form
     */
    public function edit(Event $event)
    {
        $this->authorizeAdmin();

        $categories = Category::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified event
     */
    public function update(Request $request, Event $event)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date',
            'place'       => 'required|string|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'capacity'    => 'required|integer|min:1',
            'price'       => 'nullable|numeric|min:0',
            'is_free'     => 'boolean',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['start_date'] = Carbon::parse($validated['start_date'])->format('Y-m-d H:i:s');
        $validated['end_date']   = Carbon::parse($validated['end_date'])->format('Y-m-d H:i:s');

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['is_free']   = $request->boolean('is_free', false);
        $validated['is_active'] = $request->boolean('is_active', $event->is_active);

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Événement modifié avec succès.');
    }

    /**
     * Remove the specified event
     */
    public function destroy(Event $event)
    {
        $this->authorizeAdmin();

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Archive (désactiver) un événement
     */
    public function archive(Event $event)
    {
        $this->authorizeAdmin();

        $event->update(['is_active' => false]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Événement archivé avec succès.');
    }

    /**
     * Vérifie si l'utilisateur courant est admin
     */
    private function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Accès non autorisé.');
        }
    }
}