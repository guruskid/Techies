<!DOCTYPE html>
<html lang="en">
<head>
  @php($account = $account ?? null)
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light">
  <title>{{ $account?->fromName() ?? config('app.name') }}</title>
  <style>
    @media only screen and (max-width: 620px) {
      .email-shell { width: 100% !important; max-width: 100% !important; }
      .email-header { padding: 22px 20px !important; }
      .email-content-cell { padding: 28px 22px 32px !important; }
      .email-footer-cell { padding: 24px 22px 28px !important; }
      .email-content h1 { font-size: 20px !important; }
      .email-content .email-button { width: 100% !important; text-align: center !important; }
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
              @include('emails.partials.header', ['brandUrl' => config('app.url')])
            </td>
          </tr>
          <tr>
            <td class="email-content-cell" style="background-color: #ffffff; border: 1px solid #E2E8F0; border-top: 0; border-radius: 0 0 18px 18px; box-shadow: 0 18px 40px -24px rgba(16, 30, 51, 0.35); padding: 34px 36px 38px;">
              <div class="email-content" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 15px; line-height: 1.65; color: #475569;">
                {!! $content !!}
              </div>
            </td>
          </tr>
          <tr>
            <td>
              @include('emails.partials.footer', ['account' => $account ?? null])
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
