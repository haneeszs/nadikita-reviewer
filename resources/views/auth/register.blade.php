<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/nadikita-motion.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NadiKita | Create Reviewer Account</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Fraunces"', 'serif'],
                    },
                    colors: {
                        'nk-cream': '#FAF6F0',
                        'nk-white': '#FFFFFF',
                        'nk-soft-peach': '#FDE8DC',
                        'nk-peach': '#F4A27E',
                        'nk-sage': '#8FA88B',
                        'nk-olive': '#3A4634',
                        'nk-coral': '#D96B52',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F6F2EC] text-nk-olive font-sans antialiased min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-lg">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 justify-center">
                <span class="w-3.5 h-3.5 rounded-full bg-nk-coral inline-block"></span>
                <h1 class="text-4xl font-serif font-bold tracking-tight text-nk-olive">NadiKita</h1>
            </div>
            <p class="text-xs uppercase tracking-widest text-nk-olive/60 font-semibold mt-2">
                Third-Party Reviewer Portal
            </p>
        </div>

        <!-- Register Card -->
        <div class="bg-nk-white p-10 rounded-3xl border border-[#E6DDD3] shadow-sm">
            <h2 class="text-3xl font-serif font-bold text-nk-olive">Create Account</h2>
           <!-- <p class="text-[15px] text-nk-olive/70 mt-1.5 mb-7">Register for authorized child welfare monitoring access.</p> -->

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-nk-coral/15 border border-nk-coral text-nk-olive text-sm">
                    <p class="font-bold text-nk-coral mb-1">Please fix the following:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-nk-olive/85">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-5 text-base">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold mb-2">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="e.g. Sarah Ahmad" required autofocus
                           class="w-full px-4 py-3 rounded-xl bg-nk-cream border {{ $errors->has('name') ? 'border-nk-coral' : 'border-nk-sage/50' }} focus:border-nk-olive focus:outline-none transition">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold mb-2">Official Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="reviewer@nadikita.org" required
                           class="w-full px-4 py-3 rounded-xl bg-nk-cream border {{ $errors->has('email') ? 'border-nk-coral' : 'border-nk-sage/50' }} focus:border-nk-olive focus:outline-none transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-2">Password (Min. 8 characters)</label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                               placeholder="Create a strong password" required
                               class="w-full px-4 py-3 pr-14 rounded-xl bg-nk-cream border {{ $errors->has('password') ? 'border-nk-coral' : 'border-nk-sage/50' }} focus:border-nk-olive focus:outline-none transition">
                        <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-4 flex items-center text-sm font-semibold text-nk-olive/60 hover:text-nk-olive">
                            Show
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold mb-2">Confirm Password</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Re-enter your password" required
                               class="w-full px-4 py-3 pr-14 rounded-xl bg-nk-cream border border-nk-sage/50 focus:border-nk-olive focus:outline-none transition">
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-4 flex items-center text-sm font-semibold text-nk-olive/60 hover:text-nk-olive">
                            Show
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-nk-olive text-nk-white text-base font-semibold hover:bg-nk-olive/90 transition shadow-sm mt-2">
                    Register 
                </button>
            </form>

            <p class="text-center text-sm text-nk-olive/70 mt-7">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-nk-coral hover:underline"> Sign in here</a>
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        }
    </script>

</body>
</html>