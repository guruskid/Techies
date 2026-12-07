<tr>
<td class="footer" align="center" style="padding: 0;">
<table class="footer-inner email-shell" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="width: 570px; max-width: 570px;">
<tr>
<td class="footer-cell" align="center" style="padding: 26px 32px 30px;">
<p class="footer-brand" style="margin: 0 0 6px; color: #101E33; font-family: Arial, Helvetica, sans-serif; font-size: 13px; font-weight: 700; letter-spacing: 0.2px; line-height: 1.5; text-align: center;">Meet with the Techies</p>
<p style="margin: 0 0 14px; color: #7C8CA5; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.6; text-align: center;">{{ Illuminate\Mail\Markdown::parse($slot ?: 'Connecting developers, designers, founders, students and hubs across Nigeria.') }}</p>
<p style="margin: 0 0 16px; color: #7C8CA5; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.6; text-align: center;">
<a href="{{ config('app.url') }}" style="color: #C23A1F; font-weight: 600; text-decoration: none;">Website</a>
<span style="color: #CBD5E1;">&nbsp;&middot;&nbsp;</span>
<a href="{{ rtrim(config('app.url'), '/') }}/about" style="color: #C23A1F; font-weight: 600; text-decoration: none;">About</a>
<span style="color: #CBD5E1;">&nbsp;&middot;&nbsp;</span>
<a href="{{ rtrim(config('app.url'), '/') }}/privacy-policy" style="color: #C23A1F; font-weight: 600; text-decoration: none;">Privacy</a>
<span style="color: #CBD5E1;">&nbsp;&middot;&nbsp;</span>
<a href="{{ rtrim(config('app.url'), '/') }}/contact" style="color: #C23A1F; font-weight: 600; text-decoration: none;">Contact</a>
</p>
<p style="margin: 0; color: #94A3B8; font-family: Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.6; text-align: center;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
</td>
</tr>
</table>
</td>
</tr>
