<?php
/**
 * PHP web application with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

// VULNERABILITY 1: Hardcoded credentials and secrets
define('DB_PASSWORD', 'admin123');
define('API_SECRET', 'sk_test_FAKE_STRIPE_KEY_FOR_TESTING_ONLY');
define('ENCRYPTION_KEY', 'my_secret_key_123456');

session_start();

// VULNERABILITY 2: Information disclosure
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!-- Debug: Database password is " . DB_PASSWORD . " -->\n";

// VULNERABILITY 3: Insecure database connection
$db_host = 'localhost';
$db_user = 'root';
$db_password = DB_PASSWORD;
$db_name = 'vulnerable_app';

$mysqli = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . " (Password: $db_password)");
}

// VULNERABILITY 4: SQL Injection
function getUserById($id) {
    global $mysqli;
    
    // Direct string interpolation - SQL injection vulnerability
    $query = "SELECT * FROM users WHERE id = $id";
    echo "<!-- Debug: Executing query: $query -->\n";
    
    $result = $mysqli->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function searchUsers($search) {
    global $mysqli;
    
    // SQL injection in LIKE clause
    $query = "SELECT username, email FROM users WHERE username LIKE '%$search%'";
    $result = $mysqli->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// VULNERABILITY 5: Cross-Site Scripting (XSS)
function displayUserInput($input) {
    // Direct output without sanitization
    echo "<div class='user-input'>$input</div>";
}

function showMessage($message) {
    // Reflected XSS
    echo "<script>alert('$message');</script>";
}

// VULNERABILITY 6: Local File Inclusion (LFI)
function includePage($page) {
    // No path validation - directory traversal
    if (isset($page)) {
        include($page);
    }
}

// VULNERABILITY 7: Remote File Inclusion (RFI)
function includeTemplate($template) {
    // Remote file inclusion if URL is provided
    if (filter_var($template, FILTER_VALIDATE_URL)) {
        include($template); // Extremely dangerous
    } else {
        include("templates/" . $template);
    }
}

// VULNERABILITY 8: Command Injection
function pingHost($host) {
    // Direct command execution without validation
    $output = shell_exec("ping -c 1 $host");
    return $output;
}

function runSystemCommand($cmd) {
    // Another command injection vector
    system($cmd);
}

// VULNERABILITY 9: File Upload Vulnerabilities
function handleFileUpload() {
    if (isset($_FILES['upload'])) {
        $file = $_FILES['upload'];
        $filename = $file['name'];
        $tmp_name = $file['tmp_name'];
        
        // No file type validation
        // No file size limits
        // No filename sanitization
        
        $upload_dir = 'uploads/';
        $destination = $upload_dir . $filename;
        
        if (move_uploaded_file($tmp_name, $destination)) {
            // Execute uploaded PHP files
            if (pathinfo($filename, PATHINFO_EXTENSION) == 'php') {
                include($destination); // Code execution vulnerability
            }
            
            echo "File uploaded: $filename";
        }
    }
}

// VULNERABILITY 10: Insecure Deserialization
function processSerializedData($data) {
    // Unsafe deserialization
    return unserialize($data);
}

class VulnerableClass {
    public $file = '/etc/passwd';
    
    public function __destruct() {
        // File read on destruction
        if (file_exists($this->file)) {
            echo file_get_contents($this->file);
        }
    }
}

// VULNERABILITY 11: XXE (XML External Entity)
function parseXMLUnsafe($xmlString) {
    // Vulnerable XML parser
    $dom = new DOMDocument();
    $dom->loadXML($xmlString, LIBXML_NOENT | LIBXML_DTDLOAD); // Enables XXE
    return $dom;
}

// VULNERABILITY 12: LDAP Injection
function authenticateLDAP($username, $password) {
    $ldap_server = "localhost";
    $ldap_port = 389;
    
    $ldap_conn = ldap_connect($ldap_server, $ldap_port);
    
    if ($ldap_conn) {
        // LDAP injection vulnerability
        $search_filter = "(&(uid=$username)(password=$password))";
        echo "<!-- LDAP Query: $search_filter -->\n";
        
        $search_result = ldap_search($ldap_conn, "dc=example,dc=com", $search_filter);
        return ldap_get_entries($ldap_conn, $search_result);
    }
    
    return false;
}

// VULNERABILITY 13: Session Management Issues
function createInsecureSession($username) {
    // Predictable session ID
    $session_id = md5($username . time());
    session_id($session_id);
    
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'user';
    $_SESSION['created'] = time();
    
    // Session fixation vulnerability
    return $session_id;
}

// VULNERABILITY 14: Weak Cryptography
function weakEncrypt($data) {
    // Using deprecated and insecure algorithms
    return base64_encode($data); // Not encryption, just encoding
}

function weakHash($password) {
    // Weak hashing algorithms
    return md5($password); // MD5 is broken
}

function weakRandomToken() {
    // Predictable random generation
    srand(1234); // Fixed seed
    return md5(rand());
}

// VULNERABILITY 15: CSRF Vulnerability
function updateProfile() {
    // No CSRF token validation
    if ($_POST['username'] && $_POST['email']) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        
        // Update user profile without CSRF protection
        echo "Profile updated for $username";
    }
}

// VULNERABILITY 16: Path Traversal
function readFileContent($filename) {
    // No path validation
    $filepath = 'files/' . $filename;
    
    if (file_exists($filepath)) {
        return file_get_contents($filepath);
    }
    
    return "File not found";
}

function downloadFile($filename) {
    // Path traversal in file downloads
    $filepath = 'downloads/' . $filename;
    
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    readfile($filepath);
}

// VULNERABILITY 17: Open Redirect
function redirectUser($url) {
    // No URL validation - open redirect
    header("Location: $url");
    exit();
}

// VULNERABILITY 18: Information Disclosure
function debugInfo() {
    // Exposing sensitive system information
    return [
        'php_version' => phpversion(),
        'server_info' => $_SERVER,
        'environment' => $_ENV,
        'database_password' => DB_PASSWORD,
        'api_secret' => API_SECRET,
        'session_data' => $_SESSION,
        'post_data' => $_POST,
        'get_data' => $_GET
    ];
}

// VULNERABILITY 19: Type Juggling
function authenticateUser($username, $password) {
    $stored_password = '0e123456789'; // Looks like scientific notation
    
    // Type juggling vulnerability
    if ($password == $stored_password) { // Using == instead of ===
        return true;
    }
    
    return false;
}

// VULNERABILITY 20: Mass Assignment
function updateUserData() {
    $allowed_fields = ['username', 'email', 'bio'];
    
    // Mass assignment - allows updating any field
    foreach ($_POST as $field => $value) {
        // No validation of field names
        $_SESSION[$field] = $value; // Can overwrite role, permissions, etc.
    }
}

// Request handling
$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'user':
        $id = $_GET['id'] ?? 1;
        $users = getUserById($id);
        echo json_encode($users);
        break;
        
    case 'search':
        $search = $_GET['q'] ?? '';
        $results = searchUsers($search);
        echo json_encode($results);
        break;
        
    case 'ping':
        $host = $_GET['host'] ?? 'localhost';
        echo '<pre>' . pingHost($host) . '</pre>';
        break;
        
    case 'include':
        $page = $_GET['page'] ?? 'home.php';
        includePage($page);
        break;
        
    case 'file':
        $filename = $_GET['file'] ?? 'default.txt';
        echo '<pre>' . readFileContent($filename) . '</pre>';
        break;
        
    case 'redirect':
        $url = $_GET['url'] ?? '/';
        redirectUser($url);
        break;
        
    case 'debug':
        echo '<pre>' . print_r(debugInfo(), true) . '</pre>';
        break;
        
    case 'display':
        $input = $_GET['input'] ?? 'Hello World';
        displayUserInput($input);
        break;
        
    case 'upload':
        handleFileUpload();
        echo '<form method="post" enctype="multipart/form-data">
                <input type="file" name="upload">
                <button type="submit">Upload</button>
              </form>';
        break;
        
    case 'unserialize':
        $data = $_GET['data'] ?? '';
        if ($data) {
            $obj = processSerializedData($data);
            echo "Unserialized: " . print_r($obj, true);
        }
        break;
        
    case 'xml':
        $xml = $_POST['xml'] ?? '';
        if ($xml) {
            $dom = parseXMLUnsafe($xml);
            echo $dom->saveXML();
        } else {
            echo '<form method="post">
                    <textarea name="xml" placeholder="Enter XML"></textarea>
                    <button type="submit">Parse XML</button>
                  </form>';
        }
        break;
        
    case 'profile':
        updateProfile();
        echo '<form method="post">
                Username: <input name="username" value="' . ($_SESSION['username'] ?? '') . '"><br>
                Email: <input name="email"><br>
                <button type="submit">Update Profile</button>
              </form>';
        break;
        
    default:
        echo '<h1>Vulnerable PHP Application</h1>';
        echo '<ul>';
        echo '<li><a href="?action=user&id=1">View User (SQL Injection)</a></li>';
        echo '<li><a href="?action=search&q=admin">Search Users (SQL Injection)</a></li>';
        echo '<li><a href="?action=ping&host=127.0.0.1">Ping Host (Command Injection)</a></li>';
        echo '<li><a href="?action=include&page=../../../etc/passwd">Include File (LFI)</a></li>';
        echo '<li><a href="?action=file&file=../../../etc/passwd">Read File (Path Traversal)</a></li>';
        echo '<li><a href="?action=display&input=<script>alert(1)</script>">Display Input (XSS)</a></li>';
        echo '<li><a href="?action=redirect&url=http://evil.com">Redirect (Open Redirect)</a></li>';
        echo '<li><a href="?action=debug">Debug Info (Information Disclosure)</a></li>';
        echo '<li><a href="?action=upload">File Upload</a></li>';
        echo '<li><a href="?action=xml">XML Parser (XXE)</a></li>';
        echo '<li><a href="?action=profile">Update Profile (CSRF)</a></li>';
        echo '</ul>';
}
?>