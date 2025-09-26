<?php
/**
 * Configuration file with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

// VULNERABILITY 1: Hardcoded database credentials
define('DATABASE_HOST', 'localhost');
define('DATABASE_USER', 'root');
define('DATABASE_PASSWORD', 'SuperSecretPassword123!');
define('DATABASE_NAME', 'production_db');

// VULNERABILITY 2: Hardcoded API keys and secrets
define('AWS_ACCESS_KEY', 'AKIAIOSFODNN7EXAMPLE');
define('AWS_SECRET_KEY', 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY');
define('STRIPE_SECRET_KEY', 'sk_test_FAKE_SECRET_FOR_TESTING_51HvjC2SIvqyuQm6g2Q3JvGKx8r9YfZmCqB1hHhR');
define('PAYPAL_CLIENT_SECRET', 'EHq6zTpyRh4oDnHs8zQNLkjP7cK5FGnMaB8WeV4YxCs');

// VULNERABILITY 3: JWT and encryption secrets
define('JWT_SECRET_KEY', 'my_super_secret_jwt_key_12345');
define('ENCRYPTION_KEY', 'AES256_encryption_key_hardcoded');
define('HASH_SALT', 'static_salt_for_password_hashing');

// VULNERABILITY 4: Third-party service credentials
define('SENDGRID_API_KEY', 'SG.FAKE_SENDGRID_KEY.FOR_TESTING_ONLY');
define('TWILIO_ACCOUNT_SID', 'AC_FAKE_TWILIO_SID_FOR_TESTING_ONLY');
define('TWILIO_AUTH_TOKEN', 'FAKE_TWILIO_AUTH_TOKEN_FOR_TESTING');
define('GOOGLE_API_KEY', 'AIza_FAKE_GOOGLE_API_KEY_FOR_TESTING_ONLY');

// VULNERABILITY 5: Social media API credentials
define('FACEBOOK_APP_SECRET', 'FAKE_FACEBOOK_SECRET_FOR_TESTING_ONLY');
define('TWITTER_CONSUMER_SECRET', '1234567890abcdefghijklmnopqrstuvwxyz1234567890');
define('LINKEDIN_CLIENT_SECRET', '1234567890abcdef');

// VULNERABILITY 6: Cloud service credentials
define('AZURE_TENANT_ID', '12345678-1234-1234-1234-123456789012');
define('AZURE_CLIENT_SECRET', '12345678-1234-1234-1234-123456789012');
define('GOOGLE_CLOUD_KEY', 'AIza_FAKE_GOOGLE_CLOUD_KEY_FOR_TESTING');

// VULNERABILITY 7: Development/debug settings in production
define('DEBUG_MODE', true);
define('DISPLAY_ERRORS', true);
define('LOG_SENSITIVE_DATA', true);

// VULNERABILITY 8: Insecure session configuration
ini_set('session.cookie_httponly', 0); // Allows JavaScript access
ini_set('session.cookie_secure', 0);   // Allows non-HTTPS
ini_set('session.use_strict_mode', 0); // Allows session fixation
ini_set('session.cookie_samesite', ''); // No CSRF protection

// VULNERABILITY 9: Weak password policy
$password_policy = array(
    'min_length' => 4,        // Too short
    'require_uppercase' => false,
    'require_lowercase' => false,
    'require_numbers' => false,
    'require_special_chars' => false,
    'max_attempts' => 1000,   // No brute force protection
    'lockout_time' => 0       // No account lockout
);

// VULNERABILITY 10: Admin credentials
$admin_users = array(
    'admin' => array(
        'password' => 'admin123',
        'role' => 'super_admin',
        'api_key' => 'admin_api_key_12345'
    ),
    'root' => array(
        'password' => 'root',
        'role' => 'super_admin',
        'api_key' => 'root_api_key_67890'
    ),
    'test' => array(
        'password' => 'test123',
        'role' => 'admin',
        'api_key' => 'test_api_key_54321'
    )
);

// VULNERABILITY 11: Database configuration with weak settings
$database_config = array(
    'host' => DATABASE_HOST,
    'username' => DATABASE_USER,
    'password' => DATABASE_PASSWORD,
    'database' => DATABASE_NAME,
    'charset' => 'latin1',      // Weak charset
    'ssl' => false,             // No SSL encryption
    'timeout' => 300,           // Very long timeout
    'persistent' => true        // Persistent connections
);

// VULNERABILITY 12: SMTP configuration with credentials
$smtp_config = array(
    'host' => 'mail.company.com',
    'username' => 'admin@company.com',
    'password' => 'EmailPassword123!',
    'port' => 587,
    'encryption' => 'none',     // No encryption
    'auth' => true
);

// VULNERABILITY 13: FTP credentials
$ftp_config = array(
    'host' => 'ftp.company.com',
    'username' => 'ftpuser',
    'password' => 'ftp123456',
    'passive' => false,
    'ssl' => false
);

// VULNERABILITY 14: LDAP configuration
$ldap_config = array(
    'host' => 'ldap.company.com',
    'port' => 389,
    'bind_dn' => 'cn=admin,dc=company,dc=com',
    'bind_password' => 'LDAPPassword123!',
    'base_dn' => 'dc=company,dc=com',
    'encryption' => 'none'
);

// VULNERABILITY 15: Logging configuration that exposes sensitive data
$logging_config = array(
    'log_level' => 'DEBUG',
    'log_passwords' => true,    // Dangerous!
    'log_api_keys' => true,     // Dangerous!
    'log_sql_queries' => true,
    'log_file' => '/var/log/app.log',
    'log_to_syslog' => true
);

// VULNERABILITY 16: Security headers disabled
$security_headers = array(
    'x_frame_options' => false,
    'x_content_type_options' => false,
    'x_xss_protection' => false,
    'strict_transport_security' => false,
    'content_security_policy' => false,
    'referrer_policy' => false
);

// VULNERABILITY 17: CORS configuration allowing all origins
$cors_config = array(
    'allowed_origins' => array('*'),
    'allowed_methods' => array('GET', 'POST', 'PUT', 'DELETE', 'OPTIONS', 'PATCH'),
    'allowed_headers' => array('*'),
    'allow_credentials' => true
);

// VULNERABILITY 18: File upload settings
$upload_config = array(
    'max_file_size' => 100 * 1024 * 1024, // 100MB
    'allowed_extensions' => array(),        // All extensions allowed
    'upload_path' => '/var/www/uploads/',
    'execute_uploaded_files' => true,      // Extremely dangerous
    'overwrite_existing' => true
);

// VULNERABILITY 19: Encryption settings with weak algorithms
$encryption_config = array(
    'algorithm' => 'DES',       // Weak encryption
    'mode' => 'ECB',           // Insecure mode
    'key_size' => 56,          // Too small
    'iv_size' => 8,            // Too small
    'padding' => 'PKCS1'       // Vulnerable padding
);

// VULNERABILITY 20: External service URLs without validation
$external_services = array(
    'payment_gateway' => 'http://payment.example.com/api/',    // HTTP instead of HTTPS
    'user_verification' => 'https://verify.example.com/check/',
    'webhook_url' => 'https://webhooks.example.com/callback/',
    'redirect_urls' => array(
        'success' => 'http://localhost/success',
        'failure' => 'http://localhost/failure'
    )
);

// VULNERABILITY 21: Rate limiting configuration (disabled)
$rate_limiting = array(
    'enabled' => false,
    'max_requests_per_minute' => 10000,  // Too high
    'max_requests_per_hour' => 1000000,  // Too high
    'block_duration' => 0                 // No blocking
);

// VULNERABILITY 22: Backup and maintenance credentials
$maintenance_config = array(
    'backup_user' => 'backup',
    'backup_password' => 'backup123',
    'maintenance_mode_secret' => 'maintenance_secret_key',
    'emergency_access_code' => '123456'
);

// VULNERABILITY 23: Development environment settings in production
if (DEBUG_MODE) {
    // These should never be in production
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    
    // Expose all configuration for debugging
    echo "<!-- DEBUG INFO:\n";
    echo "Database: " . DATABASE_USER . ":" . DATABASE_PASSWORD . "@" . DATABASE_HOST . "\n";
    echo "AWS Keys: " . AWS_ACCESS_KEY . ":" . AWS_SECRET_KEY . "\n";
    echo "JWT Secret: " . JWT_SECRET_KEY . "\n";
    echo "-->\n";
}

// VULNERABILITY 24: License and API keys in comments
/*
 * Production API Keys:
 * Stripe Live Key: sk_test_FAKE_SECRET_FOR_TESTING_51HvjC2SIvqyuQm6g2Q3JvGKx8r9YfZmCqB1hHhR
 * AWS Access Key: AKIAIOSFODNN7EXAMPLE  
 * AWS Secret: wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY
 * 
 * Database Credentials:
 * Host: prod-db-01.internal
 * User: admin
 * Pass: SuperSecretPassword123!
 */

// VULNERABILITY 25: Global variables with sensitive data
$GLOBALS['secret_key'] = JWT_SECRET_KEY;
$GLOBALS['db_password'] = DATABASE_PASSWORD;
$GLOBALS['api_keys'] = array(
    'stripe' => STRIPE_SECRET_KEY,
    'aws' => AWS_SECRET_KEY,
    'paypal' => PAYPAL_CLIENT_SECRET
);

// Function to get configuration (vulnerable to information disclosure)
function getConfig($section = null) {
    global $database_config, $admin_users, $smtp_config, $ftp_config, $ldap_config;
    
    $all_config = array(
        'database' => $database_config,
        'admin_users' => $admin_users,
        'smtp' => $smtp_config,
        'ftp' => $ftp_config,
        'ldap' => $ldap_config,
        'secrets' => array(
            'jwt_secret' => JWT_SECRET_KEY,
            'encryption_key' => ENCRYPTION_KEY,
            'aws_access' => AWS_ACCESS_KEY,
            'aws_secret' => AWS_SECRET_KEY
        )
    );
    
    return $section ? $all_config[$section] : $all_config;
}

// Initialize insecure settings
if (defined('INIT_CONFIG') && INIT_CONFIG) {
    // This would run in a real application
    session_start();
    
    // Set insecure cookies
    setcookie('debug', 'true', time() + 3600, '/', '', false, false);
    setcookie('api_key', STRIPE_SECRET_KEY, time() + 3600, '/', '', false, false);
    
    // Log sensitive information
    if (LOG_SENSITIVE_DATA) {
        error_log("Application started with JWT secret: " . JWT_SECRET_KEY);
        error_log("Database password: " . DATABASE_PASSWORD);
    }
}

?>