<?php

$inputDir = __DIR__ . "/images/";
$outputDir = __DIR__ . "/assets/";

// Ensure output directory exists
if (!file_exists($outputDir)) {
    mkdir($outputDir, 0777, true);
}

// Get all images
$images = glob($inputDir . "*.{jpg,jpeg,JPG,JPEG}", GLOB_BRACE);

// Batch size (tweak depending on RAM)
$batchSize = 10;
$total = count($images);

echo "Found $total images\n";

// Process in batches
for ($i = 0; $i < $total; $i += $batchSize) {

    $batch = array_slice($images, $i, $batchSize);

    echo "Processing batch " . ($i / $batchSize + 1) . "...\n";

    foreach ($batch as $imagePath) {

        try {
            $image = imagecreatefromjpeg($imagePath);

            if (!$image) {
                continue;
            }

            $filename = pathinfo($imagePath, PATHINFO_FILENAME);
            $outputPath = $outputDir . $filename . ".webp";

            // Skip if already converted (important for resume safety)
            if (file_exists($outputPath)) {
                imagedestroy($image);
                continue;
            }

            imagewebp($image, $outputPath, 80);
            imagedestroy($image);

            // Force cleanup between iterations
            unset($image);

        } catch (Throwable $e) {
            // skip broken images safely
            continue;
        }
    }

    // Force GC between batches (important for XAMPP / CLI memory leaks)
    if (function_exists('gc_collect_cycles')) {
        gc_collect_cycles();
    }

    // Optional: small pause for stability
    usleep(200000); // 0.2s
}

echo "Conversion complete!";