<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/nadikita-motion.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NadiKita | Sign In</title>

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
                Third-Party Reviewer Website
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-nk-white p-10 rounded-3xl border border-[#E6DDD3] shadow-sm">
            <h2 class="text-3xl font-serif font-bold text-nk-olive">Welcome Back</h2>
            <!-- <p class="text-[15px] text-nk-olive/70 mt-1.5 mb-7">Sign in to review welfare alerts and audit logs.</p> -->

            <!-- Logout / Status Banner -->
            @if(session('status'))
                <div class="mb-6 p-4 rounded-xl bg-nk-sage/20 border border-nk-sage text-nk-olive text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Wrong Password / Authentication Error Alert -->
            @if($errors->has('auth_failed') || $errors->has('email') || $errors->has('password'))
                <div class="mb-6 p-4 rounded-xl bg-nk-coral/15 border border-nk-coral text-nk-olive text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-nk-coral shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <div>
                        <p class="font-bold text-nk-coral">Sign In Failed</p>
                        <p class="text-nk-olive/85 mt-0.5 leading-relaxed">
                            {{ $errors->first('auth_failed') ?: ($errors->first('email') ?: $errors->first('password')) }}
                        </p>
                    </div>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5 text-base">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold mb-2">Reviewer Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="reviewer@nadikita.org" required autofocus
                           class="w-full px-4 py-3 rounded-xl bg-nk-cream border {{ $errors->has('auth_failed') || $errors->has('email') ? 'border-nk-coral focus:border-nk-coral' : 'border-nk-sage/50 focus:border-nk-olive' }} focus:outline-none transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••" required
                               class="w-full px-4 py-3 pr-14 rounded-xl bg-nk-cream border {{ $errors->has('auth_failed') || $errors->has('password') ? 'border-nk-coral focus:border-nk-coral' : 'border-nk-sage/50 focus:border-nk-olive' }} focus:outline-none transition">
                        <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-4 flex items-center text-sm font-semibold text-nk-olive/60 hover:text-nk-olive">
                            Show
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm pt-1">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer text-nk-olive/80">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-nk-sage text-nk-olive focus:ring-nk-olive">
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-nk-olive text-nk-white text-base font-semibold hover:bg-nk-olive/90 transition shadow-sm">
                    Sign In
                </button>
            </form>

            <!-- Privacy Notice -->
          <!--  <div class="mt-7 px-4 py-3 rounded-xl bg-[#EFE9E0] border border-[#E2D8CC] text-xs leading-relaxed">
                <p class="font-semibold text-nk-olive flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-nk-sage inline-block"></span>
                    Privacy Guard &amp; Audit Enabled
                </p>
                <p class="text-nk-olive/70 mt-1">All sign-in attempts and record reviews are logged and cannot be change.</p>
            </div> -->

            <p class="text-center text-sm text-nk-olive/70 mt-7">
                Don't have a reviewer account?
                <a href="{{ route('register') }}" class="font-bold text-nk-coral hover:underline"> Create an account</a>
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