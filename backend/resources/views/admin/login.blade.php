<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengurus — RT Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex">
<div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-teal-700 via-teal-800 to-slate-900 text-white p-12 flex-col justify-between">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center font-extrabold text-lg">RT</div>
        <span class="text-xl font-bold tracking-tight">RT Pro</span>
    </div>
    <div class="max-w-md space-y-6">
        <h2 class="text-4xl font-extrabold leading-tight">Kelola Administrasi RT/RW Lebih Cepat & Transparan.</h2>
        <p class="text-teal-100/90 text-base leading-relaxed">
            Satu dashboard terpadu untuk data warga terenkripsi, persetujuan surat pengantar QR, pembukuan iuran & kas, serta pengaduan warga.
        </p>
        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/15 text-xs">
            <div>
                <div class="font-bold text-lg text-white">UUID v7</div>
                <div class="text-teal-200/80">Multi-Tenant Aman</div>
            </div>
            <div>
                <div class="font-bold text-lg text-white">QR Verify</div>
                <div class="text-teal-200/80">Anti Pemalsuan</div>
            </div>
            <div>
                <div class="font-bold text-lg text-white">UU PDP</div>
                <div class="text-teal-200/80">NIK Terenkripsi</div>
            </div>
        </div>
    </div>
    <div class="text-xs text-teal-200/70">&copy; {{ date('Y') }} RT Pro — SaaS Administrasi RT/RW</div>
</div>

<div class="flex-1 flex items-center justify-center p-6 sm:p-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm ring-1 ring-slate-200/80 p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk Panel Pengurus</h1>
            <p class="text-sm text-slate-500 mt-1">Gunakan akun Ketua RT, Sekretaris, atau Bendahara.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="ketua@rtpro.demo"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Kata Sandi</label>
                <input id="password" type="password" name="password" required placeholder="••••••••"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none transition">
            </div>
            <button type="submit" class="w-full rounded-xl bg-teal-600 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 rounded-xl bg-slate-50 p-4 border border-slate-200/80">
            <div class="text-xs font-semibold text-slate-700 mb-2">Isi Otomatis Akun Demo:</div>
            <div class="flex gap-2">
                <button type="button" onclick="fillDemo('ketua@rtpro.demo', 'Demo1234!')"
                        class="flex-1 rounded-lg bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-teal-500 hover:text-teal-700 transition">
                    Ketua RT
                </button>
                <button type="button" onclick="fillDemo('bendahara@rtpro.demo', 'Demo1234!')"
                        class="flex-1 rounded-lg bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-teal-500 hover:text-teal-700 transition">
                    Bendahara
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
</body>
</html>
