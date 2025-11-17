<?php

use Spatie\PdfToText\Pdf;

// Unlimited execution time
ini_set('max_execution_time', 0);
set_time_limit(0);

$binary = "C:/Users/Administrator/Downloads/New folder/xpdf-tools-win-4.06/bin64/pdftotext.exe";

$folder = "C:/Users/Administrator/Downloads/New folder/P169";

// 👉 Multiple search words
$searchWords = [
    "મોહનભાઈની"
];

$files = scandir($folder);

// Extract PDF number
function extractNumber($filename) {
    preg_match('/P169(\d+)\.pdf$/i', $filename, $matches);
    return !empty($matches[1]) ? intval($matches[1]) : null;
}

$foundAny = false; // 👉 Flag

foreach ($files as $file) {

    if (pathinfo($file, PATHINFO_EXTENSION) !== "pdf") {
        continue;
    }

    $pdfNumber = extractNumber($file);
    $pdfPath   = $folder . '/' . $file;

    try {
        $text = (new Pdf($binary))
            ->setPdf($pdfPath)
            ->text();

        $lowerText = mb_strtolower($text, 'UTF-8');

        foreach ($searchWords as $word) {
            \Log::info("loser text:". $lowerText ."<br>");
            \Log::info("word:". $word ."<br>");
            \Log::info("mb_strpos: " . mb_strpos($lowerText, mb_strtolower($word, 'UTF-8')));
            if (mb_strpos($lowerText, mb_strtolower($word, 'UTF-8')) !== false) {

                echo "✔ FOUND in File: P169{$pdfNumber} (Matched word: {$word})<br>";

                $foundAny = true; // 👉 Word found in at least one file
                break;
            }
        }

    } catch (Exception $e) {
        echo "Error reading {$file}: " . $e->getMessage() . "<br>";
    }
}

// 👉 If nothing found after loop
if (!$foundAny) {
    echo "<br><b>❌ No matching words found in any PDF.</b>";
}
