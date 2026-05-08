<?php

$dir = __DIR__ . '/resources/views';

$emojis = [
    '📝' => '<i data-lucide="edit" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '👨‍💼' => '<i data-lucide="user-check" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '👥' => '<i data-lucide="users" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '📈' => '<i data-lucide="trending-up" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🔄' => '<i data-lucide="refresh-cw" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🔙' => '<i data-lucide="arrow-right" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🔍' => '<i data-lucide="search" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🏢' => '<i data-lucide="building" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '⚙️' => '<i data-lucide="settings" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🚀' => '<i data-lucide="rocket" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '🌟' => '<i data-lucide="star" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '✨' => '<i data-lucide="sparkles" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
    '⚡' => '<i data-lucide="zap" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>',
];

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $path = $file->getRealPath();
        $content = file_get_contents($path);
        $originalContent = $content;
        
        foreach ($emojis as $emoji => $lucide) {
            $content = str_replace($emoji, $lucide, $content);
        }
        
        if ($content !== $originalContent) {
            file_put_contents($path, $content);
            $count++;
            echo "Updated: $path\n";
        }
    }
}

echo "Total files updated pass 2: $count\n";

?>
