<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<title>{{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<style>
@media only screen and (max-width: 600px) {
.inner-body {
width: 100% !important;
}
.footer {
width: 100% !important;
}
}
@media only screen and (max-width: 500px) {
.button {
width: 100% !important;
}
}

/* СТИЛИ ДЛЯ ТВОИХ ЦВЕТОВ */
body {
    background-color: #1a1a2e !important;
    font-family: Arial, sans-serif;
}

.wrapper {
    background-color: #1a1a2e !important;
}

.inner-body {
    background-color: #2a2a4a !important;
    border-radius: 16px !important;
    border: 1px solid #3a3a5a !important;
}

.content-cell {
    color: #ffffff !important;
    padding: 30px !important;
}

a {
    color: #c8b88a !important;
    text-decoration: none !important;
}

a:hover {
    color: #d4c49a !important;
    text-decoration: underline !important;
}

/* КНОПКА */
.button {
    background-color: #c8b88a !important;
    color: #1a1a2e !important;
    padding: 12px 24px !important;
    border-radius: 9999px !important;
    font-weight: bold !important;
    text-decoration: none !important;
    display: inline-block !important;
}

.button:hover {
    background-color: #d4c49a !important;
}
</style>
{!! $head ?? '' !!}
</head>
<body>

<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation" bgcolor="#1a1a2e">
<tr>
<td align="center">
<table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
{!! $header ?? '' !!}

<!-- Email Body -->
<tr>
<td class="body" width="100%" cellpadding="0" cellspacing="0" style="border: hidden !important;">
<table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="background-color: #2a2a4a; border-radius: 16px; border: 1px solid #3a3a5a;">
<!-- Body content -->
<tr>
<td class="content-cell" style="color: #ffffff; padding: 30px;">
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