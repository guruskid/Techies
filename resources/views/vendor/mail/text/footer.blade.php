{{ $slot }}

Meet with the Techies
Website: {{ config('app.url') }}
About: {{ rtrim(config('app.url'), '/') }}/about
Privacy: {{ rtrim(config('app.url'), '/') }}/privacy-policy
Contact: {{ rtrim(config('app.url'), '/') }}/contact

© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
