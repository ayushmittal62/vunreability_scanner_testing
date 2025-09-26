<?php
/**
 * Database interaction with various SQL injection vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

// VULNERABILITY 1: Hardcoded database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'admin123');
define('DB_NAME', 'vulnerable_app');

// VULNERABILITY 2: Logging credentials
error_log("Database connection: " . DB_USER . ":" . DB_PASS . "@" . DB_HOST);

class VulnerableDatabase {
    private $connection;
    
    public function __construct() {
        // VULNERABILITY 3: Connection without SSL
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->connection->connect_error) {
            // VULNERABILITY 4: Exposing connection details in error
            die("Connection failed: " . $this->connection->connect_error . 
                " (Using " . DB_USER . ":" . DB_PASS . ")");
        }
        
        // VULNERABILITY 5: Weak character set
        $this->connection->set_charset("latin1"); // Can cause encoding issues
    }
    
    // VULNERABILITY 6: Classic SQL Injection
    public function getUserById($id) {
        $query = "SELECT * FROM users WHERE id = $id";
        echo "<!-- Debug: $query -->\n";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 7: String-based SQL Injection
    public function getUserByUsername($username) {
        $query = "SELECT * FROM users WHERE username = '$username'";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 8: UNION-based SQL Injection
    public function searchUsers($search) {
        $query = "SELECT id, username, email FROM users WHERE username LIKE '%$search%'";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 9: Boolean-based Blind SQL Injection
    public function checkUsernameExists($username) {
        $query = "SELECT COUNT(*) as count FROM users WHERE username = '$username'";
        
        $result = $this->connection->query($query);
        $row = $result->fetch_assoc();
        
        return $row['count'] > 0;
    }
    
    // VULNERABILITY 10: Time-based Blind SQL Injection
    public function authenticateUser($username, $password) {
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        
        // Artificial delay that could be exploited with SLEEP() injections
        $result = $this->connection->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
    // VULNERABILITY 11: ORDER BY SQL Injection
    public function getUsersSorted($sort_by, $order = 'ASC') {
        $query = "SELECT * FROM users ORDER BY $sort_by $order";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 12: GROUP BY SQL Injection
    public function getUserStats($group_by) {
        $query = "SELECT $group_by, COUNT(*) as count FROM users GROUP BY $group_by";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 13: INSERT SQL Injection
    public function createUser($username, $password, $email) {
        $query = "INSERT INTO users (username, password, email, created_at) VALUES ('$username', '$password', '$email', NOW())";
        
        if ($this->connection->query($query)) {
            return $this->connection->insert_id;
        }
        
        return false;
    }
    
    // VULNERABILITY 14: UPDATE SQL Injection
    public function updateUser($id, $field, $value) {
        $query = "UPDATE users SET $field = '$value' WHERE id = $id";
        
        return $this->connection->query($query);
    }
    
    // VULNERABILITY 15: DELETE SQL Injection
    public function deleteUser($condition) {
        $query = "DELETE FROM users WHERE $condition";
        
        return $this->connection->query($query);
    }
    
    // VULNERABILITY 16: HAVING clause injection
    public function getUsersWithCondition($having_condition) {
        $query = "SELECT username, COUNT(*) as login_count FROM user_logins 
                 GROUP BY username HAVING $having_condition";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 17: LIMIT/OFFSET injection
    public function getPaginatedUsers($limit, $offset) {
        $query = "SELECT * FROM users LIMIT $limit OFFSET $offset";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 18: Multi-statement injection
    public function executeQuery($sql) {
        // Allows multiple statements - dangerous
        $result = $this->connection->multi_query($sql);
        
        $results = [];
        do {
            if ($result = $this->connection->store_result()) {
                $results[] = $result->fetch_all(MYSQLI_ASSOC);
            }
        } while ($this->connection->next_result());
        
        return $results;
    }
    
    // VULNERABILITY 19: Dynamic table/column names
    public function getDynamicData($table, $columns, $where_clause) {
        $query = "SELECT $columns FROM $table WHERE $where_clause";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 20: Raw SQL with user input
    public function rawQuery($sql) {
        echo "<!-- Executing: $sql -->\n";
        
        $result = $this->connection->query($sql);
        
        if ($result === true) {
            return ['affected_rows' => $this->connection->affected_rows];
        } elseif ($result === false) {
            return ['error' => $this->connection->error];
        } else {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }
    
    // VULNERABILITY 21: Information schema access
    public function getTableInfo($table_name) {
        $query = "SELECT * FROM information_schema.columns WHERE table_name = '$table_name'";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 22: File operations through SQL
    public function readFileViaSQL($filename) {
        $query = "SELECT LOAD_FILE('$filename') as file_content";
        
        $result = $this->connection->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['file_content'];
        }
        
        return null;
    }
    
    public function writeFileViaSQL($filename, $content) {
        $query = "SELECT '$content' INTO OUTFILE '$filename'";
        
        return $this->connection->query($query);
    }
    
    // VULNERABILITY 23: Stored procedure call injection
    public function callStoredProcedure($proc_name, $params) {
        $query = "CALL $proc_name($params)";
        
        $result = $this->connection->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // VULNERABILITY 24: Version and system info disclosure
    public function getSystemInfo() {
        $queries = [
            'version' => 'SELECT VERSION()',
            'user' => 'SELECT USER()',
            'database' => 'SELECT DATABASE()',
            'datadir' => 'SELECT @@datadir',
            'hostname' => 'SELECT @@hostname'
        ];
        
        $info = [];
        foreach ($queries as $key => $query) {
            $result = $this->connection->query($query);
            if ($result) {
                $row = $result->fetch_array();
                $info[$key] = $row[0];
            }
        }
        
        return $info;
    }
}

// Initialize database and setup
$db = new VulnerableDatabase();

// Create tables with vulnerable schema
function setupVulnerableDatabase() {
    global $db;
    
    // VULNERABILITY 25: Weak table structure
    $create_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50),
        password VARCHAR(32), -- MD5 hash only
        email VARCHAR(100),
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        credit_card VARCHAR(20), -- Storing CC in plain text
        ssn VARCHAR(11) -- Storing SSN
    )";
    
    $db->rawQuery($create_users);
    
    // Insert test data with weak passwords
    $test_users = [
        "INSERT IGNORE INTO users (username, password, email, role, credit_card, ssn) VALUES 
         ('admin', MD5('admin'), 'admin@test.com', 'admin', '4111-1111-1111-1111', '123-45-6789')",
        "INSERT IGNORE INTO users (username, password, email, credit_card, ssn) VALUES 
         ('user1', MD5('password'), 'user1@test.com', '4222-2222-2222-2222', '987-65-4321')",
        "INSERT IGNORE INTO users (username, password, email, credit_card, ssn) VALUES 
         ('test', MD5('test'), 'test@test.com', '4333-3333-3333-3333', '555-55-5555')"
    ];
    
    foreach ($test_users as $query) {
        $db->rawQuery($query);
    }
}

// Handle requests
if ($_GET['setup'] === 'true') {
    setupVulnerableDatabase();
    echo "Database setup complete!<br>";
}

$action = $_GET['action'] ?? 'menu';

switch ($action) {
    case 'user':
        $id = $_GET['id'] ?? '1';
        $result = $db->getUserById($id);
        echo json_encode($result);
        break;
        
    case 'search':
        $search = $_GET['q'] ?? '';
        $result = $db->searchUsers($search);
        echo json_encode($result);
        break;
        
    case 'auth':
        $username = $_GET['username'] ?? '';
        $password = $_GET['password'] ?? '';
        $result = $db->authenticateUser($username, $password);
        echo json_encode($result);
        break;
        
    case 'sort':
        $sort_by = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'ASC';
        $result = $db->getUsersSorted($sort_by, $order);
        echo json_encode($result);
        break;
        
    case 'raw':
        $sql = $_GET['sql'] ?? 'SELECT 1';
        $result = $db->rawQuery($sql);
        echo json_encode($result);
        break;
        
    case 'info':
        $result = $db->getSystemInfo();
        echo json_encode($result);
        break;
        
    case 'table':
        $table = $_GET['table'] ?? 'users';
        $result = $db->getTableInfo($table);
        echo json_encode($result);
        break;
        
    default:
        echo '<h1>Vulnerable Database Interface</h1>';
        echo '<ul>';
        echo '<li><a href="?setup=true">Setup Database</a></li>';
        echo '<li><a href="?action=user&id=1 OR 1=1">SQL Injection - User by ID</a></li>';
        echo '<li><a href="?action=search&q=admin\' UNION SELECT 1,2,3,4,5,6,7,8--">UNION SQL Injection</a></li>';
        echo '<li><a href="?action=auth&username=admin&password=\' OR \'1\'=\'1">Authentication Bypass</a></li>';
        echo '<li><a href="?action=sort&sort=id; DROP TABLE users; --">ORDER BY Injection</a></li>';
        echo '<li><a href="?action=raw&sql=SELECT * FROM users">Raw SQL Query</a></li>';
        echo '<li><a href="?action=info">System Information</a></li>';
        echo '<li><a href="?action=table&table=users">Table Information</a></li>';
        echo '</ul>';
}
?>