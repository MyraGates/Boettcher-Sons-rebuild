<?php
// Automatically finds BSC gallery images in category and project folders.

header("Content-Type: application/json; charset=UTF-8");

$galleryFolders = [
    "residential" => [
        "category" => "residential",
        "title" => "Residential"
    ],
    "commercial" => [
        "category" => "commercial",
        "title" => "Commercial"
    ],
    "industrial" => [
        "category" => "industrial",
        "title" => "Industrial"
    ]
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

foreach ($galleryFolders as $folder => $settings) {

    $folderPath = $baseDirectory . "/" . $folder;

    if (!is_dir($folderPath)) {
        continue;
    }

    $files = scandir($folderPath);

    if ($files === false) {
        continue;
    }

    // Read pictures directly inside the category folder.
    foreach ($files as $file) {

        if ($file === "." || $file === "..") {
            continue;
        }

        $filePath = $folderPath . "/" . $file;

        if (!is_file($filePath)) {
            continue;
        }

        $extension = strtolower(
            pathinfo($file, PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowedExtensions, true)) {
            continue;
        }

        $galleryImages[] = [
            "src" => "assets/squoosh/" .
                rawurlencode($folder) . "/" .
                rawurlencode($file),

            "category" => $settings["category"],
            "title" => $settings["title"],
            "project" => $folder . "/individual",
            "alt" => $settings["title"] . " project image"
        ];
    }

    // Read pictures inside individual project folders.
    foreach ($files as $project) {

        if ($project === "." || $project === "..") {
            continue;
        }

        $projectPath = $folderPath . "/" . $project;

        if (!is_dir($projectPath)) {
            continue;
        }

        $projectFiles = scandir($projectPath);

        if ($projectFiles === false) {
            continue;
        }

        $projectTitle = ucwords(
            str_replace(["-", "_"], " ", $project)
        );

        foreach ($projectFiles as $file) {

            if ($file === "." || $file === "..") {
                continue;
            }

            $filePath = $projectPath . "/" . $file;

            if (!is_file($filePath)) {
                continue;
            }

            $extension = strtolower(
                pathinfo($file, PATHINFO_EXTENSION)
            );

            if (!in_array($extension, $allowedExtensions, true)) {
                continue;
            }

            $galleryImages[] = [
                "src" => "assets/squoosh/" .
                    rawurlencode($folder) . "/" .
                    rawurlencode($project) . "/" .
                    rawurlencode($file),

                "category" => $settings["category"],
                "title" => $projectTitle,
                "project" => $folder . "/" . $project,
                "alt" => $projectTitle . " - " .
                    $settings["title"]
            ];
        }
    }
}

// Sort images by category and project.
usort($galleryImages, function ($a, $b) {

    $categoryCompare = strcmp(
        $a["category"],
        $b["category"]
    );

    if ($categoryCompare !== 0) {
        return $categoryCompare;
    }

    $projectCompare = strcasecmp(
        $a["project"],
        $b["project"]
    );

    if ($projectCompare !== 0) {
        return $projectCompare;
    }

    return strnatcasecmp($a["src"], $b["src"]);
});

echo json_encode(
    $galleryImages,
    JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
);

