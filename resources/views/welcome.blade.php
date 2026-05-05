<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DormHub | Smart Boarding House Management</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,600,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white text-black font-sans" x-data="{ showLogin: false, showRegister: false }">

    <nav class="bg-white text-black py-4 w-full border-b border-gray-100 relative z-50">
        <div class="px-6 lg:px-12 flex justify-between items-center">
            <div class="flex items-center">
                <div class="text-2xl font-black uppercase tracking-tighter me-12 flex-shrink-0">
                    Dorm<span class="text-gray-300 pe-4">Hub</span> 
                </div>
            </div>

            <div class="flex items-center space-x-8 text-[10px] font-black uppercase tracking-[0.2em]">
                <button @click="showLogin = !showLogin" class="flex items-center hover:text-gray-600">Login</button>
                <button @click="showRegister = !showRegister" class="flex items-center border border-black px-5 py-2 hover:bg-black hover:text-white transition">Register</button>
            </div>
        </div>
    </nav>

    <header class="relative bg-black w-full min-h-[500px] lg:min-h-[600px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0 grayscale opacity-40">
            <img src="{{ asset('Images/Calapan_City.jpg') }}" alt="DormHub Background" class="w-full h-full object-cover">
        </div>

        <div class="absolute inset-y-0 left-0 w-full lg:w-[45%] bg-black lg:skew-x-[-7deg] lg:origin-bottom-left z-10 transition-all duration-500"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-20 w-full py-20 flex">
            <div class="w-full md:w-2/3 lg:w-1/2 p-0 text-white">
                <p class="text-[10px] font-black tracking-[0.4em] text-gray-400 mb-6 uppercase">Oriental Mindoro :: Calapan City</p>
                <h1 class="text-5xl lg:text-7xl font-black leading-[0.9] mb-12 uppercase tracking-tighter">
                    Welcome to <br> <span class="text-gray-400 font-light italic">DormHub.</span>
                </h1>
                
                <p class="text-sm font-light leading-relaxed max-w-md text-gray-300 mb-14">
                    The Smart Boarding House Management Suite for modern tenants and property owners. Secure your space and optimize your listings in one smart platform.
                </p>

                <div class="mt-auto">
                    <button @click="showRegister = true" class="bg-white text-black px-12 py-4.5 text-[12px] font-black uppercase tracking-[0.3em] rounded-lg border border-white hover:bg-black hover:text-white hover:border-black transition-all duration-300 shadow-2xl inline-block">
                         🏠 Get Started Now
                    </button>
                </div>
            </div>
        </div>
    </header>

    <section class="relative z-30 mt-24 py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-16">
            <div class="text-center group p-10 bg-white border border-gray-100 hover:border-black transition duration-300">
                <div class="text-4xl mb-6">📍</div>
                <h4 class="text-sm font-black uppercase tracking-[0.2em] mb-4">Wide Selection</h4>
                <p class="text-xs text-gray-400 leading-relaxed max-w-[250px] mx-auto uppercase tracking-wider">Choose from diverse fleet of well-maintained rooms and dorms.</p>
            </div>

            <div class="text-center group p-10 bg-white border border-gray-100 hover:border-black transition duration-300">
                <div class="text-4xl mb-6">₱</div>
                <h4 class="text-sm font-black uppercase tracking-[0.2em] mb-4">Affordable Rates</h4>
                <p class="text-xs text-gray-400 leading-relaxed max-w-[250px] mx-auto uppercase tracking-wider">Competitive pricing with no hidden fees.</p>
            </div>

            <div class="text-center group p-10 bg-white border border-gray-100 hover:border-black transition duration-300">
                <div class="text-4xl mb-6">🛡️</div>
                <h4 class="text-sm font-black uppercase tracking-[0.2em] mb-4">Verified Properties</h4>
                <p class="text-xs text-gray-400 leading-relaxed max-w-[250px] mx-auto uppercase tracking-wider">All properties are checked for your peace of mind.</p>
            </div>
        </div>
    </section>

    <!-- Login Modal -->
    <div x-show="showLogin" @click.self="showLogin = false" class="fixed inset-0 bg-white bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8" @click.stop>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-black text-black uppercase">Log In</h2>
                <button @click="showLogin = false" class="text-gray-400 hover:text-black text-2xl">×</button>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 p-3 text-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="example@mail.com">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Password</label>
                    <input type="password" name="password" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="••••••••">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="rounded border-2 border-black text-black shadow-sm focus:ring-black font-bold">
                    <span class="ms-2 text-[9px] font-black uppercase tracking-widest text-gray-700">Remember me</span>
                </div>

                <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-3 rounded-full text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-lg">
                    Log In
                </button>

                <div class="text-center pt-2 border-t border-gray-300">
                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-700 mt-3">No account? <button type="button" @click="showLogin = false; showRegister = true" class="text-black border-b-2 border-black pb-0.5 ml-1 font-bold hover:text-gray-600">Sign up</button></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div x-show="showRegister" @click.self="showRegister = false" class="fixed inset-0 bg-white bg-opacity-50 z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8 my-8" @click.stop>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-black text-black uppercase">Register</h2>
                <button @click="showRegister = false" class="text-gray-400 hover:text-black text-2xl">×</button>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Full Name</label>
                    <input type="text" name="name" required autofocus class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="Enter full name">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Email</label>
                    <input type="email" name="email" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="example@mail.com">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Contact Number</label>
                    <input type="text" name="contact_number" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="09123456789">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Register As</label>
                    <select name="role" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-[10px] font-black uppercase tracking-widest py-3 px-5 transition-all duration-300 appearance-none">
                        <option value="" disabled selected>Select Role</option>
                        <option value="tenant">Tenant</option>
                        <option value="owner">Dorm Owner</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Password</label>
                    <input type="password" name="password" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="••••••••">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-widest text-black mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-gradient-to-r from-gray-50 to-white border-2 border-black rounded-full focus:bg-white focus:ring-2 focus:ring-black text-xs py-3 px-5 transition-all duration-300 placeholder:text-gray-400 font-semibold" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-3 rounded-full text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-lg mt-6">
                    Create Account
                </button>

                <div class="text-center border-t border-gray-300 pt-4">
                    <a href="javascript:void(0)" @click="showRegister = false; showLogin = true" class="text-[9px] font-black uppercase tracking-widest text-gray-700 hover:text-black transition">
                        Already registered? <span class="text-black border-b-2 border-black pb-0.5 ml-1 font-bold">Log in</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
