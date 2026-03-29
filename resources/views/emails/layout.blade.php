<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #000; color: #fff; margin: 0; padding: 0; }
        .wrapper { width: 100%; max-width: 600px; margin: 40px auto; background-color: #111; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #111, #1a1a1a); padding: 40px 20px; text-align: center; border-bottom: 2px solid #34d399; }
        .logo { font-size: 28px; font-weight: 950; color: #34d399; letter-spacing: -1px; }
        .content { padding: 40px; line-height: 1.6; color: #9ca3af; }
        .content h2 { color: #fff; font-size: 24px; font-weight: 800; margin-bottom: 20px; }
        .content p { margin-bottom: 15px; }
        .content strong { color: #fff; }
        .panel { background: rgba(52, 211, 153, 0.05); border: 1px dashed rgba(52, 211, 153, 0.3); border-radius: 12px; padding: 20px; margin: 20px 0; color: #34d399; }
        .footer { padding: 30px; text-align: center; font-size: 12px; color: #4b5563; background-color: #0a0a0a; }
        .btn { display: inline-block; padding: 12px 30px; background-color: #34d399; color: #000 !important; font-weight: 900; text-decoration: none; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo">WariFlow</div>
        </div>
        <div class="content">
            @yield('content')
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} WariFlow SaaS Management Platform.<br>
            Ceci est un email automatique, merci de ne pas y répondre directement.
        </div>
    </div>
</body>
</html>
