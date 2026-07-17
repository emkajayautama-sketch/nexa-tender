<?php
$file = 'f:\\SISTEM KUALIFIKSI TENDER\\SURAT PERNYATAAN.docx';
if (file_exists($file)) {
    $zip = new ZipArchive;
    if ($zip->open($file) === TRUE) {
        if (($index = $zip->locateName('word/document.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            $zip->close();
            // Extract text with newlines
            $text = str_replace('</w:p>', "\n", $data);
            $text = strip_tags($text);
            echo $text;
        } else {
            echo "word/document.xml not found";
        }
    } else {
        echo "failed to open zip";
    }
} else {
    echo "file not found";
}
?>
