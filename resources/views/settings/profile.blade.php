@extends('layouts.app', ['header' => 'My Profile & Security'])

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <!-- Profile Form -->
    <div class="bg-white p-5 rounded border border-slate-200 shadow-sm text-xs">
        <h4 class="font-bold text-slate-900 uppercase text-xs border-b border-slate-100 pb-2 mb-3">Profile Details</h4>
        <form action="{{ route('settings.profile.update') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block font-medium text-slate-700 mb-1">Your Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Mobile Phone</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded font-mono">
            </div>
            <div class="pt-2 text-right">
                <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-bold shadow-sm">
                    Update Profile
                </button>
            </div>
        </form>
    </div>

    <!-- Password Form -->
    <div class="bg-white p-5 rounded border border-slate-200 shadow-sm text-xs">
        <h4 class="font-bold text-slate-900 uppercase text-xs border-b border-slate-100 pb-2 mb-3">Change Security Password</h4>
        <form action="{{ route('settings.password.update') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block font-medium text-slate-700 mb-1">Current Password *</label>
                <input type="password" name="current_password" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">New Password *</label>
                    <input type="password" name="new_password" required minlength="6"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Confirm New Password *</label>
                    <input type="password" name="new_password_confirmation" required minlength="6"
                           class="w-full px-2.5 py-1.5 border border-slate-300 rounded">
                </div>
            </div>
            <div class="pt-2 text-right">
                <button type="submit" class="px-4 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded font-bold shadow-sm">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
