@extends('layouts.app')
@section('title', 'My spotlight · Meet with the Techies')
@section('content')
@include('partials.member-nav')
@php
  $input = 'w-full rounded-lg border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#FF5C3D]';
  $label = 'block text-sm font-medium text-slate-700 mb-1';
  $focus = 'focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5C3D] focus-visible:ring-offset-2';
@endphp

<div class="mx-auto max-w-3xl px-4 py-8">
  <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#C23A1F]">Member spotlight</p>
  <h1 class="mt-2 font-display text-3xl font-extrabold text-[#101E33]">Your story, in your words</h1>
  <p class="mt-2 text-sm leading-relaxed text-slate-600">Every member is entitled to one spotlight. Tell us what you built, learned or achieved — an admin reviews it before it appears on the homepage.</p>

  @if($spotlight)
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="spotlight-status-h">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 id="spotlight-status-h" class="font-display text-lg font-bold text-[#101E33]">Your spotlight</h2>
        @if($spotlight->is_published)
          <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">Published · {{ $spotlight->month }}</span>
        @else
          <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Awaiting review · {{ $spotlight->month }}</span>
        @endif
      </div>
      <blockquote class="mt-4 border-l-2 border-[#FF5C3D] pl-4 font-display text-lg font-bold text-[#101E33]">“{{ $spotlight->quote }}”</blockquote>
      <p class="mt-3 text-sm text-slate-600">{{ $spotlight->achievement }}</p>

      @if($spotlight->is_published)
        <p class="mt-5 text-sm text-slate-500">Your spotlight is live on the homepage. It stays here as your one member spotlight.</p>
      @else
        <p class="mt-5 text-sm text-slate-500">You can still edit it while it is being reviewed.</p>
        <form method="POST" action="{{ route('spotlight.update') }}" class="mt-4 space-y-4 border-t border-slate-100 pt-5">
          @csrf
          @method('PATCH')
          @if($errors->any())
            <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">
              @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
          @endif
          <div>
            <label for="quote" class="{{ $label }}">Your quote</label>
            <textarea id="quote" name="quote" rows="3" maxlength="1000" required class="{{ $input }}">{{ old('quote', $spotlight->quote) }}</textarea>
          </div>
          <div>
            <label for="achievement" class="{{ $label }}">What did you achieve?</label>
            <textarea id="achievement" name="achievement" rows="3" maxlength="1000" required class="{{ $input }}">{{ old('achievement', $spotlight->achievement) }}</textarea>
          </div>
          <button type="submit" class="rounded-lg bg-[#FF5C3D] px-5 py-2.5 text-sm font-semibold text-white {{ $focus }}">Update my spotlight</button>
        </form>
      @endif
    </section>
  @elseif(! $eligible)
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="spotlight-ready-h">
      <h2 id="spotlight-ready-h" class="font-display text-lg font-bold text-[#101E33]">Unlock your spotlight</h2>
      <p class="mt-2 text-sm text-slate-600">Complete at least 80% of your profile and do at least one community activity. Once you qualify, this page opens for your one spotlight.</p>
      <ul class="mt-5 space-y-2">
        @foreach($requirements as $requirement)
          <li>
            <a href="{{ $requirement['url'] }}" class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2.5 text-sm transition hover:border-[#FF5C3D]/40 {{ $focus }}">
              <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold {{ $requirement['done'] ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $requirement['done'] ? '✓' : '·' }}</span>
              <span class="{{ $requirement['done'] ? 'text-slate-500 line-through' : 'text-slate-700' }}">{{ $requirement['label'] }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </section>
  @else
    <form method="POST" action="{{ route('spotlight.store') }}" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      @csrf
      @if($errors->any())
        <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">
          @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
      @endif
      <div>
        <label for="quote" class="{{ $label }}">Your quote</label>
        <textarea id="quote" name="quote" rows="3" maxlength="1000" required placeholder="What would you tell a member who is just starting out?" class="{{ $input }}">{{ old('quote') }}</textarea>
        <p class="mt-1 text-xs text-slate-500">Up to 1000 characters.</p>
      </div>
      <div>
        <label for="achievement" class="{{ $label }}">What did you achieve?</label>
        <textarea id="achievement" name="achievement" rows="3" maxlength="1000" required placeholder="A talk you gave, a role you landed, a project you shipped..." class="{{ $input }}">{{ old('achievement') }}</textarea>
      </div>
      <p class="text-xs text-slate-500">You can submit this once. An admin reviews it before publishing.</p>
      <button type="submit" class="rounded-lg bg-[#FF5C3D] px-5 py-2.5 text-sm font-semibold text-white {{ $focus }}">Submit my spotlight</button>
    </form>
  @endif
</div>
@endsection
