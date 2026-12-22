<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('admin.tenants.index', [
            'tenants' => Tenant::with('user')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'penghuni',
                'phone' => $validated['phone'] ?? null,
            ]);

            $user->tenant()->create($this->profileAttributes($validated));
        });

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Akun dan profil penghuni berhasil dibuat.');
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load(['user', 'activeLease.room']);

        return view('admin.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant): View
    {
        $tenant->load('user');

        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate($this->rules($tenant));

        DB::transaction(function () use ($tenant, $validated): void {
            $tenant = Tenant::query()->lockForUpdate()->findOrFail($tenant->id);
            $userAttributes = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ];

            if (! empty($validated['password'])) {
                $userAttributes['password'] = $validated['password'];
            }

            $tenant->user()->update($userAttributes);
            $tenant->update($this->profileAttributes($validated));
        });

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $hasActiveLease = DB::transaction(function () use ($tenant): bool {
            $tenant = Tenant::query()->lockForUpdate()->findOrFail($tenant->id);

            if ($tenant->leases()->where('status', 'active')->exists()) {
                return true;
            }

            $tenant->user()->update(['is_active' => false]);
            $tenant->delete();

            return false;
        });

        if ($hasActiveLease) {
            return redirect()->route('admin.tenants.index')
                ->with('error', 'Penghuni tidak dapat dihapus karena masih memiliki sewa aktif.');
        }

        return redirect()->route('admin.tenants.index')
            ->with('success', 'Penghuni berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    private function rules(?Tenant $tenant = null): array
    {
        $userId = $tenant?->user_id;

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$tenant ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'identity_number' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'origin_address' => ['nullable', 'string'],
            'emergency_name' => ['nullable', 'string', 'max:100'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function profileAttributes(array $validated): array
    {
        return [
            'gender' => $validated['gender'] ?? null,
            'identity_number' => $validated['identity_number'] ?? null,
            'occupation' => $validated['occupation'] ?? null,
            'origin_address' => $validated['origin_address'] ?? null,
            'emergency_name' => $validated['emergency_name'] ?? null,
            'emergency_phone' => $validated['emergency_phone'] ?? null,
        ];
    }
}
