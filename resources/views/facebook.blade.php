<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Facebook &amp; Lấy tài khoản quảng cáo</title>
    @vite('resources/js/app.js')
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            margin: 0;
            padding: 0;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div id="facebook-app"></div>

    <script>
        window.__AD_ACCOUNTS__ = @json($adAccounts ?? null);
        window.__FB_ERROR__ = @json(session('error'));
        window.__ROUTES__ = {
            facebookRedirect: @json(route('facebook.redirect')),
        };
    </script>
</body>
</html>



