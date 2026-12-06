<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>@yield('title', 'Something went wrong') · Meet with the Techies</title>
<style>
  :root { color-scheme: light; }
  * { box-sizing: border-box; }
  body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: #F4F6F8;
    color: #101E33;
    font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }
  .card {
    width: 100%;
    max-width: 460px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 40px 28px;
    text-align: center;
    box-shadow: 0 30px 80px -45px rgba(15, 23, 42, .35);
  }
  .brand { display: inline-flex; align-items: center; gap: 8px; font-weight: 800; font-size: 15px; letter-spacing: -.01em; }
  .dot { width: 10px; height: 10px; border-radius: 999px; background: #FF5C3D; }
  .code { margin-top: 28px; font-size: 80px; line-height: 1; font-weight: 900; letter-spacing: -.04em; color: #FF5C3D; }
  h1 { margin: 12px 0 0; font-size: 24px; font-weight: 800; }
  p { margin: 10px 0 0; color: #64748b; font-size: 15px; line-height: 1.6; }
  .actions { margin-top: 26px; display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
  a { display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; padding: 12px 20px; font-size: 14px; font-weight: 600; text-decoration: none; transition: background .15s ease, border-color .15s ease; }
  .home { background: #FF5C3D; color: #fff; }
  .home:hover { background: #e94f32; }
  .back { border: 1px solid #e2e8f0; color: #334155; }
  .back:hover { background: #f8fafc; }
</style>
</head>
<body>
  <main class="card">
    <span class="brand"><span class="dot"></span> Meet with the Techies</span>
    <div class="code">@yield('code')</div>
    <h1>@yield('title')</h1>
    <p>@yield('message')</p>
    <div class="actions">
      <a class="home" href="{{ url('/') }}">Go home</a>
      <a class="back" href="javascript:history.back()">Go back</a>
    </div>
  </main>
</body>
</html>
