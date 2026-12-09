<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Category;
use App\Models\Registration;
use App\Models\UserMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Statistiques de base
        $totalEvents       = Event::count();
        $activeEvents      = Event::where('is_active', true)->count();
        $totalUsers        = User::where('role', 'user')->count();
        $totalRegistrations = Registration::count();
        $todayRegistrations = Registration::whereDate('created_at', today())->count();

        $recentRegistrations = Registration::with('user', 'event')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $upcomingEvents = Event::where('is_active', true)
            ->where('start_date', '>', now())
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        // ───────────────────────────────────────────────
        // 1. Inscriptions par mois (12 derniers mois)
        // ───────────────────────────────────────────────
        $registrationsByMonth = Registration::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(11))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Remplir les mois manquants avec 0
        $months = [];
        $registrationsData = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthKey = Carbon::now()->subMonths($i)->format('Y-m');
            $months[] = Carbon::now()->subMonths($i)->format('M');
            $registrationsData[] = $registrationsByMonth[$monthKey] ?? 0;
        }

        // ───────────────────────────────────────────────
        // 2. Événements par catégorie
        // ───────────────────────────────────────────────
        $eventsByCategory = Event::select('category_id')
            ->with('category')
            ->get()
            ->groupBy('category.name')
            ->map->count()
            ->toArray();

        $categoryLabels = array_keys($eventsByCategory);
        $categoryData   = array_values($eventsByCategory);

        // Si aucune catégorie → fallback
        if (empty($categoryLabels)) {
            $categoryLabels = ['Aucune catégorie'];
            $categoryData   = [0];
        }

        // ───────────────────────────────────────────────
        // 3. Nouveaux utilisateurs par mois (12 derniers)
        // ───────────────────────────────────────────────
        $usersByMonth = User::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(11))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $usersData = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthKey = Carbon::now()->subMonths($i)->format('Y-m');
            $usersData[] = $usersByMonth[$monthKey] ?? 0;
        }

        // ───────────────────────────────────────────────
        // 4. Taux de remplissage moyen par mois (6 derniers mois)
        // ───────────────────────────────────────────────
        $fillRates = Event::select(
                DB::raw('DATE_FORMAT(start_date, "%Y-%m") as month'),
                DB::raw('AVG(CASE WHEN capacity > 0 THEN registrations_count * 100.0 / capacity ELSE 0 END) as avg_fill_rate')
            )
            ->leftJoinSub(
                Registration::select('event_id', DB::raw('COUNT(*) as registrations_count'))
                    ->groupBy('event_id'),
                'regs',
                'events.id',
                '=',
                'regs.event_id'
            )
            ->where('start_date', '>=', Carbon::now()->subMonths(5))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('avg_fill_rate', 'month')
            ->toArray();

        $fillRateData = [];
        $fillRateLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthKey = Carbon::now()->subMonths($i)->format('Y-m');
            $fillRateLabels[] = Carbon::now()->subMonths($i)->format('M');
            $fillRateData[] = round($fillRates[$monthKey] ?? 0, 1);
        }

        return view('admin.dashboard', compact(
            'totalEvents',
            'activeEvents',
            'totalUsers',
            'totalRegistrations',
            'todayRegistrations',
            'recentRegistrations',
            'upcomingEvents',

            // Données graphiques
            'months',
            'registrationsData',
            'categoryLabels',
            'categoryData',
            'usersData',
            'fillRateLabels',
            'fillRateData'
        ));
    }

    /**
     * Show all registrations for admin.
     */
    public function allRegistrations(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $query = Registration::with(['user', 'event']);

        // Filter by event
        if ($request->has('event_id') && !empty($request->event_id)) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $registrations = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        $events = Event::orderBy('title')->get();

        return view('admin.registrations.index', compact('registrations', 'events'));
    }

    /**
     * Delete a registration.
     */
    public function deleteRegistration(Registration $registration)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $registration->delete();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Registration deleted successfully.');
    }

    /**
     * Cancel a registration (change status).
     */
    public function cancelRegistration(Request $request, Registration $registration)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Registration cancelled successfully.');
    }

    /**
     * Show all users for admin.
     */
    public function allUsers(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $query = User::withCount(['registrations']);

        // Filter by role
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        } else {
            $query->whereIn('role', ['user', 'admin']);
        }

        // Search by name or email
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function messages(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'type' => ['nullable', 'in:feedback,event_question'],
        ]);

        $query = UserMessage::with(['user', 'event'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $messages = $query->paginate(15)->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function replyToMessage(Request $request, UserMessage $message)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        abort_unless($message->type === UserMessage::TYPE_EVENT_QUESTION, 404);

        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'max:10000'],
        ]);

        $message->update([
            'admin_response' => $validated['admin_response'],
            'responded_at' => now(),
            'responded_by' => Auth::id(),
        ]);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Votre réponse a été enregistrée.');
    }

    public function deleteMessage(UserMessage $message)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        abort_unless(in_array($message->type, [
            UserMessage::TYPE_EVENT_QUESTION,
            UserMessage::TYPE_FEEDBACK,
        ], true), 404);

        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Le message a été supprimé.');
    }

    public function reviews(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'visibility' => ['nullable', 'in:visible,hidden'],
            'type' => ['nullable', 'in:application_review,event_review'],
        ]);

        $query = UserMessage::with(['user', 'event'])
            ->whereIn('type', [
                UserMessage::TYPE_APPLICATION_REVIEW,
                UserMessage::TYPE_EVENT_REVIEW,
            ])
            ->latest();

        if ($request->filled('visibility')) {
            $query->where('is_visible', $request->input('visibility') === 'visible');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReviewVisibility(UserMessage $review)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        abort_unless(in_array($review->type, [
            UserMessage::TYPE_APPLICATION_REVIEW,
            UserMessage::TYPE_EVENT_REVIEW,
        ], true), 404);

        $review->update(['is_visible' => !$review->is_visible]);

        return redirect()->route('admin.reviews.index')
            ->with('success', $review->is_visible ? 'Avis rendu visible.' : 'Avis masqué.');
    }

    public function deleteReview(UserMessage $review)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        abort_unless(in_array($review->type, [
            UserMessage::TYPE_APPLICATION_REVIEW,
            UserMessage::TYPE_EVENT_REVIEW,
        ], true), 404);

        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Avis supprimé.');
    }

    public function blockUser(User $user)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        if ($user->role === 'admin' || $user->is(Auth::user())) {
            return back()->with('error', 'Un compte administrateur ne peut pas être bloqué.');
        }

        if (!$user->blocked_at) {
            $user->forceFill(['blocked_at' => now()])->save();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur bloqué.');
    }

    /**
     * Update user role.
     */
    public function updateUserRole(Request $request, User $user)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'role' => 'required|in:user,admin'
        ]);

        // Prevent demoting the last admin
        if ($user->role === 'admin' && $request->role === 'user') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Cannot demote the last admin.');
            }
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', 'User role updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function deleteUser(User $user)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Prevent deleting the last admin
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Cannot delete the last admin.');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Show admin statistics.
     */
    public function statistics()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Add statistics logic here
        return view('admin.statistics');
    }
    public function showUser(User $user)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Charger relations utiles
        $user->load(['registrations.event']);

        return view('admin.users.show', compact('user'));
    }
    
    
}