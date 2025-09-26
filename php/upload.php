<?php
/**
 * File upload functionality with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

// VULNERABILITY 1: No authentication required for file upload
// Anyone can upload files without authentication

// VULNERABILITY 2: Insecure file upload configuration
$upload_dir = 'uploads/';
$max_file_size = 50 * 1024 * 1024; // 50MB - too large
$allowed_extensions = []; // Empty array = all extensions allowed

// Create upload directory with wide permissions
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true); // World writable
}

// VULNERABILITY 3: Information disclosure
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<!-- Upload directory: " . realpath($upload_dir) . " -->\n";
echo "<!-- Max file size: $max_file_size bytes -->\n";

function handleMultipleUploads() {
    global $upload_dir, $max_file_size;
    
    if (!isset($_FILES['files'])) {
        return;
    }
    
    $files = $_FILES['files'];
    $uploaded_files = [];
    
    // Handle multiple file uploads
    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_OK) {
            $filename = $files['name'][$i];
            $tmp_name = $files['tmp_name'][$i];
            $size = $files['size'][$i];
            
            // VULNERABILITY 4: No file size validation
            // VULNERABILITY 5: No file type validation
            // VULNERABILITY 6: No filename sanitization
            
            $destination = $upload_dir . $filename;
            
            if (move_uploaded_file($tmp_name, $destination)) {
                $uploaded_files[] = $filename;
                
                // VULNERABILITY 7: Automatic execution of uploaded scripts
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                
                if ($extension === 'php') {
                    echo "<p>Executing uploaded PHP file...</p>";
                    include($destination); // Remote code execution
                }
                
                if ($extension === 'html' || $extension === 'htm') {
                    echo "<p>Displaying HTML content:</p>";
                    echo file_get_contents($destination); // XSS if malicious HTML
                }
                
                // VULNERABILITY 8: Path traversal in filename
                // Allows overwriting system files
                echo "<p>File uploaded: $destination</p>";
            }
        }
    }
    
    return $uploaded_files;
}

// VULNERABILITY 9: Unsafe file operations
function processUploadedFile($filename) {
    global $upload_dir;
    
    $filepath = $upload_dir . $filename;
    
    if (!file_exists($filepath)) {
        return "File not found";
    }
    
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    switch ($extension) {
        case 'txt':
        case 'log':
            // Display text files directly
            echo "<pre>" . htmlspecialchars(file_get_contents($filepath)) . "</pre>";
            break;
            
        case 'php':
            // VULNERABILITY: Execute PHP files
            include($filepath);
            break;
            
        case 'html':
        case 'htm':
            // VULNERABILITY: Include HTML without sanitization
            echo file_get_contents($filepath);
            break;
            
        case 'js':
            // VULNERABILITY: Include JavaScript
            echo "<script>" . file_get_contents($filepath) . "</script>";
            break;
            
        case 'css':
            echo "<style>" . file_get_contents($filepath) . "</style>";
            break;
            
        case 'xml':
            // VULNERABILITY: Parse XML without XXE protection
            $dom = new DOMDocument();
            $dom->loadXML(file_get_contents($filepath), LIBXML_NOENT | LIBXML_DTDLOAD);
            echo $dom->saveXML();
            break;
            
        case 'json':
            // VULNERABILITY: Decode JSON without validation
            $data = json_decode(file_get_contents($filepath), true);
            print_r($data);
            break;
            
        case 'zip':
            // VULNERABILITY: Extract ZIP without path validation
            $zip = new ZipArchive();
            if ($zip->open($filepath) === TRUE) {
                $zip->extractTo($upload_dir); // Zip slip vulnerability
                $zip->close();
                echo "ZIP file extracted";
            }
            break;
            
        default:
            echo "Unknown file type: $extension";
    }
}

// VULNERABILITY 10: Directory listing
function listUploadedFiles() {
    global $upload_dir;
    
    echo "<h3>Uploaded Files:</h3>";
    echo "<ul>";
    
    $files = scandir($upload_dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $filepath = $upload_dir . $file;
            $size = filesize($filepath);
            $modified = date('Y-m-d H:i:s', filemtime($filepath));
            
            echo "<li>";
            echo "<a href='?action=view&file=" . urlencode($file) . "'>" . htmlspecialchars($file) . "</a> ";
            echo "($size bytes, modified: $modified)";
            echo " <a href='?action=delete&file=" . urlencode($file) . "'>[Delete]</a>";
            echo "</li>";
        }
    }
    
    echo "</ul>";
}

// VULNERABILITY 11: Unsafe file deletion
function deleteFile($filename) {
    global $upload_dir;
    
    // No path validation - allows deleting any file
    $filepath = $upload_dir . $filename;
    
    if (file_exists($filepath)) {
        unlink($filepath);
        echo "File deleted: $filename";
    } else {
        echo "File not found: $filename";
    }
}

// VULNERABILITY 12: File download without access control
function downloadFile($filename) {
    global $upload_dir;
    
    $filepath = $upload_dir . $filename;
    
    if (file_exists($filepath)) {
        // No access control checks
        // No content type validation
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        
        readfile($filepath);
    } else {
        header('HTTP/1.0 404 Not Found');
        echo "File not found";
    }
}

// VULNERABILITY 13: Image processing vulnerabilities
function processImage($filename) {
    global $upload_dir;
    
    $filepath = $upload_dir . $filename;
    
    if (!file_exists($filepath)) {
        return "Image not found";
    }
    
    // VULNERABILITY: No validation of image format
    $image_info = getimagesize($filepath);
    
    if ($image_info === false) {
        return "Not a valid image";
    }
    
    // VULNERABILITY: Processing images without security checks
    switch ($image_info[2]) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($filepath);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($filepath);
            break;
        case IMAGETYPE_GIF:
            $image = imagecreatefromgif($filepath);
            break;
        default:
            return "Unsupported image type";
    }
    
    // Display image without sanitization
    echo "<img src='$filepath' alt='Uploaded Image'>";
    
    imagedestroy($image);
}

// Handle requests
$action = $_GET['action'] ?? 'upload';

switch ($action) {
    case 'upload':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uploaded = handleMultipleUploads();
            if ($uploaded) {
                echo "<p>Files uploaded: " . implode(', ', $uploaded) . "</p>";
            }
        }
        
        // Upload form
        echo '
        <h2>File Upload (Vulnerable)</h2>
        <form method="post" enctype="multipart/form-data">
            <p>Select files to upload:</p>
            <input type="file" name="files[]" multiple>
            <br><br>
            <input type="submit" value="Upload Files">
        </form>
        <br>
        <a href="?action=list">View Uploaded Files</a>
        ';
        break;
        
    case 'list':
        listUploadedFiles();
        echo '<br><a href="?action=upload">Upload More Files</a>';
        break;
        
    case 'view':
        $filename = $_GET['file'] ?? '';
        if ($filename) {
            echo "<h3>Viewing: " . htmlspecialchars($filename) . "</h3>";
            processUploadedFile($filename);
        }
        echo '<br><br><a href="?action=list">Back to File List</a>';
        break;
        
    case 'delete':
        $filename = $_GET['file'] ?? '';
        if ($filename) {
            deleteFile($filename);
        }
        echo '<br><a href="?action=list">Back to File List</a>';
        break;
        
    case 'download':
        $filename = $_GET['file'] ?? '';
        if ($filename) {
            downloadFile($filename);
            exit;
        }
        break;
        
    case 'image':
        $filename = $_GET['file'] ?? '';
        if ($filename) {
            processImage($filename);
        }
        echo '<br><a href="?action=list">Back to File List</a>';
        break;
        
    default:
        echo '<h1>File Upload System</h1>';
        echo '<a href="?action=upload">Upload Files</a>';
}
?>