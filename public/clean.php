<?php

// Paths of the controller files to check
$files = [
    __DIR__ . '/../app/Http/Controllers/Admin/AdminController.php',
    __DIR__ . '/../app/Http/Controllers/ProjectManager/DashboardController.php'
];

echo "<h3>ZenTeams Live Controller BOM and Whitespace Cleaner</h3>";

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "❌ File not found: {$file}<br>";
        continue;
    }

    $content = file_get_contents($file);
    $originalHex = bin2hex(substr($content, 0, 10));
    echo "📄 Checking file: <b>" . basename($file) . "</b> (First 10 bytes hex: <code>{$originalHex}</code>)<br>";

    // 1. Remove UTF-8 BOM if present (\xEF\xBB\xBF)
    $bom = pack('H*', 'EFBBBF');
    $hasBom = (substr($content, 0, 3) === $bom);
    
    if ($hasBom) {
        $content = substr($content, 3);
        echo "   ⚠️ UTF-8 BOM detected and removed!<br>";
    }

    // 2. Remove any leading spaces or lines before <?php
    $cleanedContent = ltrim($content);
    if ($cleanedContent !== $content) {
        $content = $cleanedContent;
        echo "   ⚠️ Leading spaces or blank lines before &lt;?php detected and removed!<br>";
    }

    // Save the file back if changes were made
    if ($hasBom || $cleanedContent !== $content) {
        file_put_contents($file, $content);
        echo "   ✅ <b>File cleaned and saved successfully!</b><br>";
    } else {
        echo "   ✔️ <b>File is already perfectly clean! No action needed.</b><br>";
    }
    
    echo "<br>";
}

echo "🎉 Cleaning complete! Please refresh the dashboard page now.";
