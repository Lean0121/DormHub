<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-white via-gray-50 to-gray-100 flex flex-col justify-center items-center px-10 py-20">
        
        <div class="mb-12 text-center">
            <a href="/" class="text-4xl font-black uppercase tracking-tighter text-black">
                Dorm<span class="text-gray-500">Hub</span>
            </a>
            <p class="text-[8px] font-black uppercase tracking-[0.5em] text-gray-600 mt-4">Member Login</p>
        </div>

        <div class="w-full max-w-sm bg-white pt-16 pb-20 px-10 rounded-2xl shadow-2xl border-2 border-black hover:shadow-3xl transition">
    
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 p-3 text-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-5">
                    
                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="example@mail.com"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="block">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-2 border-black text-black shadow-sm focus:ring-black font-bold" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="ms-2 text-[9px] font-black uppercase tracking-widest text-gray-700">{{ __('Remember me') }}</span>
                        </label>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-3 rounded-full text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-lg mb-10 transform hover:scale-105">
                        Log In
                    </button>
                </div>
            </form>

            <div class="text-center space-y-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[9px] font-black uppercase tracking-widest text-gray-700 hover:text-black transition block">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                
                <div class="pt-2 border-t border-gray-300">
                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-700 mt-3">No account yet? <a href="{{ route('register') }}" class="text-black border-b-2 border-black pb-0.5 ml-1 font-bold hover:text-gray-600\">Sign up</a></p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
