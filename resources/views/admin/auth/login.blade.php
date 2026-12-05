<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In - Swimming Pool</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-cover bg-center bg-fixed px-4 py-10 text-slate-100"
    style="background-image: url('{{ asset('uploads/banners/images/1793975489.png') }}')">
    <div aria-hidden="true"
        class="fixed inset-0 bg-gradient-to-br from-slate-950/85 via-slate-950/75 to-[#0b2545]/80"></div>
    <main class="relative z-10 mx-auto flex min-h-[calc(100vh-5rem)] max-w-md flex-col justify-center">
        <a href="/" class="mb-6 text-center text-sm font-medium text-blue-200 hover:text-white">
            &larr; Back to Website
        </a>

        <section class="rounded-2xl border border-white/10 bg-white/95 p-8 text-slate-900 shadow-2xl backdrop-blur-md sm:p-10">
            <div class="mb-8 text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-700">Swimming Pool</p>
                <h1 class="mt-2 text-3xl font-bold text-[#0b2545]">Admin Sign In</h1>
                <p class="mt-2 text-sm text-slate-500">Sign in to manage your website.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="mb-1 font-semibold">Please check the following:</p>
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit', absolute: false) }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                        class="rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    Remember me
                </label>

                <button type="submit"
                    class="w-full rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Sign In
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Need an admin account?
                <a href="{{ route('admin.register') }}" class="font-semibold text-blue-700 hover:text-blue-900">Create one</a>
            </p>
        </section>
    </main>
</body>

</html>
