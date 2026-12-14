<?php
$apkFiles = glob(__DIR__ . '/*.apk');

if ($apkFiles === false) {
    http_response_code(500);
    exit('Unable to read APK files.');
}

$apkFiles = array_filter($apkFiles, 'is_file');
sort($apkFiles, SORT_NATURAL | SORT_FLAG_CASE);

$icon = base64_encode(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 160">'
    . '<rect width="160" height="160" rx="32" fill="#d9f6e8"/>'
    . '<rect x="38" y="46" width="84" height="68" rx="12" fill="#16894f"/>'
    . '<path d="M56 42 48 30m56 12 8-12" stroke="#16894f" stroke-width="6" '
    . 'stroke-linecap="round"/>'
    . '<circle cx="64" cy="68" r="4" fill="white"/>'
    . '<circle cx="96" cy="68" r="4" fill="white"/>'
    . '<text x="80" y="100" fill="white" font-family="Arial,sans-serif" '
    . 'font-size="20" font-weight="700" text-anchor="middle">APK</text>'
    . '</svg>',
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>APK Downloads</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17231c;
            background: #f3f7f4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
        }

        main {
            width: min(100% - 2rem, 960px);
            margin: 0 auto;
            padding: 4rem 0;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 6vw, 3rem);
            letter-spacing: -0.04em;
        }

        .intro {
            margin: 0.75rem 0 2rem;
            color: #59675e;
        }

        .apk-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
        }

        .apk-card {
            display: grid;
            justify-items: center;
            gap: 0.75rem;
            min-width: 0;
            padding: 1.25rem 1rem;
            border: 1px solid #dfe9e2;
            border-radius: 1rem;
            background: #fff;
            color: inherit;
            text-align: center;
            text-decoration: none;
            transition: border-color 150ms ease, transform 150ms ease;
        }

        .apk-card:hover,
        .apk-card:focus-visible {
            border-color: #16894f;
            transform: translateY(-2px);
        }

        .apk-card:focus-visible {
            outline: 3px solid #16894f;
            outline-offset: 3px;
        }

        .apk-card img {
            display: block;
            width: 96px;
            height: 96px;
        }

        .apk-name {
            overflow-wrap: anywhere;
            font-weight: 600;
        }

        .empty-state {
            padding: 1.5rem;
            border: 1px dashed #b8c9bd;
            border-radius: 1rem;
            color: #59675e;
        }
    </style>
</head>
<body>
    <main>
        <h1>APK Downloads</h1>
        <p class="intro">Select an app to download its APK file.</p>

        <?php if ($apkFiles === []): ?>
            <p class="empty-state">No APK files found in this folder.</p>
        <?php else: ?>
            <div class="apk-list">
                <?php foreach ($apkFiles as $apkFile):
                    $fileName = basename($apkFile);
                    $downloadUrl = rawurlencode($fileName);
                    $escapedName = htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8');
                ?>
                    <a class="apk-card" href="<?= $downloadUrl ?>" download>
                        <img
                            src="data:image/svg+xml;base64,<?= $icon ?>"
                            alt=""
                            aria-hidden="true"
                        >
                        <span class="apk-name"><?= $escapedName ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>