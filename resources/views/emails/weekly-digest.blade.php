<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light">
  <title>Your weekly digest · {{ config('app.name') }}</title>
  <style>
    @media only screen and (max-width: 620px) {
      .email-shell { width: 100% !important; max-width: 100% !important; }
      .email-header { padding: 22px 20px !important; }
      .email-content-cell { padding: 28px 22px 32px !important; }
      .email-footer-cell { padding: 24px 22px 28px !important; }
      .digest-title { font-size: 23px !important; }
      .digest-button { width: 100% !important; text-align: center !important; }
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
            <td class="email-content-cell" style="background-color: #ffffff; border: 1px solid #E2E8F0; border-top: 0; border-radius: 0 0 18px 18px; box-shadow: 0 18px 40px -24px rgba(16, 30, 51, 0.35); padding: 34px 36px 38px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #475569;">
              <p style="margin: 0 0 8px; color: #FF5C3D; font-size: 11px; font-weight: 700; letter-spacing: 1.8px; line-height: 1.4; text-transform: uppercase;">Weekly digest</p>
              <h1 class="digest-title" style="margin: 0 0 10px; color: #101E33; font-size: 26px; font-weight: 700; line-height: 1.25;">Hello {{ $member->name }},</h1>
              <p style="margin: 0 0 4px; color: #475569; font-size: 15px; line-height: 1.65;">Here is what is happening across the community this week.</p>

              @if($events->isNotEmpty())
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                  <tr>
                    <td style="padding-bottom: 12px;">
                      <p style="margin: 0; color: #FF5C3D; font-size: 11px; font-weight: 700; letter-spacing: 1.6px; line-height: 1.4; text-transform: uppercase;">Upcoming events</p>
                    </td>
                  </tr>
                  @foreach($events as $event)
                    <tr>
                      <td style="border-top: 1px solid #EEF2F7; padding: 14px 0;">
                        <a href="{{ route('events.show', $event->slug) }}" style="color: #101E33; font-size: 15px; font-weight: 700; line-height: 1.4; text-decoration: none;">{{ $event->title }}</a>
                        <p style="margin: 5px 0 0; color: #64748B; font-size: 13px; line-height: 1.5;">
                          {{ $event->start_date->format('D, M j, Y') }}
                          @if($event->start_time) at {{ $event->start_time }} @endif
                          @if($event->is_online) &middot; Online @elseif($event->city) &middot; {{ $event->city }} @endif
                        </p>
                      </td>
                    </tr>
                  @endforeach
                </table>
              @endif

              @if($articles->isNotEmpty())
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                  <tr>
                    <td style="padding-bottom: 12px;">
                      <p style="margin: 0; color: #FF5C3D; font-size: 11px; font-weight: 700; letter-spacing: 1.6px; line-height: 1.4; text-transform: uppercase;">Latest articles</p>
                    </td>
                  </tr>
                  @foreach($articles as $article)
                    <tr>
                      <td style="border-top: 1px solid #EEF2F7; padding: 14px 0;">
                        <a href="{{ route('articles.show', $article) }}" style="color: #101E33; font-size: 15px; font-weight: 700; line-height: 1.4; text-decoration: none;">{{ $article->title }}</a>
                        <p style="margin: 5px 0 0; color: #64748B; font-size: 13px; line-height: 1.5;">
                          {{ $article->topicLabel() }}
                          @if($article->author) &middot; {{ $article->author->name }} @endif
                        </p>
                      </td>
                    </tr>
                  @endforeach
                </table>
              @endif

              @if($opportunities->isNotEmpty())
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                  <tr>
                    <td style="padding-bottom: 12px;">
                      <p style="margin: 0; color: #FF5C3D; font-size: 11px; font-weight: 700; letter-spacing: 1.6px; line-height: 1.4; text-transform: uppercase;">Open opportunities</p>
                    </td>
                  </tr>
                  @foreach($opportunities as $opportunity)
                    <tr>
                      <td style="border-top: 1px solid #EEF2F7; padding: 14px 0;">
                        <a href="{{ route('opportunities.show', $opportunity->slug) }}" style="color: #101E33; font-size: 15px; font-weight: 700; line-height: 1.4; text-decoration: none;">{{ $opportunity->title }}</a>
                        <p style="margin: 5px 0 0; color: #64748B; font-size: 13px; line-height: 1.5;">
                          {{ $opportunity->organization ?: 'MWTT opportunity' }}
                          @if($opportunity->location) &middot; {{ $opportunity->location }} @endif
                        </p>
                      </td>
                    </tr>
                  @endforeach
                </table>
              @endif

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 32px;">
                <tr>
                  <td align="center">
                    <a class="digest-button" href="{{ route('home') }}" style="display: inline-block; background-color: #FF5C3D; border-radius: 10px; color: #ffffff; font-size: 14px; font-weight: 700; letter-spacing: 0.2px; padding: 14px 28px; text-decoration: none;">Visit the community</a>
                  </td>
                </tr>
              </table>

              <p style="margin: 30px 0 0; padding-top: 22px; border-top: 1px solid #E2E8F0; color: #7C8CA5; font-size: 12px; line-height: 1.6;">
                You are receiving this because you opted in to the weekly digest.
                <a href="{{ route('profile.edit') }}" style="color: #C23A1F; font-weight: 600; text-decoration: none;">Change your email preferences</a>.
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
