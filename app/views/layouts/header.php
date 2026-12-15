<?php
/**
 * Header Component - KickDropShoe MIS
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($_SESSION['csrf_token']) ||
    !preg_match('/^[a-f0-9]{64}$/', $_SESSION['csrf_token'])
) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$user_role = $user_role ?? ($_SESSION['role'] ?? 'superadmin');
$user_name = $user_name ?? ($_SESSION['nama'] ?? ($user_role === 'karyawan' ? 'Bagas (Karyawan)' : 'Super Admin'));
$nama_lengkap = $_SESSION['nama'] ?? 'Superadmin';
$nama_parts = preg_split('/\s+/', trim($nama_lengkap));
$user_initials = strtoupper(
    substr($nama_parts[0], 0, 1) .
    (count($nama_parts) > 1 ? substr(end($nama_parts), 0, 1) : '')
);
$user_initials = $user_initials ?? ($_SESSION['user_initials'] ?? $user_initials);
$page_title = $page_title ?? 'KickDropShoe';
$body_class = $body_class ?? 'font-sans antialiased bg-brand-slateBg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="/assets/js/tailwind.js"></script>
    <script src="/assets/js/sweet.js"></script>
    <script>
        (() => {
            const sweetAlertAsli = Swal.fire.bind(Swal);

            Swal.fire = function (opsi, ...argumen) {
                if (!opsi || typeof opsi !== 'object' || Array.isArray(opsi)) {
                    return sweetAlertAsli(opsi, ...argumen);
                }

                const popupInteraktif =
                    opsi.showCancelButton === true ||
                    opsi.showDenyButton === true ||
                    opsi.showConfirmButton === false ||
                    Boolean(opsi.input) ||
                    Boolean(opsi.imageUrl) ||
                    opsi.allowOutsideClick === false ||
                    opsi.allowEscapeKey === false;
                const timerSudahDitentukan = Object.prototype.hasOwnProperty.call(opsi, 'timer');

                if (popupInteraktif || timerSudahDitentukan) {
                    return sweetAlertAsli(opsi, ...argumen);
                }

                return sweetAlertAsli({
                    timer: 5000,
                    timerProgressBar: true,
                    ...opsi
                }, ...argumen);
            };
        })();
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            navy: '#0B1325',
                            darkCard: '#0F172A',
                            darkInput: '#1E293B',
                            yellow: '#FFFF00',
                            yellowHover: '#CCCC00',
                            slateBg: '#F8FAFC'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .app-viewport { height: 100vh; height: 100dvh; }
        .app-main-scroll { min-height: 0; overscroll-behavior-y: contain; }
        .app-page-content { padding-bottom: calc(12rem + env(safe-area-inset-bottom, 0px)) !important; }
        @media (min-width: 1024px) {
            .app-page-content { padding-bottom: 2rem !important; }
        }
        @media print {
            .app-viewport { height: auto !important; overflow: visible !important; }
            .app-main-scroll { height: auto !important; min-height: 0 !important; overflow: visible !important; }
            .app-page-content { padding-bottom: 0 !important; }
        }
    </style>
</head>
<body class="<?= htmlspecialchars($body_class) ?>">
