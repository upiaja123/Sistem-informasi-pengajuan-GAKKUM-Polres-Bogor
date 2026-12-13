<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function __construct(
        private readonly UserManagementService $userManagementService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('q', ''));
        $query = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $admins = $query->paginate(20)->withQueryString();

        return view('admin.admins.index', compact('admins', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
        ]);

        $this->userManagementService->createAdmin($request->user(), $data);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Akun admin baru berhasil dibuat.');
    }

    public function show(User $adminAccount): View
    {
        Gate::authorize('viewAny', User::class);
        abort_unless($adminAccount->isAdmin(), 404);

        return view('admin.admins.show', [
            'adminUser' => $adminAccount,
        ]);
    }

    public function edit(User $adminAccount): View
    {
        Gate::authorize('viewAny', User::class);
        abort_unless($adminAccount->isAdmin(), 404);

        return view('admin.admins.edit', [
            'adminUser' => $adminAccount,
        ]);
    }

    public function update(Request $request, User $adminAccount): RedirectResponse
    {
        Gate::authorize('viewAny', User::class);
        abort_unless($adminAccount->isAdmin(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($adminAccount->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
        ]);

        $this->userManagementService->updateAdmin($request->user(), $adminAccount, $data);

        return redirect()->route('admin.admins.show', $adminAccount)
            ->with('success', 'Data akun admin berhasil diperbarui.');
    }

    public function deactivate(Request $request, User $adminAccount): RedirectResponse
    {
        Gate::authorize('deactivate', $adminAccount);
        abort_unless($adminAccount->isAdmin(), 404);

        $this->userManagementService->deactivate($request->user(), $adminAccount);

        return back()->with('success', 'Akun admin berhasil dinonaktifkan.');
    }

    public function activate(Request $request, User $adminAccount): RedirectResponse
    {
        Gate::authorize('activate', $adminAccount);
        abort_unless($adminAccount->isAdmin(), 404);

        $this->userManagementService->activate($request->user(), $adminAccount);

        return back()->with('success', 'Akun admin berhasil diaktifkan.');
    }

    public function unlock(Request $request, User $adminAccount): RedirectResponse
    {
        Gate::authorize('unlock', $adminAccount);
        abort_unless($adminAccount->isAdmin(), 404);

        $this->userManagementService->unlock($request->user(), $adminAccount);

        return back()->with('success', 'Kunci akun admin berhasil dibuka.');
    }

    public function destroy(Request $request, User $adminAccount): RedirectResponse
    {
        Gate::authorize('viewAny', User::class);
        abort_unless($adminAccount->isAdmin(), 404);

        if ($request->user()->id === $adminAccount->id) {
            abort(403, 'Admin tidak dapat menghapus akunnya sendiri.');
        }

        $this->userManagementService->deleteAdmin($request->user(), $adminAccount);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
