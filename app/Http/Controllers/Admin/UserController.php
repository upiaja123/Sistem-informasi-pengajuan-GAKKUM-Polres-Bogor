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

class UserController extends Controller
{
    public function __construct(
        private readonly UserManagementService $userManagementService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('q', ''));
        $query = User::query()
            ->where('role', User::ROLE_PEMOHON)
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.users.create');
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

        $this->userManagementService->createPemohon($request->user(), $data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pemohon berhasil dibuat.');
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        $pengajuans = $user->pengajuans()->latest()->take(10)->get();

        return view('admin.users.show', compact('user', 'pengajuans'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
        ]);

        $this->userManagementService->updatePemohon($request->user(), $user, $data);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Data akun pemohon berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $this->userManagementService->deletePemohon($request->user(), $user);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pemohon berhasil dihapus.');
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('deactivate', $user);

        $this->userManagementService->deactivate($request->user(), $user);

        return back()->with('success', 'Akun berhasil dinonaktifkan.');
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('activate', $user);

        $this->userManagementService->activate($request->user(), $user);

        return back()->with('success', 'Akun berhasil diaktifkan kembali.');
    }

    public function unlock(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('unlock', $user);

        $this->userManagementService->unlock($request->user(), $user);

        return back()->with('success', 'Kunci akun berhasil dibuka.');
    }
}
