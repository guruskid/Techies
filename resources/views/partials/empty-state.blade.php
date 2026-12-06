@php
  $focus = $focus ?? 'focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5C3D] focus-visible:ring-offset-2';
  $actions = $actions ?? [];
  $chips = $chips ?? [];
  $points = $points ?? [];
  $styles = [
    'primary' => 'bg-[#FF5C3D] text-white hover:bg-[#e94f32]',
    'secondary' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
  ];
  $iconPaths = [
    'calendar' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    'members' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-2.13a4 4 0 11-8 0 4 4 0 018 0zm4 0a3 3 0 11-6 0 3 3 0 016 0z',
    'briefcase' => 'M21 13.26A24 24 0 0112 15c-3.18 0-6.22-.62-9-1.74M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    'pen' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 012.83 2.83L11.83 15H9v-2.83l8.59-8.59z',
    'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
    'sparkles' => 'M13 3l1.9 5.1L20 10l-5.1 1.9L13 17l-1.9-5.1L6 10l5.1-1.9L13 3zM5 15v4m-2-2h4',
  ];
  $iconPath = $iconPaths[$icon ?? 'sparkles'] ?? $iconPaths['sparkles'];
@endphp

<div class="relative overflow-hidden rounded-2xl border border-dashed border-slate-200 bg-[#F9FAFC] p-6 sm:p-8">
  <div class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full bg-[#FF5C3D]/5 blur-2xl" aria-hidden="true"></div>

  <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center">
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#C23A1F]" aria-hidden="true">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconPath }}"/>
      </svg>
    </span>
    <div class="min-w-0">
      <p class="font-display text-base font-bold text-[#101E33]">{{ $title }}</p>
      <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $copy }}</p>
    </div>
  </div>

  @if($chips !== [])
    <div class="relative mt-4 flex flex-wrap gap-2 sm:pl-16">
      @foreach($chips as $chip)
        <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-600">{{ $chip }}</span>
      @endforeach
    </div>
  @endif

  @if($points !== [])
    <ul class="relative mt-4 grid gap-2 text-sm text-slate-600 sm:grid-cols-2 sm:pl-16">
      @foreach($points as $point)
        <li class="flex items-start gap-2">
          <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#C23A1F]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span>{{ $point }}</span>
        </li>
      @endforeach
    </ul>
  @endif

  @if($actions !== [])
    <div class="relative mt-5 flex flex-wrap gap-2 sm:pl-16">
      @foreach($actions as $action)
        <a href="{{ $action['url'] }}"
           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition {{ $styles[$action['style'] ?? 'primary'] ?? $styles['primary'] }} {{ $focus }}">{{ $action['label'] }}</a>
      @endforeach
    </div>
  @endif
</div>
