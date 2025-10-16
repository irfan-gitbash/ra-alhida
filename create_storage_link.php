<?php

$linkPath = __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'storage';
$targetPath = __DIR__ . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public';

echo "Creating storage link...\n";
echo "Link path: $linkPath\n";
echo "Target path: $targetPath\n";

// Check if target path exists
if (!is_dir($targetPath)) {
    echo "Error: Target path does not exist: $targetPath\n";
    exit(1);
}

// Remove existing link if it exists
if (file_exists($linkPath)) {
    if (is_link($linkPath)) {
        unlink($linkPath);
        echo "Existing storage link removed.\n";
    } elseif (is_dir($linkPath)) {
        rmdir($linkPath);
        echo "Existing storage directory removed.\n";
    }
}

// Create the symbolic link
if (PHP_OS_FAMILY === 'Windows') {
    // For Windows, use junction
    $command = "mklink /J \"$linkPath\" \"$targetPath\"";
    echo "Running command: $command\n";
    
    // Execute the command
    $output = [];
    $returnCode = 0;
    exec($command . ' 2>&1', $output, $returnCode);
    
    echo "Command output: " . implode("\n", $output) . "\n";
    echo "Return code: $returnCode\n";
    
    if ($returnCode === 0) {
        echo "✓ Storage link created successfully using junction.\n";
    } else {
        echo "✗ Failed to create storage link.\n";
        echo "Please run this command manually as administrator:\n";
        echo $command . "\n";
        echo "\nOr try running: php artisan storage:link\n";
    }
} else {
    // For Unix-like systems
    if (symlink($targetPath, $linkPath)) {
        echo "✓ Storage link created successfully.\n";
    } else {
        echo "✗ Failed to create storage link.\n";
    }
}

// Verify the link was created
if (file_exists($linkPath)) {
    echo "✓ Storage link exists!\n";
    
    // Check if we can access the avatars directory
    $avatarsPath = $linkPath . DIRECTORY_SEPARATOR . 'avatars';
    if (file_exists($avatarsPath)) {
        echo "✓ Avatars directory is accessible through the link!\n";
        $files = scandir($avatarsPath);
        $avatarFiles = array_filter($files, function($f) { return $f !== '.' && $f !== '..'; });
        echo "Files in avatars directory: " . implode(', ', $avatarFiles) . "\n";
    } else {
        echo "✗ Avatars directory not accessible through the link.\n";
    }
} else {
    echo "✗ Storage link was not created.\n";
}

echo "\nDone!\n";

$linkPath = __DIR__ . '/public/storage';
$targetPath = __DIR__ . '/storage/app/public';

// Remove existing link if it exists
if (file_exists($linkPath)) {
    if (is_link($linkPath)) {
        unlink($linkPath);
        echo "Existing storage link removed.\n";
    } else {
        echo "Storage path exists but is not a link. Please remove it manually.\n";
        exit(1);
    }
}

// Create the symbolic link
if (PHP_OS_FAMILY === 'Windows') {
    // For Windows, use junction
    $command = "mklink /J \"$linkPath\" \"$targetPath\"";
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "Storage link created successfully using junction.\n";
    } else {
        echo "Failed to create storage link. Error: " . implode("\n", $output) . "\n";
        echo "Please run this command manually as administrator:\n";
        echo $command . "\n";
    }
} else {
    // For Unix-like systems
    if (symlink($targetPath, $linkPath)) {
        echo "Storage link created successfully.\n";
    } else {
        echo "Failed to create storage link.\n";
    }
}

echo "Done!\n";
?>