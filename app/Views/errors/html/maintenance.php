<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Sedang Pemeliharaan — CASNEXAM</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:linear-gradient(135deg,#0f294a 0%,#1e3a8a 60%,#0284c7 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;color:#0f172a}
        .card{background:#fff;border-radius:22px;max-width:520px;width:100%;padding:42px 34px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.3)}
        .badge{display:inline-block;padding:6px 14px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:12px;font-weight:700;margin-bottom:16px}
        h1{font-size:24px;font-weight:800;margin-bottom:12px;color:#0f294a}
        p{font-size:14.5px;line-height:1.65;color:#475569;margin-bottom:24px}
        .actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-bottom:22px}
        a.btn{display:inline-block;padding:11px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none}
        .btn-wa{background:#16a34a;color:#fff}
        .btn-wa:hover{background:#15803d}
        .btn-outline{border:1px solid #cbd5e1;color:#334155;background:#f8fafc}
        .admin-link{font-size:12px;color:#94a3b8;text-decoration:none}
        .admin-link:hover{color:#1d4ed8}
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Mode Pemeliharaan • Maintenance</div>
        <h1>CASNEXAM Sedang Diperbarui</h1>
        <p><?= esc($message ?? 'CASNEXAM sedang melakukan pemeliharaan sistem dan pembaruan bank soal. Silakan kembali beberapa saat lagi.') ?></p>
        <div class="actions">
            <a href="javascript:location.reload()" class="btn btn-outline">Coba Muat Ulang</a>
            <?php if (! empty($waUrl)): ?>
                <a href="<?= esc($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa">Hubungi WhatsApp Admin</a>
            <?php endif; ?>
        </div>
        <div>
            <a href="<?= site_url('login') ?>" class="admin-link">Login Administrator &rarr;</a>
        </div>
    </div>
</body>
</html>

