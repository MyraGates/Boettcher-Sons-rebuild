<?php
// Automatically finds gallery images in each category folder.

header("Content-Type: application/json; charset=UTF-8");

$galleryFolders = [
    "building" => "buildings",
    "custom" => "custom",
    "fabrication" => "fabrication",
    "handrail" => "handrails",
    "repairs" => "repair"
];

$allowedExtensions = [
    "jpg",
    "jpeg",
    "png",
    "webp",
    "gif"
];

$galleryImages = [];

$baseDirectory = __DIR__ . "/assets/squoosh";

foreach ($galleryFolders as $folder => $category) {

    $folderPath = $baseDirectory . "/" . $folder;

    // Skip folders that do not exist.
    if (!is_dir($folderPath)) {
        continue;
    }

    $files = scandir($folderPath);

    if ($files === false) {
        continue;
    }

    foreach ($files as $file) {

        $filePath = $folderPath . "/" . $file;

        // Skip directories and other non-files.
        if (!is_file($filePath)) {
            continue;
        }

        $extension = strtolower(
            pathinfo($file, PATHINFO_EXTENSION)
        );

        // Only include supported image formats.
        if (!in_array($extension, $allowedExtensions, true)) {
            continue;
        }

        $galleryImages[] = [
            "src" => "assets/squoosh/" .
                rawurlencode($folder) . "/" .
                rawurlencode($file),

            "category" => $category,

            "alt" => ucfirst($category) . " project image"
        ];
    }
}

// Sort images alphabetically within their categories.
usort($galleryImages, function ($a, $b) {
    $categoryCompare = strcmp(
        $a["category"],
        $b["category"]
    );

    if ($categoryCompare !== 0) {
        return $categoryCompare;
    }

    return strnatcasecmp($a["src"], $b["src"]);
});

// Return the image list as JSON.
echo json_encode(
    $galleryImages,
    JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
);
