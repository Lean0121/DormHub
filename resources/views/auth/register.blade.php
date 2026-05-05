<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-white via-gray-50 to-gray-100 flex flex-col justify-center items-center px-10 py-20">
        
        <div class="mb-12 text-center">
            <a href="/" class="text-4xl font-black uppercase tracking-tighter text-black">
                Dorm<span class="text-gray-500">Hub</span>
            </a>
            <p class="text-[8px] font-black uppercase tracking-[0.5em] text-gray-600 mt-4">Member Registration</p>
        </div>

        <div class="w-full max-w-sm bg-white pt-16 pb-20 px-10 rounded-2xl shadow-2xl border-2 border-black hover:shadow-3xl transition">
    
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <x-auth-session-status class="mb-4" :status="session('status')" />
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <div class="space-y-5">
                    
                    <div>
                        <label for="name" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Full Name</label>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus placeholder="Enter full name"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required placeholder="example@mail.com"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="contact_number" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Contact Number</label>
                        <input id="contact_number" type="text" name="contact_number" :value="old('contact_number')" required placeholder="09123456789"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                    </div>

                    <div>
                        <label for="role" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Register As</label>
                        <select id="role" name="role" required 
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-[10px] font-black uppercase tracking-widest py-3 px-5 transition-all duration-300 appearance-none">
                            <option value="" disabled selected>Select Role</option>
                            <option value="tenant">Tenant</option>
                            <option value="owner">Dorm Owner</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Password</label>
                        <input id="password" type="password" name="password" required placeholder="••••••••"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[9px] font-black uppercase tracking-widest text-black mb-2 ml-5">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="••••••••"
                            class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-3 rounded-full text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-lg mb-10 transform hover:scale-105">
                        Create Account
                    </button>
                </div>
        </form>

                <div class="text-center border-t border-gray-300 pt-4">
                        <a href="{{ route('login') }}" class="text-[9px] font-black uppercase tracking-widest text-gray-700 hover:text-black transition">
                            Already registered? <span class="text-black border-b-2 border-black pb-0.5 ml-1 font-bold\">Log in</span>
                        </a>
                    </div>
</div>
        </div>
    </div>
</x-guest-layout>