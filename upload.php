<?php
require 'header.php';

// This function handles file upload with security checks
function uploadPortfolioFile($file) {
    try {
        // Settings
        $uploadFolder = "uploads/";
        $allowedExtensions = array('pdf', 'jpg', 'png', 'jpeg');
        $maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
        
        // Step 1: Check if file was actually uploaded
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new Exception("Please select a file to upload.");
        }
        
        // Step 2: Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("There was an error uploading the file.");
        }
        
        // Step 3: Get the original file name
        $originalFileName = basename($file['name']);
        
        // Step 4: Get file extension (pdf, jpg, etc)
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $fileExtension = strtolower($fileExtension); // Make it lowercase
        
        // Step 5: Check if file type is allowed
        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception("Only PDF, JPG, and PNG files are allowed.");
        }
        
        // Step 6: Check file size
        if ($file['size'] > $maxFileSize) {
            throw new Exception("File is too large. Maximum size is 2MB.");
        }
        
        // Step 7: Create uploads folder if it doesn't exist
        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0755, true);
        }
        
        // Step 8: Create new file name using string functions
        // Get name without extension
        $nameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
        // Clean the name (remove special characters)
        $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nameWithoutExtension);
        // Add timestamp to make it unique
        $timestamp = time();
        // Build new file name: cleanname_timestamp.pdf
        $newFileName = $cleanName . '_' . $timestamp . '.' . $fileExtension;
        
        // Step 9: Complete path where file will be saved
        $destinationPath = $uploadFolder . $newFileName;
        
        // Step 10: Move file from temporary location to uploads folder
        $moveSuccess = move_uploaded_file($file['tmp_name'], $destinationPath);
        
        if (!$moveSuccess) {
            throw new Exception("Failed to save the file.");
        }
        
        // Step 11: Show success message
        echo "<p><strong>Success!</strong> File uploaded successfully.</p>";
        echo "<p>Original name: " . htmlspecialchars($originalFileName) . "</p>";
        echo "<p>Saved as: " . htmlspecialchars($newFileName) . "</p>";
        
    } catch (Exception $e) {
        // Show error message if something went wrong
        echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio'])) {
    uploadPortfolioFile($_FILES['portfolio']);
}
?>

<h2>Upload Portfolio File</h2>
<p>Accepted formats: PDF, JPG, PNG (Max 2MB)</p>
<form method="post" enctype="multipart/form-data">
    <label>Portfolio File: <input type="file" name="portfolio" required></label><br><br>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>
