<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengurus — RT Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
    <h1 class="text-2xl font-bold text-slate-900 text-center">RT Pro Admin</h1>
    <p class="text-sm text-slate-500 text-center mt-1">Masuk sebagai Ketua RT, Sekretaris, atau Bendahara</p>

    @if($errors->any())
        <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Kata Sandi</label>
            <input type="password" name="password" required
                   class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <button type="submit" class="w-full rounded-lg bg-teal-600 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
            Masuk
        </button>
    </form>

    <div class="mt-6 rounded-lg bg-slate-50 p-3 text-xs text-slate-600 border border-slate-200">
        <div class="font-semibold text-slate-700">Akun Demo:</div>
        <div>Ketua RT: <code>ketua@rtpro.demo</code> / <code>Demo1234!</code></div>
        <div>Bendahara: <code>bendahara@rtpro.demo</code> / <code>Demo1234!</code></div>
    </div>
</div>
</body>
</html>
