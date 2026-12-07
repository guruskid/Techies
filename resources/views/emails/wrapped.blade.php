@php
  $persona = $report['persona'];
  $stats = $report['stats'];
  $highlights = collect($report['highlights']);
  $cta = $shareUrl ?: route('wrapped.show', $report['year']);
  $firstName = \Illuminate\Support\Str::of($member->name)->before(' ');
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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light">
  <title>Your {{ $report['year'] }} Wrapped · {{ config('app.name') }}</title>
  <style>
    @media only screen and (max-width: 620px) {
      .email-shell { width: 100% !important; max-width: 100% !important; }
      .email-header { padding: 22px 20px !important; }
      .email-content-cell { padding: 28px 22px 32px !important; }
      .email-footer-cell { padding: 24px 22px 28px !important; }
      .wrapped-title { font-size: 26px !important; }
      .wrapped-button { width: 100% !important; text-align: center !important; }
      .wrapped-stat { display: block !important; width: 100% !important; padding: 0 0 12px !important; }
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #eef2f7; -webkit-text-size-adjust: none;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #eef2f7; margin: 0; padding: 0;">
    <tr>
      <td align="center" style="padding: 32px 16px;">
        <table role="presentation" class="email-shell" width="600" cellpadding="0" cellspacing="0" style="width: 600px; max-width: 600px;">
          <tr>
            <td>
              @include('emails.partials.header', ['brandUrl' => route('home')])
            </td>
          </tr>
          <tr>
            <td class="email-content-cell" style="background-color: #101E33; border-left: 1px solid #101E33; border-right: 1px solid #101E33; padding: 34px 36px 30px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
              <p style="margin: 0 0 10px; color: #FF8A72; font-size: 11px; font-weight: 700; letter-spacing: 1.8px; line-height: 1.4; text-transform: uppercase;">Your year in review</p>
              <h1 class="wrapped-title" style="margin: 0 0 12px; color: #ffffff; font-size: 32px; font-weight: 700; line-height: 1.15;">{{ $report['year'] }} Wrapped</h1>
              <p style="margin: 0; color: #CBD5E1; font-size: 15px; line-height: 1.65;">{{ $firstName }}, this is what your year with the community looked like.</p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 24px; background-color: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18); border-radius: 12px;">
                <tr>
                  <td style="padding: 16px 18px; vertical-align: middle; width: 52px; font-size: 34px; line-height: 1;">{{ $persona['emoji'] }}</td>
                  <td style="padding: 16px 18px 16px 0; vertical-align: middle;">
                    <p style="margin: 0; color: #FF8A72; font-size: 10px; font-weight: 700; letter-spacing: 1.6px; line-height: 1.4; text-transform: uppercase;">Your persona</p>
                    <p style="margin: 3px 0 0; color: #ffffff; font-size: 20px; font-weight: 700; line-height: 1.3;">{{ $persona['title'] }}</p>
                    <p style="margin: 4px 0 0; color: #CBD5E1; font-size: 13px; line-height: 1.5;">{{ $persona['tagline'] }}</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td class="email-content-cell" style="background-color: #ffffff; border: 1px solid #E2E8F0; border-top: 0; border-radius: 0 0 18px 18px; box-shadow: 0 18px 40px -24px rgba(16, 30, 51, 0.35); padding: 32px 36px 36px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #475569;">
              <p style="margin: 0 0 16px; color: #101E33; font-size: 16px; font-weight: 700; line-height: 1.4;">The numbers</p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 8px 16px 0; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['attended'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Events attended</p>
                  </td>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 8px 16px; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['connections'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Connections</p>
                  </td>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 0 16px 8px; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['community'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Community posts</p>
                  </td>
                </tr>
                <tr>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 8px 0 0; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['articles'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Articles</p>
                  </td>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 8px; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['projects'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Projects</p>
                  </td>
                  <td class="wrapped-stat" width="33.33%" style="padding: 0 0 0 8px; vertical-align: top;">
                    <p style="margin: 0; color: #FF5C3D; font-size: 28px; font-weight: 700; line-height: 1.1;">{{ $stats['certificates'] }}</p>
                    <p style="margin: 4px 0 0; color: #64748B; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; line-height: 1.4; text-transform: uppercase;">Certificates</p>
                  </td>
                </tr>
              </table>

              <p style="margin: 8px 0 0; padding-top: 20px; border-top: 1px solid #EEF2F7; color: #475569; font-size: 14px; line-height: 1.65;">{{ $persona['description'] }}</p>

              @php($featured = $highlights->filter(fn ($items) => count($items) > 0)->take(3))
              @if($featured->isNotEmpty())
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 26px;">
                  <tr>
                    <td style="padding-bottom: 10px;">
                      <p style="margin: 0; color: #FF5C3D; font-size: 11px; font-weight: 700; letter-spacing: 1.6px; line-height: 1.4; text-transform: uppercase;">The highlights</p>
                    </td>
                  </tr>
                  @foreach($featured as $key => $items)
                    <tr>
                      <td style="border-top: 1px solid #EEF2F7; padding: 13px 0;">
                        <p style="margin: 0 0 4px; color: #94A3B8; font-size: 10px; font-weight: 700; letter-spacing: 1.2px; line-height: 1.4; text-transform: uppercase;">{{ $highlightLabels[$key] ?? ucfirst($key) }}</p>
                        @foreach(array_slice($items, 0, 3) as $item)
                          @if($item['url'])
                            <a href="{{ $item['url'] }}" style="color: #101E33; font-size: 14px; font-weight: 600; line-height: 1.5; text-decoration: none;">{{ $item['title'] }}</a>
                          @else
                            <span style="color: #101E33; font-size: 14px; font-weight: 600; line-height: 1.5;">{{ $item['title'] }}</span>
                          @endif
                          @if($item['meta'])
                            <span style="color: #94A3B8; font-size: 12px;">&middot; {{ $item['meta'] }}</span>
                          @endif
                          @if(! $loop->last)<br>@endif
                        @endforeach
                      </td>
                    </tr>
                  @endforeach
                </table>
              @endif

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                <tr>
                  <td align="center">
                    <a class="wrapped-button" href="{{ $cta }}" style="display: inline-block; background-color: #FF5C3D; border-radius: 10px; color: #ffffff; font-size: 14px; font-weight: 700; letter-spacing: 0.2px; padding: 14px 28px; text-decoration: none;">View your {{ $report['year'] }} Wrapped</a>
                  </td>
                </tr>
              </table>

              @if($shareUrl)
                <p style="margin: 16px 0 0; text-align: center; color: #94A3B8; font-size: 12px; line-height: 1.6;">Your public Wrapped page is live. Share it with your network.</p>
              @endif

              <p style="margin: 28px 0 0; padding-top: 20px; border-top: 1px solid #E2E8F0; color: #7C8CA5; font-size: 12px; line-height: 1.6;">
                You are receiving this because you are an active Meet with the Techies member.
                <a href="{{ route('profile.edit') }}" style="color: #C23A1F; font-weight: 600; text-decoration: none;">Manage your email preferences</a>.
              </p>
            </td>
          </tr>
          <tr>
            <td>
              @include('emails.partials.footer')
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
