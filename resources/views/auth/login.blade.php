<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('branding.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center py-8 px-4 sm:px-6 lg:px-8 bg-slate-100 text-slate-800 text-sm">
    <div class="max-w-md w-full space-y-6">
        <!-- Brand Header -->
        <div class="text-center">
            @if(filled(config('branding.logo')))
                <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.name') }}" class="w-12 h-12 rounded-lg object-contain mx-auto mb-2">
            @else
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-emerald-600 text-white font-bold text-2xl shadow-sm mb-2">
                    {{ trim(\App\Support\CountryProfile::currencySymbol()) }}
                </div>
            @endif
            <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ config('branding.name') }}</h1>
            <p class="text-xs text-slate-500 mt-1">{{ config('branding.tagline') }}</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white py-6 px-6 shadow-sm border border-slate-200 rounded-lg">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-xs">
                    @foreach ($errors->all() as $error)
                        <p class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required value="{{ old('email', \App\Support\CountryProfile::demoEmail('admin')) }}"
                           class="w-full px-3 py-2 border border-slate-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-medium text-slate-700">Password</label>
                    </div>
                    <input type="password" name="password" id="password" required value="password"
                           class="w-full px-3 py-2 border border-slate-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center text-xs text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500 w-3.5 h-3.5 mr-1.5">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2 px-4 border border-transparent rounded text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-emerald-500 transition-colors shadow-sm">
                    Sign In to Store
                </button>
            </form>

            <!-- Quick Demo Accounts Fill -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider text-center mb-2.5">
                    Quick Demo Logins (Click to autofill)
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="setLogin('{{ \App\Support\CountryProfile::demoEmail('admin') }}', 'password')"
                            class="px-2 py-1.5 text-center border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 rounded transition-all text-xs text-slate-700 font-medium">
                        Admin
                        <span class="block text-[10px] text-slate-400">Full Access</span>
                    </button>
                    <button type="button" onclick="setLogin('{{ \App\Support\CountryProfile::demoEmail('cashier') }}', 'password')"
                            class="px-2 py-1.5 text-center border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 rounded transition-all text-xs text-slate-700 font-medium">
                        Cashier
                        <span class="block text-[10px] text-slate-400">POS & Sales</span>
                    </button>
                    <button type="button" onclick="setLogin('{{ \App\Support\CountryProfile::demoEmail('manager') }}', 'password')"
                            class="px-2 py-1.5 text-center border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50 rounded transition-all text-xs text-slate-700 font-medium">
                        Manager
                        <span class="block text-[10px] text-slate-400">Store Ops</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="text-center text-xs text-slate-400 space-y-1">
            <div>{{ config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name')) }}</div>
            @if(config('branding.footer.show_credits') && (filled(config('branding.footer.credit_text')) || filled(config('branding.footer.secondary_credit_text'))))
                <div class="text-[11px]">
                    @if(filled(config('branding.footer.credit_text')))
                        @if(filled(config('branding.footer.credit_url')))
                            <a href="{{ config('branding.footer.credit_url') }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-emerald-600 font-medium transition-colors">{{ config('branding.footer.credit_text') }}</a>
                        @else
                            <span class="text-slate-500 font-medium">{{ config('branding.footer.credit_text') }}</span>
                        @endif
                    @endif
                    @if(filled(config('branding.footer.credit_text')) && filled(config('branding.footer.secondary_credit_text')))
                        &bull;
                    @endif
                    @if(filled(config('branding.footer.secondary_credit_text')))
                        @if(filled(config('branding.footer.secondary_credit_url')))
                            <a href="{{ config('branding.footer.secondary_credit_url') }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-emerald-600 font-medium transition-colors">{{ config('branding.footer.secondary_credit_text') }}</a>
                        @else
                            <span class="text-slate-500 font-medium">{{ config('branding.footer.secondary_credit_text') }}</span>
                        @endif
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script>
        function setLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
