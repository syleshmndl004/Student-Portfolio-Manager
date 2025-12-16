<?php
require 'header.php'; // show shared header/nav

// Handle one uploaded file
function uploadPortfolioFile($file) {
    $targetDir = "uploads/"; // where to store files
    $allowedTypes = ['pdf', 'jpg', 'png', 'jpeg']; // allowed extensions
    $maxSize = 2 * 1024 * 1024; // 2MB size limit

    // Make sure the upload itself worked
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo "<p>There was a problem with the upload. Code: " . $file['error'] . "</p>";
        return;
    }

    $fileName = basename($file['name']); // original file name
    if (empty($fileName)) { // name missing
        echo "<p>Invalid file name.</p>";
        return;
    }

    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION)); // extension
    if (!in_array($fileType, $allowedTypes)) { // type check
        echo "<p>Please upload a PDF, JPG, or PNG file.</p>";
        return;
    }

    if ($file['size'] > $maxSize) { // size check
        echo "<p>File is too large. Max size is 2MB.</p>";
        return;
    }

    if (!is_dir($targetDir)) { // ensure uploads folder exists
        if (!mkdir($targetDir, 0755, true)) { // fail if we cannot create it
            echo "<p>Could not create uploads folder. Check permissions.</p>";
            return;
        }
    }

    if (!is_writable($targetDir)) { // ensure folder is writable
        echo "<p>Uploads folder is not writable. Check permissions.</p>";
        return;
    }

    $originalName = pathinfo($fileName, PATHINFO_FILENAME); // name without extension
    $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName); // clean name
    $newFileName = $cleanName . '_' . time() . '.' . $fileType; // add timestamp
    $targetFile = $targetDir . $newFileName; // full path

    if (move_uploaded_file($file['tmp_name'], $targetFile)) { // move file
        echo "<p>File uploaded.</p>";
        echo "<p>Original Name: " . htmlspecialchars($fileName) . "</p>";
        echo "<p>Saved As: " . htmlspecialchars($newFileName) . "</p>";
    } else {
        echo "<p>Could not save the file. Check folder permissions.</p>";
    }
}

// Run upload handler when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio'])) {
    uploadPortfolioFile($_FILES['portfolio']);
}
?>

<h2>Upload Portfolio File</h2> <!-- Page heading -->
<form method="post" enctype="multipart/form-data"> <!-- Form posts file data -->
    <label>Portfolio File: <input type="file" name="portfolio" required></label><br> <!-- File input -->
    <button type="submit">Upload</button> <!-- Submit button -->
</form>

<?php
include 'footer.php'; // show shared footer
?>
