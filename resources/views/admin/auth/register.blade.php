<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign Up - Swimming Pool</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-cover bg-center bg-fixed px-4 py-10 text-slate-100"
    style="background-image: url('{{ asset('uploads/banners/images/1793975489.png') }}')">
    <div aria-hidden="true"
        class="fixed inset-0 bg-gradient-to-br from-slate-950/85 via-slate-950/75 to-[#0b2545]/80"></div>
    <main class="relative z-10 mx-auto flex min-h-[calc(100vh-5rem)] max-w-md flex-col justify-center">
        <section class="rounded-2xl border border-white/10 bg-white/95 p-8 text-slate-900 shadow-2xl backdrop-blur-md sm:p-10">
            <div class="mb-8 text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-700">Swimming Pool</p>
                <h1 class="mt-2 text-3xl font-bold text-[#0b2545]">Create Admin Account</h1>
                <p class="mt-2 text-sm text-slate-500">Use your admin security key to register.</p>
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

            <form method="POST" action="{{ route('admin.register.submit', absolute: false) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="admin_key" class="mb-1.5 block text-sm font-medium">Admin Security Key</label>
                    <input id="admin_key" name="admin_key" type="password" required autocomplete="off"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Create Account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already registered?
                <a href="{{ route('admin.login') }}" class="font-semibold text-blue-700 hover:text-blue-900">Sign in</a>
            </p>
        </section>
    </main>
</body>

</html>
