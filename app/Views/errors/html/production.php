<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Gangguan Sementara — CASNEXAM</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:linear-gradient(135deg,#0f294a 0%,#334155 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;color:#0f172a}
        .card{background:#fff;border-radius:20px;max-width:480px;width:100%;padding:40px 32px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.28)}
        .badge{display:inline-block;padding:6px 14px;border-radius:999px;background:#fee2e2;color:#b91c1c;font-size:12px;font-weight:700;margin-bottom:14px}
        h1{font-size:22px;font-weight:700;margin-bottom:10px;color:#0f294a}
        p{font-size:14px;line-height:1.6;color:#475569;margin-bottom:24px}
        .actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
        a.btn{display:inline-block;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none}
        .btn-primary{background:#1d4ed8;color:#fff}
        .btn-outline{border:1px solid #cbd5e1;color:#334155;background:#f8fafc}
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">HTTP 500 • Gangguan Sistem</div>
        <h1>Terjadi Kesalahan Sementara</h1>
        <p>Maaf, server <strong>CASNEXAM</strong> mengalami kendala saat memproses permintaan Anda. Tim kami telah mencatat kejadian ini. Silakan coba muat ulang beberapa saat lagi.</p>
        <div class="actions">
            <a href="javascript:location.reload()" class="btn btn-primary">Muat Ulang</a>
            <a href="<?= function_exists('site_url') ? site_url('/') : '/' ?>" class="btn btn-outline">Ke Beranda</a>
        </div>
    </div>
</body>
</html>
