@php($brandUrl = $brandUrl ?? config('app.url'))
@php($brandName = $brandName ?? config('app.name'))
@php($brandTagline = $brandTagline ?? 'Connect · Learn · Build')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #101E33; border-radius: 18px 18px 0 0;">
  <tr>
    <td class="email-header" style="padding: 26px 32px;">
      <table role="presentation" cellpadding="0" cellspacing="0">
        <tr>
          <td width="40" style="width: 40px; vertical-align: middle;">
            <table role="presentation" cellpadding="0" cellspacing="0">
              <tr>
                <td style="width: 40px; height: 40px; background-color: #FF5C3D; border-radius: 11px; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 21px; font-weight: 700; line-height: 40px; text-align: center;">M</td>
              </tr>
            </table>
          </td>
          <td style="padding-left: 14px; vertical-align: middle;">
            <a href="{{ $brandUrl }}" style="display: block; text-decoration: none;">
              <span style="display: block; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.2px; line-height: 1.2; text-decoration: none;">{{ $brandName }}</span>
              <span style="display: block; margin-top: 3px; color: #FF8A72; font-family: Arial, Helvetica, sans-serif; font-size: 10px; font-weight: 700; letter-spacing: 1.8px; line-height: 1.4; text-decoration: none; text-transform: uppercase;">{{ $brandTagline }}</span>
            </a>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
