<?php

// Create avatars directory
$avatarsDir = storage_path('app/public/avatars');
if (!file_exists($avatarsDir)) {
    mkdir($avatarsDir, 0755, true);
    echo "Avatars directory created successfully.\n";
} else {
    echo "Avatars directory already exists.\n";
}

// Create storage link
$linkPath = public_path('storage');
$targetPath = storage_path('app/public');

if (!file_exists($linkPath)) {
    if (PHP_OS_FAMILY === 'Windows') {
        // For Windows, use junction
        $command = "mklink /J \"$linkPath\" \"$targetPath\"";
        exec($command, $output, $returnCode);
        if ($returnCode === 0) {
            echo "Storage link created successfully.\n";
        } else {
            echo "Failed to create storage link. Error: " . implode("\n", $output) . "\n";
        }
    } else {
        // For Unix-like systems
        symlink($targetPath, $linkPath);
        echo "Storage link created successfully.\n";
    }
} else {
    echo "Storage link already exists.\n";
}

echo "Setup completed!\n";
?>