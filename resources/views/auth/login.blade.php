<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Benedicta School OS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-canvas font-sans text-ink antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10" aria-hidden="true">
        <div class="absolute -top-24 left-1/2 h-[30rem] w-[30rem] -translate-x-1/2 rounded-full bg-brand-400/20 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-emerald-300/10 blur-3xl"></div>
    </div>

    <div class="mx-auto flex min-h-dvh max-w-md flex-col justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-2.5">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-brand-400 via-brand-600 to-brand-800 text-xl font-black text-white shadow-soft">B</span>
            <span class="leading-tight text-left">
                <span class="block text-xl font-black tracking-tight">Benedicta</span>
                <span class="block text-[10px] font-black uppercase tracking-[0.22em] text-brand-700 dark:text-brand-300">School OS · CBC/CBE</span>
            </span>
        </a>

        <div class="rounded-3xl border border-line bg-surface p-6 shadow-pop sm:p-8">
            <h1 class="text-2xl font-black tracking-tight">Welcome back</h1>
            <p class="mt-1 text-sm font-semibold text-muted">Sign in to your school portal.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-[13px] font-bold text-rose-700 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-3.5">
                @csrf
                <div>
                    <label class="field-label" for="email">Email</label>
                    <input id="email" type="email" name="email" required autofocus value="{{ old('email') }}" class="field" placeholder="you@benedicta.sc.ke">
                </div>
                <div>
                    <label class="field-label" for="password">Password</label>
                    <input id="password" type="password" name="password" required class="field" placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 text-[12.5px] font-bold text-muted">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-brand-700 focus:ring-brand-500"> Remember me
                </label>
                <button type="submit" class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-700 text-[15px] font-black text-white press transition hover:bg-brand-800">Sign in</button>
            </form>

            <div class="mt-6 border-t border-line pt-4">
                <p class="mb-2 text-[10.5px] font-black uppercase tracking-widest text-faint">Demo accounts · password <span class="text-brand-700 dark:text-brand-300">password</span></p>
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ([
                        ['Admin','admin@benedicta.sc.ke'],
                        ['Bursar','bursar@benedicta.sc.ke'],
                        ['Teacher','teacher@benedicta.sc.ke'],
                        ['Parent','parent@benedicta.sc.ke'],
                        ['Student','student@benedicta.sc.ke'],
                    ] as [$label,$email])
                        <button type="button" data-fill="{{ $email }}" class="demo-fill rounded-xl border border-line bg-surface2/60 px-2.5 py-2 text-left text-[11.5px] font-extrabold text-ink press transition hover:border-brand-400">
                            {{ $label }}<span class="block truncate text-[10px] font-semibold text-faint">{{ $email }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <a href="{{ route('home') }}" class="mt-5 text-center text-[12.5px] font-bold text-muted hover:text-brand-700">← Back to site</a>
    </div>

    <script>
        document.querySelectorAll('.demo-fill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('email').value = btn.dataset.fill;
                document.getElementById('password').value = 'password';
                document.getElementById('email').focus();
            });
        });
    </script>
</body>
</html>
