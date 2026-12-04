<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - KEQO Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 h-screen flex justify-center items-center">

    <div class="flex w-full h-full bg-white shadow-lg overflow-hidden">
        
        <!-- SISI KIRI: Panel Branding (Gelap) dengan KEQO Admin di Tengah -->
        <div class="hidden lg:flex lg:w-5/12 bg-[#0b0f19] text-white flex-col items-center justify-center p-12 relative">
            <div class="flex items-center space-x-3 text-center">
                <svg class="w-10 h-10 text-indigo-500 fill-current" viewBox="0 0 24 24">
                    <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <h1 class="font-extrabold text-4xl tracking-wide text-white">KEQO Admin</h1>
            </div>
        </div>

        <!-- SISI KANAN: Form Sign Up -->
        <div class="w-full lg:w-7/12 flex items-center justify-center p-8 bg-white">
            <div class="max-w-md w-full bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Create an Account</h2>
                <p class="text-sm text-gray-500 mb-6">Sign up to begin your enterprise trial or join a cluster.</p>

                <form action="#" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1.5">Full Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent" placeholder="Ahmad Rizal">
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1.5">Work Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent" placeholder="arizal@keqo.internal">
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="passwordInput" name="password" required class="w-full pl-4 pr-10 py-2.5 bg-white border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent" placeholder="••••••••••••">
                            
                            <!-- Ikon Mata SVG Password -->
                            <button type="button" onclick="togglePassword('passwordInput', 'eyeIcon1')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg id="eyeIcon1" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1.5">Confirm Password</label>
                        <div class="relative">
                            <input type="password" id="confirmPasswordInput" name="password_confirmation" required class="w-full pl-4 pr-10 py-2.5 bg-white border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent" placeholder="••••••••••••">
                            
                            <!-- Ikon Mata SVG Confirm Password -->
                            <button type="button" onclick="togglePassword('confirmPasswordInput', 'eyeIcon2')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg id="eyeIcon2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center mb-6">
                        <input type="checkbox" id="terms" required class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="terms" class="ml-2 text-xs text-gray-600">I agree to the <a href="#" class="text-indigo-600 hover:underline">Terms of Service & Privacy Policy</a></label>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-xl transition text-sm flex items-center justify-center space-x-2 shadow-lg shadow-indigo-200">
                        <span>Create Account</span>
                    </button>
                </form>

                <p class="text-center text-xs text-gray-500 mt-6">
                    Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login</a>
                </p>

            </div>
        </div>

    </div>

    <!-- Script JavaScript untuk Toggle Show/Hide Password -->
    <script>
        function togglePassword(inputId, iconId) {
            const inputField = document.getElementById(inputId);
            const iconElement = document.getElementById(iconId);
            
            if (inputField.type === 'password') {
                inputField.type = 'text';
                iconElement.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a8.959 8.959 0 013.682-.793c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18"/>
                `;
            } else {
                inputField.type = 'password';
                iconElement.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        }
    </script>
</body>
</html>