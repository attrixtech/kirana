@extends('layouts.app', ['header' => 'Users & Role Authorization'])

@section('content')
<div class="space-y-4 max-w-4xl mx-auto" x-data="{ newUserModal: false }">
    <!-- Top Action Bar -->
    <div class="bg-white p-3.5 rounded border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-900 uppercase">Staff & Cashier Accounts</h3>
            <p class="text-xs text-slate-500">Manage cashier, manager, and administrator logins and access permissions</p>
        </div>
        <div>
            <button type="button" @click="newUserModal = true"
                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-sm flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                + Add Staff Account
            </button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-3 py-2.5 font-semibold">User Name</th>
                        <th class="px-3 py-2.5 font-semibold">Email</th>
                        <th class="px-3 py-2.5 font-semibold font-mono">Phone</th>
                        <th class="px-3 py-2.5 font-semibold">Role</th>
                        <th class="px-3 py-2.5 font-semibold text-center">Status</th>
                        <th class="px-3 py-2.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50 {{ !$u->is_active ? 'opacity-50' : '' }}">
                            <td class="px-3 py-2.5 font-bold text-slate-900">{{ $u->name }}</td>
                            <td class="px-3 py-2.5 text-slate-600">{{ $u->email }}</td>
                            <td class="px-3 py-2.5 font-mono text-slate-600">{{ $u->phone ?: '-' }}</td>
                            <td class="px-3 py-2.5">
                                <span class="capitalize text-[10px] px-1.5 py-0.5 rounded font-bold uppercase font-mono {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($u->role === 'manager' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $u->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 text-right space-x-1.5">
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('users.toggle-status', $u->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs {{ $u->is_active ? 'text-amber-700 hover:underline' : 'text-emerald-700 hover:underline' }}">
                                            {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-[11px]">(You)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Staff Modal -->
    <div x-show="newUserModal" x-cloak class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-xl max-w-sm w-full p-4 border border-slate-200 text-xs" @click.away="newUserModal = false">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h4 class="font-bold text-slate-900 uppercase">Create Staff User</h4>
                <button type="button" @click="newUserModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" class="space-y-3 mt-3">
                @csrf
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Ramesh Cashier" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Email Address *</label>
                    <input type="email" name="email" required placeholder="{{ \App\Support\CountryProfile::demoEmail('staff') }}" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Phone Number</label>
                    <input type="tel" name="phone" placeholder="Mobile" class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Assigned Role *</label>
                    <select name="role" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded bg-white">
                        <option value="cashier">Cashier (POS & Sales)</option>
                        <option value="manager">Manager (Store Ops & Purchases)</option>
                        <option value="inventory">Inventory Staff</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required placeholder="Minimum 6 characters" class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="newUserModal = false" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">Save Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
