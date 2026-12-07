<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MechanicController extends Controller
{
    public function index(): View { return view('admin.mechanics.index', ['mechanics' => Mechanic::with('user')->orderBy('name')->paginate(15)]); }
    public function create(): View { return view('admin.mechanics.form', ['mechanic' => new Mechanic(), 'users' => User::where('role', 'mekanik')->orderBy('name')->get()]); }
    public function store(Request $request): RedirectResponse { $mechanic = Mechanic::create($this->validated($request)); return redirect()->route('admin.mechanics.edit', $mechanic)->with('status', 'Data mekanik berhasil ditambahkan.'); }
    public function edit(Mechanic $mechanic): View { return view('admin.mechanics.form', ['mechanic' => $mechanic, 'users' => User::where('role', 'mekanik')->orderBy('name')->get()]); }
    public function update(Request $request, Mechanic $mechanic): RedirectResponse { $mechanic->update($this->validated($request)); return redirect()->route('admin.mechanics.edit', $mechanic)->with('status', 'Data mekanik berhasil diperbarui.'); }

    private function validated(Request $request): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'mekanik'), Rule::unique('mechanics', 'user_id')->ignore($request->route('mechanic')?->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'commission_rate' => ['required', 'numeric', 'between:0,100'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
