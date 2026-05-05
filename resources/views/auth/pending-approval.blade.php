<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-white via-gray-50 to-gray-100 flex flex-col justify-center items-center px-10 py-20">
        
        <div class="mb-12 text-center">
            <a href="/" class="text-4xl font-black uppercase tracking-tighter text-black">
                Dorm<span class="text-gray-500">Hub</span>
            </a>
            <p class="text-[8px] font-black uppercase tracking-[0.5em] text-gray-600 mt-4">Account Status</p>
        </div>

        <div class="w-full max-w-lg">
            <!-- Pending Approval Alert -->
            <div class="bg-gradient-to-br from-yellow-50 to-amber-50 border-l-8 border-black p-8 mb-8 rounded-xl shadow-xl">
                <div class="flex items-start gap-5">
                    <div class="flex-shrink-0 text-4xl">⏳</div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-black text-black mb-3">Account Pending Approval</h3>
                        <p class="text-sm text-gray-800 font-semibold mb-4 leading-relaxed">
                            Your account is pending admin verification. Please wait for approval before logging in. You will receive an email notification once your account has been approved.
                        </p>
                        
                        <div class="mt-6 bg-white p-4 rounded-lg border-2 border-black">
                            <p class="text-sm font-black text-black mb-3 uppercase tracking-wide">What's Happening:</p>
                            <ul class="list-disc list-inside text-sm text-gray-800 space-y-2 font-semibold">
                                <li>Your registration is being reviewed by our admin team</li>
                                <li>You'll receive an email at <strong>{{ session('email', 'your registered email') }}</strong> once approved</li>
                                <li>This usually takes 24-48 hours</li>
                            </ul>
                        </div>

                        <div class="mt-6 p-4 bg-gradient-to-r from-gray-100 to-white rounded-lg border-l-4 border-black">
                            <p class="text-sm text-gray-800 font-semibold">In the meantime, feel free to explore our <a href="/" class="text-black font-black underline hover:no-underline\">homepage</a> or contact support if you have any questions.</p>
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- Back to Home Button -->
            <div class="text-center">
                <a href="/" class="inline-block bg-black hover:bg-gradient-to-r hover:from-black hover:to-gray-800 text-white py-3.5 px-8 rounded-xl text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-lg transform hover:scale-105">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
