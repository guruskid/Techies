@extends('layouts.app')
@section('title', $user->name.' · '.$year.' Wrapped')
@section('meta_description', \Illuminate\Support\Str::limit($user->name.'’s '.$year.' year in review with Meet with the Techies: '.$report['persona']['title'].'. '.$report['persona']['tagline'], 155))
@section('canonical', route('wrapped.public', ['username' => $profile->username, 'year' => $year]))
@section('og_type', 'profile')
@if($profile->avatar)
  @section('og_image', asset($profile->avatar))
@endif
@section('content')
@php
  $persona = $report['persona'];
  $stats = $report['stats'];
  $months = $report['months'];
  $peak = max($months) ?: 1;
  $firstName = \Illuminate\Support\Str::of($user->name)->before(' ');

  $primaryStats = [
    ['label' => 'Events attended', 'value' => $stats['attended']],
    ['label' => 'Connections made', 'value' => $stats['connections']],
    ['label' => 'Community posts', 'value' => $stats['community']],
    ['label' => 'Articles published', 'value' => $stats['articles']],
    ['label' => 'Projects showcased', 'value' => $stats['projects']],
    ['label' => 'Certificates earned', 'value' => $stats['certificates']],
  ];

  $highlightLabels = [
    'events' => 'Events joined',
    'articles' => 'Articles published',
    'chapters' => 'Chapters joined',
    'certificates' => 'Certificates earned',
    'talks' => 'Talks submitted',
    'community' => 'Lounge posts',
    'projects' => 'Projects showcased',
  ];
@endphp

<div class="bg-[#101E33]">
  <div class="relative overflow-hidden">
    <div class="absolute inset-0 tech-grid opacity-20" aria-hidden="true"></div>
    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#FF5C3D]/25 blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-5xl mx-auto px-4 py-12 sm:py-16 text-white">
      <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#FF8A72]">{{ $year }} Wrapped</p>

      <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-5">
        @if($profile->avatar)
          <img src="{{ asset($profile->avatar) }}" alt="" class="h-20 w-20 rounded-full border-2 border-white/25 object-cover">
        @else
          <span class="flex h-20 w-20 items-center justify-center rounded-full border-2 border-white/25 bg-white/10 font-display text-2xl font-bold" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        @endif
        <div>
          <h1 class="font-display text-3xl sm:text-4xl font-extrabold leading-tight">{{ $user->name }}’s {{ $year }}</h1>
          <p class="mt-2 text-slate-200">{{ $profile->professional_title ?: 'Meet with the Techies member' }}</p>
        </div>
      </div>

      <div class="mt-8 grid gap-4 sm:grid-cols-[auto_1fr] sm:items-center rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur">
        <span class="text-5xl" aria-hidden="true">{{ $persona['emoji'] }}</span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#FF8A72]">Persona</p>
          <p class="mt-1 font-display text-2xl font-bold">{{ $persona['title'] }}</p>
          <p class="mt-1 text-sm text-slate-200">{{ $persona['tagline'] }}</p>
        </div>
      </div>

      @if(count($years) > 1)
        <nav class="mt-6 flex flex-wrap items-center gap-2" aria-label="Choose a year">
          @foreach($years as $option)
            <a href="{{ route('wrapped.public', ['username' => $profile->username, 'year' => $option]) }}" @if($option === $year) aria-current="page" @endif class="rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ $option === $year ? 'bg-[#FF5C3D] text-white' : 'border border-white/20 text-slate-200 hover:bg-white/10' }}">{{ $option }}</a>
          @endforeach
        </nav>
      @endif
    </div>
  </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10 pb-16 space-y-8">
  <section aria-labelledby="numbers-h">
    <h2 id="numbers-h" class="font-display text-2xl font-extrabold text-[#101E33]">The numbers</h2>
    <p class="mt-1 text-sm text-slate-500">{{ $stats['total'] }} moments of activity across the year.</p>

    <div class="mt-4 grid grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach($primaryStats as $stat)
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <p class="font-display text-3xl font-extrabold {{ $stat['value'] > 0 ? 'text-[#FF5C3D]' : 'text-slate-300' }}">{{ $stat['value'] }}</p>
          <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</p>
        </div>
      @endforeach
    </div>
  </section>

  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="persona-h">
    <div class="flex items-start gap-4">
      <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FF5C3D]/10 text-2xl" aria-hidden="true">{{ $persona['emoji'] }}</span>
      <div>
        <h2 id="persona-h" class="font-display text-xl font-bold text-[#101E33]">{{ $persona['title'] }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $persona['description'] }}</p>
        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Member since {{ $report['member_since'] ?? 'this year' }}</p>
      </div>
    </div>
  </section>

  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="months-h">
    <h2 id="months-h" class="font-display text-xl font-bold text-[#101E33]">The year, month by month</h2>
    <div class="mt-6 flex items-end gap-1.5 sm:gap-2 h-32" role="img" aria-label="Monthly activity for {{ $year }}">
      @foreach($months as $month => $count)
        @php
          $height = $count > 0 ? max(8, (int) round(($count / $peak) * 100)) : 4;
        @endphp
        <div class="flex flex-1 flex-col items-center justify-end gap-1.5 h-full">
          <div class="w-full rounded-t-md {{ $count > 0 ? 'bg-[#FF5C3D]' : 'bg-slate-100' }}" style="height: {{ $height }}%"></div>
          <span class="text-[9px] sm:text-[10px] font-medium uppercase text-slate-400">{{ \Illuminate\Support\Carbon::create($year, $month, 1)->format('M') }}</span>
        </div>
      @endforeach
    </div>
  </section>

  @if(collect($report['highlights'])->contains(fn ($items) => count($items) > 0))
    <section aria-labelledby="highlights-h">
      <h2 id="highlights-h" class="font-display text-2xl font-extrabold text-[#101E33]">The highlights</h2>
      <div class="mt-4 grid gap-4 md:grid-cols-2">
        @foreach($report['highlights'] as $key => $items)
          @if(count($items) > 0)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-[#C23A1F]">{{ $highlightLabels[$key] ?? ucfirst($key) }}</h3>
              <ul class="mt-3 divide-y divide-slate-100">
                @foreach($items as $item)
                  <li class="py-2.5 first:pt-0 last:pb-0">
                    @if($item['url'])
                      <a href="{{ $item['url'] }}" class="font-semibold text-[#101E33] hover:text-[#C23A1F] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5C3D] rounded">{{ $item['title'] }}</a>
                    @else
                      <span class="font-semibold text-[#101E33]">{{ $item['title'] }}</span>
                    @endif
                    @if($item['meta'])
                      <p class="mt-0.5 text-xs text-slate-500">{{ $item['meta'] }}</p>
                    @endif
                  </li>
                @endforeach
              </ul>
            </div>
          @endif
        @endforeach
      </div>
    </section>
  @endif

  <section class="overflow-hidden rounded-2xl bg-[#101E33] p-6 sm:p-8 text-white shadow-xl">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#FF8A72]">Meet with the Techies</p>
        <h2 class="mt-2 font-display text-2xl font-extrabold">Build your own {{ $year }} Wrapped</h2>
        <p class="mt-2 max-w-xl text-sm text-slate-300">Join the community, show up, share what you know, and finish the year with a story worth sharing.</p>
      </div>
      <div class="flex shrink-0 flex-wrap gap-2">
        <a href="{{ route('members.show', $profile->username) }}" class="rounded-lg border border-white/25 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">View full profile</a>
        <a href="{{ route('register') }}" class="rounded-lg bg-[#FF5C3D] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Join the community</a>
      </div>
    </div>
  </section>
</div>
@endsection
