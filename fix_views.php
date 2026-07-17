<?php
$content = file_get_contents(__DIR__ . '/resources/views/tender_packages/create.php');
if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $content, $matches)) {
    echo "Matched body!\n";
    $newContent = trim($matches[1]);
    $newContent = preg_replace('/<div class="form-header">\s*<h1>(.*?)<\/h1>\s*<p>(.*?)<\/p>\s*<\/div>/is', '<div class="page-title">$1 <span style="font-size: 14px; color: #95a5a6; font-weight: normal; margin-left: 10px;">$2</span></div>', $newContent);
    $newContent = str_replace('class="btn-submit"', 'class="btn-action success"', $newContent);
    $newContent = str_replace('class="btn btn-cancel"', 'class="btn-action" style="background: #e5e7eb; color: #374151;"', $newContent);
    $newContent = preg_replace('/<div class="container">\s*<div class="form-card">(.*?)<\/div>\s*<\/div>/is', '$1', $newContent);
    echo substr($newContent, 0, 200);
} else {
    echo "No match!";
}
?>
