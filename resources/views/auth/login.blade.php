@extends('layouts.app')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
  <div class="max-w-5xl w-full grid md:grid-cols-2 gap-0 bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
    <div class="auth-brand-panel hidden md:flex flex-col justify-between bg-[#101E33] text-white p-10">
      <div>
        <img src="{{ asset('images/logo-light.svg') }}" alt="Meet with the Techies" class="h-9 w-auto">
        <h2 class="mt-8 text-3xl font-bold leading-tight">Welcome back to the community.</h2>
        <p class="mt-4 text-slate-300">Connect with techies, discover hubs, join events and find opportunities.</p>
      </div>
      <div class="text-sm text-slate-400">© {{ date('Y') }} Meet with the Techies</div>
    </div>
    <div class="p-10">
      <h1 class="font-display text-2xl font-extrabold text-[#101E33]">Login to your account</h1>
      <p class="mt-1 text-slate-500 text-sm">Enter your credentials to continue.</p>

      @if(session('status'))
        <div class="mt-4 p-3 rounded-lg bg-green-50 border border-green-100 text-green-700 text-sm" role="status">
          {{ session('status') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        @if($errors->any())
          <div class="rounded-lg bg-red-50 border border-red-100 p-3 text-sm text-red-700" role="alert">
            <ul class="list-disc list-inside">
              @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
          </div>
        @endif

        <div>
          <label for="email" class="block text-xs font-medium text-slate-500 mb-1">Email address</label>
          <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#FF5C3D]" required>
          @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="password" class="block text-xs font-medium text-slate-500 mb-1">Password</label>
          <input id="password" name="password" type="password" autocomplete="current-password" class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#FF5C3D]" required>
          @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2 text-slate-500"><input type="checkbox" name="remember" class="rounded"> Remember me</label>
          <a href="{{ route('password.request') }}" class="text-[#FF5C3D] hover:underline">Forgot password?</a>
        </div>
        <button class="w-full px-6 py-3 bg-[#FF5C3D] text-white rounded-lg font-semibold hover:opacity-90 transition">Login</button>
      </form>
      <p class="mt-6 text-sm text-slate-500 text-center">Don't have an account? <a href="{{ route('register') }}" class="text-[#FF5C3D] font-medium hover:underline">Join the Community</a></p>
    </div>
  </div>
</div>
@endsection
