<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · RealCRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-50 via-white to-teal-50 min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md">
    <div class="text-center mb-6">
      <div class="inline-flex w-12 h-12 rounded-xl bg-gradient-to-br from-purple-600 to-teal-600 items-center justify-center text-white font-bold text-lg mb-3">RC</div>
      <h1 class="text-2xl font-bold text-gray-900">RealCRM</h1>
      <p class="text-sm text-gray-500">Real Estate CRM Login</p>
    </div>
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
      @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif
      <form method="POST" action="/login" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email','builder@demo.com') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input type="password" name="password" value="password" required class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none">
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600">
          <input type="checkbox" name="remember" class="rounded border-gray-300"> Remember me
        </label>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-gradient-to-r from-purple-600 to-teal-600 text-white font-medium hover:opacity-90 transition">Sign in</button>
      </form>
      <div class="mt-6 pt-6 border-t border-gray-100 text-xs text-gray-500 space-y-1">
        <div class="font-semibold text-gray-700 mb-2">Demo accounts:</div>
        <div>Builder: <span class="font-mono text-gray-700">builder@demo.com</span> / password</div>
        <div>Agent: <span class="font-mono text-gray-700">agent@demo.com</span> / password</div>
      </div>
    </div>
  </div>
</body>
</html>
