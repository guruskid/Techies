<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<title>{{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light">
<style>
@media only screen and (max-width: 620px) {
    .email-shell {
        width: 100% !important;
        max-width: 100% !important;
    }

    .header-inner {
        border-radius: 0 !important;
    }

    .inner-body {
        border-radius: 0 !important;
    }

    .header-cell {
        padding: 22px 20px !important;
    }

    .content-cell {
        padding: 28px 22px 32px !important;
    }

    .footer-cell {
        padding: 24px 22px 28px !important;
    }

    .button {
        width: 100% !important;
        text-align: center !important;
    }

    h1 {
        font-size: 20px !important;
    }
}
</style>
{!! $head ?? '' !!}
</head>
<body>

<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center" style="padding: 32px 16px;">
<table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
{!! $header ?? '' !!}

<!-- Email Body -->
<tr>
<td class="body" width="100%" cellpadding="0" cellspacing="0" style="border: hidden !important;">
<table class="inner-body email-shell" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="width: 570px; max-width: 570px; background-color: #ffffff; border-color: #E2E8F0; border-radius: 0 0 18px 18px; border-style: solid; border-width: 0 1px 1px; box-shadow: 0 18px 40px -24px rgba(16, 30, 51, 0.35); margin: 0 auto;">
<!-- Body content -->
<tr>
<td class="content-cell" style="max-width: 100vw; padding: 36px 40px 40px;">
{!! Illuminate\Mail\Markdown::parse($slot) !!}

{!! $subcopy ?? '' !!}
</td>
</tr>
</table>
</td>
</tr>

{!! $footer ?? '' !!}
</table>
</td>
</tr>
</table>
</body>
</html>
