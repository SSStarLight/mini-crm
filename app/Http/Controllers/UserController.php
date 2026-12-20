<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): View
    {
        $users = $this->usersWithPerformance()->latest()->paginate(10);

        return view('users.index', [
            'users' => $users,
            'isSalesMonitoring' => false,
        ]);
    }

    public function salesIndex(): View
    {
        $users = $this->usersWithPerformance()
            ->where('role', 'Sales')
            ->latest()
            ->paginate(10);

        return view('users.index', [
            'users' => $users,
            'isSalesMonitoring' => true,
        ]);
    }

    public function create(): View
    {
        return view('users.form', ['person' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', 'unique:users'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Admin', 'Sales'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'account_status' => ['required', 'boolean'],
        ]);

        $data['password_hash'] = $data['password'];
        unset($data['password']);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'Pengguna dibuat.');
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'Sales', 404);

        $user->loadCount([
            'leads',
            'leads as won_leads_count' => fn ($query) => $query->where('pipeline_status', 'Won'),
            'leads as lost_leads_count' => fn ($query) => $query->where('pipeline_status', 'Lost'),
            'contacts as customers_count' => fn ($query) => $query->where('lifecycle_status', 'Customer'),
        ]);

        $followups = $user->followups()
            ->with(['lead.contact'])
            ->latest('activity_datetime')
            ->take(20)
            ->get();

        $leads = $user->leads()->with('contact')->latest()->take(10)->get();

        return view('users.show', compact('user', 'followups', 'leads'));
    }

    public function edit(User $user): View
    {
        return view('users.form', ['person' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Admin', 'Sales'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'account_status' => ['required', 'boolean'],
        ]);

        if (filled($data['password'] ?? null)) {
            $data['password_hash'] = $data['password'];
        }
        unset($data['password']);

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($user->contacts()->exists() || $user->leads()->exists() || $user->followups()->exists()) {
            return back()->with('error', 'Pengguna masih memiliki data CRM yang terhubung.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    private function usersWithPerformance(): Builder
    {
        return User::withCount([
            'leads',
            'leads as won_leads_count' => fn ($query) => $query->where('pipeline_status', 'Won'),
            'followups',
        ]);
    }
}
