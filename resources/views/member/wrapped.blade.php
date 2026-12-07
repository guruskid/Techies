@extends('layouts.app')
@section('title', $year.' Wrapped · Meet with the Techies')
@section('meta_description', 'Your '.$year.' year in review with Meet with the Techies.')
@section('content')
@include('partials.member-nav')
@php
  $profile = $user->profile;
  $persona = $report['persona'];
  $stats = $report['stats'];
  $months = $report['months'];
  $peak = max($months) ?: 1;
  $firstName = \Illuminate\Support\Str::of($user->name)->before(' ');

  $primaryStats = [
    ['label' => 'Events registered', 'value' => $stats['events']],
    ['label' => 'Events attended', 'value' => $stats['attended']],
    ['label' => 'Connections made', 'value' => $stats['connections']],
    ['label' => 'Community posts', 'value' => $stats['community']],
    ['label' => 'Articles published', 'value' => $stats['articles']],
    ['label' => 'Projects showcased', 'value' => $stats['projects']],
    ['label' => 'Certificates earned', 'value' => $stats['certificates']],
    ['label' => 'Opportunities pursued', 'value' => $stats['opportunities']],
  ];

  $highlightLabels = [
    'events' => 'Events you joined',
    'articles' => 'Articles you published',
    'chapters' => 'Chapters you joined',
    'certificates' => 'Certificates earned',
    'talks' => 'Talks you submitted',
    'community' => 'Lounge posts',
    'projects' => 'Projects showcased',
  ];
@endphp

<div class="bg-[#101E33]">
  <div class="relative overflow-hidden">
    <div class="absolute inset-0 tech-grid opacity-20" aria-hidden="true"></div>
    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#FF5C3D]/25 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -left-24 bottom-0 h-64 w-64 rounded-full bg-[#FF5C3D]/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-5xl mx-auto px-4 py-12 sm:py-16 text-white">
      <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#FF8A72]">Your year in review</p>
          <h1 class="mt-3 font-display text-4xl sm:text-5xl font-extrabold leading-tight">
            {{ $year }} Wrapped
          </h1>
          <p class="mt-3 text-lg text-slate-200">
            {{ $firstName }}, this is what your year with the community looked like.
          </p>
        </div>
        @if($profile?->avatar)
          <img src="{{ asset($profile->avatar) }}" alt="" class="h-16 w-16 sm:h-20 sm:w-20 rounded-full border-2 border-white/25 object-cover">
        @else
          <span class="flex h-16 w-16 sm:h-20 sm:w-20 items-center justify-center rounded-full border-2 border-white/25 bg-white/10 font-display text-2xl font-bold" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        @endif
      </div>

      <div class="mt-8 grid gap-4 sm:grid-cols-[auto_1fr] sm:items-center rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur">
        <span class="text-5xl" aria-hidden="true">{{ $persona['emoji'] }}</span>
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#FF8A72]">Your {{ $year }} persona</p>
          <p class="mt-1 font-display text-2xl font-bold">{{ $persona['title'] }}</p>
          <p class="mt-1 text-sm text-slate-200">{{ $persona['tagline'] }}</p>
        </div>
      </div>

      @if(count($years) > 1)
        <nav class="mt-6 flex flex-wrap items-center gap-2" aria-label="Choose a year">
          @foreach($years as $option)
            <a href="{{ route('wrapped.show', $option) }}" @if($option === $year) aria-current="page" @endif class="rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ $option === $year ? 'bg-[#FF5C3D] text-white' : 'border border-white/20 text-slate-200 hover:bg-white/10' }}">{{ $option }}</a>
          @endforeach
        </nav>
      @endif
    </div>
  </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10 pb-16 space-y-8">
  {{-- Headline numbers --}}
  <section aria-labelledby="numbers-h">
    <div class="flex items-end justify-between gap-4">
      <div>
        <h2 id="numbers-h" class="font-display text-2xl font-extrabold text-[#101E33]">The numbers</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $stats['total'] }} moments of activity across the year.</p>
      </div>
      @if($report['busiest_month'])
        <p class="text-right text-sm text-slate-500">
          Busiest month<br><span class="font-display text-lg font-bold text-[#101E33]">{{ $report['busiest_month']['name'] }}</span>
        </p>
      @endif
    </div>

    <div class="mt-4 grid grid-cols-2 lg:grid-cols-4 gap-3">
      @foreach($primaryStats as $stat)
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <p class="font-display text-3xl font-extrabold {{ $stat['value'] > 0 ? 'text-[#FF5C3D]' : 'text-slate-300' }}">{{ $stat['value'] }}</p>
          <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</p>
        </div>
      @endforeach
    </div>

    <div class="mt-3 flex flex-wrap gap-2">
      @foreach([
        'Chapters joined' => $stats['chapters'],
        'Talks submitted' => $stats['talks'],
        'Mentorships' => $stats['mentorship'],
        'Introductions' => $stats['introductions'],
        'Grants applied' => $stats['grants'],
        'Referrals' => $stats['referrals'],
        'Lounge replies' => $stats['replies'],
      ] as $label => $value)
        <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600">
          {{ $label }} <span class="rounded-full bg-[#101E33] px-2 py-0.5 text-[10px] font-bold text-white">{{ $value }}</span>
        </span>
      @endforeach
    </div>
  </section>

  {{-- Persona --}}
  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="persona-h">
    <div class="flex items-start gap-4">
      <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FF5C3D]/10 text-2xl" aria-hidden="true">{{ $persona['emoji'] }}</span>
      <div>
        <h2 id="persona-h" class="font-display text-xl font-bold text-[#101E33]">{{ $persona['title'] }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $persona['description'] }}</p>
        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
          Member since {{ $report['member_since'] ?? 'this year' }}
          @if($report['top_skill']) · {{ $report['top_skill'] }} @endif
          @if($report['top_interest']) · {{ $report['top_interest'] }} @endif
        </p>
      </div>
    </div>
  </section>

  {{-- Monthly rhythm --}}
  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="months-h">
    <h2 id="months-h" class="font-display text-xl font-bold text-[#101E33]">Your year, month by month</h2>
    <p class="mt-1 text-sm text-slate-500">Every event, article, post and connection you made.</p>

    <div class="mt-6 flex items-end gap-1.5 sm:gap-2 h-36" role="img" aria-label="Monthly activity for {{ $year }}">
      @foreach($months as $month => $count)
        @php
          $height = $count > 0 ? max(8, (int) round(($count / $peak) * 100)) : 4;
        @endphp
        <div class="flex flex-1 flex-col items-center justify-end gap-1.5 h-full">
          <span class="text-[10px] font-semibold {{ $count > 0 ? 'text-[#101E33]' : 'text-transparent' }}">{{ $count }}</span>
          <div class="w-full rounded-t-md {{ $count > 0 ? 'bg-[#FF5C3D]' : 'bg-slate-100' }}" style="height: {{ $height }}%"></div>
          <span class="text-[9px] sm:text-[10px] font-medium uppercase text-slate-400">{{ \Illuminate\Support\Carbon::create($year, $month, 1)->format('M') }}</span>
        </div>
      @endforeach
    </div>
  </section>

  {{-- Highlights --}}
  @if(collect($report['highlights'])->contains(fn ($items) => count($items) > 0))
    <section aria-labelledby="highlights-h">
      <h2 id="highlights-h" class="font-display text-2xl font-extrabold text-[#101E33]">The highlights</h2>
      <p class="mt-1 text-sm text-slate-500">The moments worth remembering.</p>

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
  @else
    <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
      <p class="font-display text-lg font-bold text-[#101E33]">Your story is still being written</p>
      <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Join an event, write an article or say hello in the lounge. Next year's Wrapped will have more to celebrate.</p>
      <div class="mt-5 flex flex-wrap justify-center gap-2">
        <a href="{{ route('events') }}" class="rounded-lg bg-[#FF5C3D] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Find an event</a>
        <a href="{{ route('lounge.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-[#101E33] hover:bg-slate-50">Visit the lounge</a>
      </div>
    </section>
  @endif

  {{-- Share --}}
  <section class="overflow-hidden rounded-2xl bg-[#101E33] p-6 sm:p-8 text-white shadow-xl" aria-labelledby="share-h">
    <div class="flex flex-col lg:flex-row lg:items-center gap-6">
      <div class="flex-1">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#FF8A72]">Share your year</p>
        <h2 id="share-h" class="mt-2 font-display text-2xl font-extrabold">Show the community what you built</h2>

        @if($shareUrl)
          <p class="mt-2 text-sm text-slate-300">Your public Wrapped page is live. Anyone with the link can see your {{ $year }} highlights.</p>
          <div class="mt-4 flex flex-col sm:flex-row gap-2" x-data="{ copied: false }">
            <input value="{{ $shareUrl }}" readonly aria-label="Your public Wrapped link" class="w-full rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-xs text-white">
            <button type="button" @click="navigator.clipboard.writeText('{{ $shareUrl }}'); copied = true; setTimeout(() => copied = false, 1600)" class="shrink-0 rounded-lg bg-[#FF5C3D] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
              <span x-text="copied ? 'Copied' : 'Copy link'">Copy link</span>
            </button>
          </div>
        @elseif(! $user->hasActiveMembership())
          <p class="mt-2 text-sm text-slate-300">A public Wrapped page is a paid-member benefit. Activate your membership to publish your profile and share your year.</p>
          <a href="{{ route('membership.show') }}" class="mt-4 inline-flex rounded-lg bg-[#FF5C3D] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Activate membership</a>
        @else
          <p class="mt-2 text-sm text-slate-300">Make your profile public to publish this Wrapped page. Visibility is a paid-member benefit you have already unlocked.</p>
          <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex rounded-lg bg-[#FF5C3D] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Make my profile public</a>
        @endif
      </div>

      @if($user->hasActiveMembership())
        <div class="shrink-0 rounded-xl border border-white/20 bg-white/5 px-5 py-4 text-center">
          <p class="text-3xl font-extrabold">{{ $report['profile_completion'] }}%</p>
          <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Profile complete</p>
          @if($report['profile_completion'] < 100)
            <a href="{{ route('profile.edit') }}" class="mt-2 inline-block text-xs font-semibold text-[#FF8A72] hover:underline">Finish it</a>
          @endif
        </div>
      @endif
    </div>
  </section>

  <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
    <a href="{{ route('dashboard') }}" class="font-semibold text-[#C23A1F] hover:underline">Back to dashboard</a>
    <a href="{{ route('passport.show') }}" class="text-slate-500 hover:text-[#101E33]">View your all-time passport</a>
  </div>
</div>
@endsection
