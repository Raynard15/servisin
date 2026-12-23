<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\User;
use App\Support\LocalizedNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MechanicController extends Controller
{
    public function index(): View { return view('admin.mechanics.index', ['mechanics' => Mechanic::with('user')->orderBy('name')->paginate(15)]); }
    public function create(): View { return view('admin.mechanics.form', ['mechanic' => new Mechanic(), 'users' => User::where('role', 'mekanik')->orderBy('name')->get()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $mechanic = DB::transaction(function () use ($data): Mechanic {
            $account = $this->accountFrom($data);
            unset($data['account_name'], $data['account_email'], $data['account_password']);
            $data['user_id'] = $account?->id ?? $data['user_id'] ?? null;
            return Mechanic::create($data);
        });
        return redirect()->route('admin.mechanics.edit', $mechanic)->with('status', 'Data mekanik berhasil ditambahkan.');
    }
    public function edit(Mechanic $mechanic): View { return view('admin.mechanics.form', ['mechanic' => $mechanic->load('user'), 'users' => User::where('role', 'mekanik')->orderBy('name')->get()]); }
    public function update(Request $request, Mechanic $mechanic): RedirectResponse
    {
        $data = $this->validated($request, $mechanic);
        DB::transaction(function () use ($data, $mechanic): void {
            $account = $this->accountFrom($data, $mechanic->user);
            unset($data['account_name'], $data['account_email'], $data['account_password']);
            if ($account) $data['user_id'] = $account->id;
            $mechanic->update($data);
        });
        return redirect()->route('admin.mechanics.edit', $mechanic)->with('status', 'Data mekanik berhasil diperbarui.');
    }

    private function validated(Request $request, ?Mechanic $mechanic = null): array
    {
        $request->merge(['commission_rate' => LocalizedNumber::decimal($request->input('commission_rate'))]);
        return $request->validate([
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'mekanik'), Rule::unique('mechanics', 'user_id')->ignore($mechanic?->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'commission_rate' => ['required', 'numeric', 'between:0,100'],
            'is_active' => ['sometimes', 'boolean'],
            'account_name' => ['nullable', 'required_with:account_email', 'string', 'max:255'],
            'account_email' => ['nullable', 'required_with:account_name', 'email', 'max:255', Rule::unique('users', 'email')->ignore($mechanic?->user_id)],
            'account_password' => [$mechanic?->user_id ? 'nullable' : 'required_with:account_email', 'nullable', 'string', 'min:8'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }

    private function accountFrom(array $data, ?User $existing = null): ?User
    {
        if (empty($data['account_email'])) return null;
        $attributes = ['name' => $data['account_name'], 'email' => $data['account_email'], 'role' => 'mekanik', 'is_active' => true];
        if (!empty($data['account_password'])) $attributes['password'] = $data['account_password'];
        elseif (! $existing) throw \Illuminate\Validation\ValidationException::withMessages(['account_password' => 'Password wajib diisi saat membuat akun mekanik.']);
        if ($existing) { $existing->update($attributes); return $existing; }
        return User::create($attributes);
    }
}
