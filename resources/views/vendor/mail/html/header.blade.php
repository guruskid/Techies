@props(['url'])
@php($brand = trim((string) $slot) ?: config('app.name'))
<tr>
<td class="header" align="center" style="padding: 0;">
<table class="header-inner email-shell" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="background-color: #101E33; border-radius: 18px 18px 0 0; width: 570px; max-width: 570px;">
<tr>
<td class="header-cell" style="padding: 26px 32px;">
<table role="presentation" cellpadding="0" cellspacing="0">
<tr>
<td width="40" style="width: 40px; vertical-align: middle;">
<table role="presentation" cellpadding="0" cellspacing="0">
<tr>
<td class="brand-mark" style="width: 40px; height: 40px; background-color: #FF5C3D; border-radius: 11px; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 21px; font-weight: 700; line-height: 40px; text-align: center;">M</td>
</tr>
</table>
</td>
<td style="padding-left: 14px; vertical-align: middle;">
<a href="{{ $url }}" style="display: block; text-decoration: none;">
<span class="brand-name" style="display: block; color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.2px; line-height: 1.2; text-decoration: none;">{{ $brand }}</span>
<span class="brand-tagline" style="display: block; margin-top: 3px; color: #FF8A72; font-family: Arial, Helvetica, sans-serif; font-size: 10px; font-weight: 700; letter-spacing: 1.8px; line-height: 1.4; text-decoration: none; text-transform: uppercase;">Connect &middot; Learn &middot; Build</span>
</a>
</td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>
