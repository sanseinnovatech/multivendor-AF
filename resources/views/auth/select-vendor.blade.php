<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pilih Vendor</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
  <div class="w-full max-w-md bg-white shadow rounded-2xl p-6">
    <h1 class="text-xl font-semibold mb-4">Masuk ke Dashboard</h1>

    @if ($tenants->isEmpty())
      <div class="text-sm text-red-600">Belum ada vendor aktif. Tambahkan tenant terlebih dahulu.</div>
    @else
      <form method="POST" action="{{ route('login.selector.post') }}" class="space-y-4">
        @csrf
        <label class="block text-sm font-medium">Pilih Vendor</label>
        <select name="vendor" class="w-full border rounded-lg p-2">
          @foreach ($tenants as $t)
            <option value="{{ $t->code }}">{{ $t->name }} ({{ $t->code }})</option>
          @endforeach
        </select>

        @error('vendor')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg py-2 font-medium">
          Lanjutkan ke Login Vendor
        </button>
      </form>

      <div class="mt-4">
        <a href="{{ route('central.login') }}"
           class="w-full inline-flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg py-2 font-medium">
          Masuk sebagai Admin Pusat
        </a>
      </div>

      <p class="mt-3 text-xs text-gray-500">
        Setelah memilih, kamu akan diarahkan ke <code>/{vendor}/login</code>.
      </p>
    @endif
  </div>
</body>
</html>
