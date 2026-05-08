<?php
$dir = __DIR__ . '/app/Models/';
$files = scandir($dir);

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php' && $file !== 'User.php' && $file !== 'CourseContent.php') {
        $content = file_get_contents($dir . $file);
        
        $hasSoftDeletes = strpos($content, 'use Illuminate\Database\Eloquent\SoftDeletes;') !== false;
        $hasTranslations = strpos($content, 'use Spatie\Translatable\HasTranslations;') !== false;
        
        $traits = [];
        if ($hasSoftDeletes) $traits[] = 'SoftDeletes';
        if ($hasTranslations) $traits[] = 'HasTranslations';
        
        if (!empty($traits)) {
            $className = pathinfo($file, PATHINFO_FILENAME);
            if (strpos($content, 'use ' . $traits[0]) === false) {
                $content = preg_replace('/(class\s+' . $className . '\s+extends\s+Model\s*\{)/', "$1\n    use " . implode(', ', $traits) . ";\n", $content);
                file_put_contents($dir . $file, $content);
                echo "Fixed traits in $className\n";
            }
        }
    }
}
