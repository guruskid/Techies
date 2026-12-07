@php
  $persona = $report['persona'];
  $stats = $report['stats'];
  $firstName = \Illuminate\Support\Str::of($member->name)->before(' ');
  $cta = $shareUrl ?: route('wrapped.show', $report['year']);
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
YOUR {{ $report['year'] }} WRAPPED

{{ $firstName }}, this is what your year with the community looked like.

YOUR PERSONA: {{ $persona['title'] }}
{{ $persona['tagline'] }}

THE NUMBERS
- Events attended: {{ $stats['attended'] }}
- Connections made: {{ $stats['connections'] }}
- Community posts: {{ $stats['community'] }}
- Articles published: {{ $stats['articles'] }}
- Projects showcased: {{ $stats['projects'] }}
- Certificates earned: {{ $stats['certificates'] }}

{{ $persona['description'] }}
@php($featured = collect($report['highlights'])->filter(fn ($items) => count($items) > 0)->take(3))
@if($featured->isNotEmpty())

THE HIGHLIGHTS
@foreach($featured as $key => $items)
{{ strtoupper($highlightLabels[$key] ?? ucfirst($key)) }}
@foreach(array_slice($items, 0, 3) as $item)
- {{ $item['title'] }}@if($item['meta']) ({{ $item['meta'] }})@endif

@endforeach
@endforeach
@endif

View your {{ $report['year'] }} Wrapped: {{ $cta }}
@if($shareUrl)

Your public Wrapped page is live. Share it with your network:
{{ $shareUrl }}
@endif

You are receiving this because you are an active Meet with the Techies member.
Manage your email preferences: {{ route('profile.edit') }}

{{ config('app.name') }} · {{ route('home') }}
