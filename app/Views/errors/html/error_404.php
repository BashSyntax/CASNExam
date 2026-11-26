<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>404 — Halaman Tidak Ditemukan | CASNEXAM</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:linear-gradient(135deg,#0f294a 0%,#1d4ed8 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;color:#0f172a}
        .card{background:#fff;border-radius:20px;max-width:480px;width:100%;padding:40px 32px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.28)}
        .code{font-size:72px;font-weight:800;line-height:1;background:linear-gradient(135deg,#1d4ed8,#0ea5e9);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:10px}
        h1{font-size:22px;font-weight:700;margin-bottom:10px;color:#0f294a}
        p{font-size:14px;line-height:1.6;color:#475569;margin-bottom:24px}
        .actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
        a.btn{display:inline-block;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:.15s}
        .btn-primary{background:#1d4ed8;color:#fff}
        .btn-primary:hover{background:#1e40af}
        .btn-outline{border:1px solid #cbd5e1;color:#334155;background:#f8fafc}
        .btn-outline:hover{background:#e2e8f0}
        .dev-msg{margin-top:18px;padding:10px 12px;border-radius:8px;background:#f1f5f9;font-family:monospace;font-size:12px;color:#64748b;word-break:break-word}
    </style>
</head>
<body>
    <div class="card">
        <div class="code">404</div>
        <h1>Halaman Tidak Ditemukan</h1>
        <p>Maaf, tautan atau halaman yang Anda tuju di <strong>CASNEXAM</strong> tidak tersedia atau telah dipindahkan.</p>
        <div class="actions">
            <a href="<?= function_exists('site_url') ? site_url('/') : '/' ?>" class="btn btn-primary">Kembali ke Beranda</a>
            <a href="javascript:history.back()" class="btn btn-outline">Halaman Sebelumnya</a>
        </div>
        <?php if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production' && ! empty($message)): ?>
            <div class="dev-msg"><?= nl2br(esc($message)) ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
