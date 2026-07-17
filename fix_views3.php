<?php
$dir = __DIR__ . '/resources/views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$fixedCount = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $filename = $file->getFilename();
        if ($filename === 'create.php' || $filename === 'edit.php') {
            $content = file_get_contents($file->getPathname());
            
            if (stripos($content, '<!doctype html>') !== false || stripos($content, '<html') !== false) {
                $bodyStart = stripos($content, '<body');
                if ($bodyStart !== false) {
                    $bodyStart = strpos($content, '>', $bodyStart) + 1;
                    $bodyEnd = stripos($content, '</body>', $bodyStart);
                    if ($bodyEnd !== false) {
                        $newContent = substr($content, $bodyStart, $bodyEnd - $bodyStart);
                        
                        $newContent = preg_replace('/<div class="form-header">\s*<h1>(.*?)<\/h1>\s*<p>(.*?)<\/p>\s*<\/div>/is', '<div class="page-title">$1 <span style="font-size: 14px; color: #95a5a6; font-weight: normal; margin-left: 10px;">$2</span></div>', $newContent);
                        $newContent = str_replace('class="btn-submit"', 'class="btn-action success"', $newContent);
                        $newContent = str_replace('class="btn btn-cancel"', 'class="btn-action" style="background: #e5e7eb; color: #374151;"', $newContent);
                        $newContent = preg_replace('/<div class="container">\s*<div class="form-card">(.*?)<\/div>\s*<\/div>/is', '$1', $newContent);
                        
                        file_put_contents($file->getPathname(), trim($newContent));
                        echo "Fixed: " . $file->getPathname() . "<br>\n";
                        $fixedCount++;
                    }
                }
            }
        }
    }
}
echo "Total fixed: $fixedCount\n";
?>
