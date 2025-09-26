-- Database schema and queries with multiple SQL injection vulnerabilities
-- WARNING: Contains intentional security flaws for testing purposes

-- VULNERABILITY 1: Table creation with weak constraints
CREATE DATABASE IF NOT EXISTS vulnerable_app;
USE vulnerable_app;

-- Users table with minimal security
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,  -- Assuming plaintext storage elsewhere
    email VARCHAR(100),
    role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    api_key VARCHAR(255),
    reset_token VARCHAR(255),
    last_login TIMESTAMP NULL
);

-- VULNERABILITY 2: Default admin user with weak password
INSERT INTO users (username, password, email, role, api_key) VALUES 
('admin', 'admin123', 'admin@company.com', 'admin', 'admin_api_key_123456'),
('test', 'password', 'test@company.com', 'user', 'test_api_key_789012'),
('guest', '', 'guest@company.com', 'user', ''),
('service', 'ServicePassword123!', 'service@company.com', 'admin', 'service_key_abc123'),
('backup', 'backup', 'backup@company.com', 'admin', 'backup_key_def456');

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    category_id INT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_published BOOLEAN DEFAULT FALSE
);

-- Sample products
INSERT INTO products (name, description, price, category_id, user_id, is_published) VALUES
('Laptop', 'High-performance laptop', 999.99, 1, 1, TRUE),
('Phone', 'Latest smartphone', 699.99, 2, 1, TRUE),
('Tablet', 'Portable tablet device', 399.99, 2, 2, FALSE);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10,2),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method VARCHAR(50),
    shipping_address TEXT
);

-- Comments table
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_id INT,
    comment TEXT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_approved BOOLEAN DEFAULT FALSE
);

-- VULNERABILITY 3: Stored procedures with SQL injection vulnerabilities
DELIMITER //

-- Vulnerable login procedure
CREATE PROCEDURE LoginUser(IN input_username VARCHAR(50), IN input_password VARCHAR(255))
BEGIN
    -- VULNERABILITY: Direct string concatenation allows SQL injection
    SET @sql = CONCAT('SELECT id, username, role FROM users WHERE username = "', input_username, '" AND password = "', input_password, '"');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

-- Vulnerable search procedure
CREATE PROCEDURE SearchProducts(IN search_term VARCHAR(100), IN category VARCHAR(50))
BEGIN
    -- VULNERABILITY: Unescaped input in LIKE clause
    SET @sql = CONCAT('SELECT * FROM products WHERE name LIKE "%', search_term, '%" AND category_id = ', category);
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

-- Vulnerable user management procedure
CREATE PROCEDURE GetUserOrders(IN user_identifier VARCHAR(100))
BEGIN
    -- VULNERABILITY: No input validation allows injection
    SET @sql = CONCAT('SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id WHERE o.user_id = ', user_identifier);
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

-- Vulnerable reporting procedure
CREATE PROCEDURE GenerateReport(IN date_from VARCHAR(20), IN date_to VARCHAR(20), IN report_type VARCHAR(50))
BEGIN
    -- VULNERABILITY: Multiple injection points
    SET @sql = CONCAT('SELECT * FROM ', report_type, ' WHERE created_at BETWEEN "', date_from, '" AND "', date_to, '"');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

DELIMITER ;

-- VULNERABILITY 4: Views with security issues
-- View exposes sensitive information
CREATE VIEW user_details AS
SELECT 
    id,
    username,
    password,  -- Exposing passwords in view
    email,
    role,
    api_key,   -- Exposing API keys
    reset_token,  -- Exposing reset tokens
    last_login
FROM users;

-- VULNERABILITY 5: Functions with injection vulnerabilities
DELIMITER //

CREATE FUNCTION GetUserByEmail(input_email VARCHAR(100)) RETURNS TEXT READS SQL DATA
BEGIN
    DECLARE result TEXT;
    -- VULNERABILITY: String concatenation in function
    SET @sql = CONCAT('SELECT CONCAT(username, ":", password, ":", role) FROM users WHERE email = "', input_email, '"');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    GET DIAGNOSTICS @row_count = ROW_COUNT;
    DEALLOCATE PREPARE stmt;
    RETURN @row_count;
END //

DELIMITER ;

-- VULNERABILITY 6: Triggers with security flaws
DELIMITER //

CREATE TRIGGER log_user_changes 
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    -- VULNERABILITY: Trigger logs sensitive data without encryption
    INSERT INTO audit_log (table_name, record_id, old_values, new_values, timestamp)
    VALUES ('users', NEW.id, 
            CONCAT('username:', OLD.username, ',password:', OLD.password, ',email:', OLD.email),
            CONCAT('username:', NEW.username, ',password:', NEW.password, ',email:', NEW.email),
            NOW());
END //

DELIMITER ;

-- Create audit log table (referenced in trigger)
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(50),
    record_id INT,
    old_values TEXT,
    new_values TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_session VARCHAR(100)
);

-- VULNERABILITY 7: Sample vulnerable queries that would be used in application
-- These demonstrate common SQL injection patterns

-- Direct concatenation examples (commented as they would be in application code)
/*
-- Login query vulnerable to SQL injection
SELECT * FROM users WHERE username = '$username' AND password = '$password';
-- Example injection: ' OR '1'='1' --

-- Product search vulnerable to injection  
SELECT * FROM products WHERE name LIKE '%$search_term%' AND category_id = $category;
-- Example injection: '; DROP TABLE users; --

-- User lookup by ID vulnerable to union injection
SELECT id, username, email FROM users WHERE id = $user_id;
-- Example injection: 1 UNION SELECT password, api_key, reset_token FROM users WHERE role='admin'

-- Comment insertion vulnerable to injection
INSERT INTO comments (product_id, user_id, comment) VALUES ($product_id, $user_id, '$comment');
-- Example injection: 1), (1, 1, 'injected comment'); DELETE FROM products; --

-- Order filtering vulnerable to injection
SELECT * FROM orders WHERE status = '$status' ORDER BY $sort_column $sort_direction;
-- Example injection: completed'; DROP TABLE orders; SELECT * FROM users WHERE '1'='1

-- Dynamic table name injection
SELECT * FROM $table_name WHERE created_at > '$date';
-- Example injection: users; DROP TABLE products; SELECT * FROM users WHERE '1'='1

-- Boolean-based blind SQL injection
SELECT * FROM products WHERE id = $id AND is_published = true;
-- Example injection: 1 AND (SELECT SUBSTRING(password,1,1) FROM users WHERE username='admin')='a'

-- Time-based blind SQL injection
SELECT * FROM users WHERE username = '$username';
-- Example injection: admin' AND SLEEP(5) AND '1'='1

-- Error-based SQL injection
SELECT * FROM products WHERE category_id = $category;
-- Example injection: 1 AND EXTRACTVALUE(1, CONCAT(0x7e, (SELECT password FROM users WHERE username='admin'), 0x7e))
*/

-- VULNERABILITY 8: Database configuration tables with sensitive data
CREATE TABLE config_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    is_sensitive BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert configuration with sensitive information
INSERT INTO config_settings (setting_name, setting_value, description, is_sensitive) VALUES
('db_password', 'DatabasePassword123!', 'Main database password', TRUE),
('api_secret_key', 'SuperSecretAPIKey123!', 'API authentication key', TRUE),
('jwt_secret', 'my_jwt_secret_key_123456789', 'JWT signing secret', TRUE),
('stripe_secret_key', 'sk_test_FAKE_SECRET_FOR_TESTING_51HvjC2SIvqyuQm6g2Q3JvGKx8r9YfZmCqB1hHhR', 'Stripe payment secret', TRUE),
('aws_access_key', 'AKIAIOSFODNN7EXAMPLE', 'AWS access key', TRUE),
('aws_secret_key', 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY', 'AWS secret key', TRUE),
('admin_email', 'admin@company.com', 'Administrator email address', FALSE),
('smtp_password', 'EmailPassword123!', 'SMTP server password', TRUE),
('redis_password', 'RedisPassword123!', 'Redis cache password', TRUE),
('backup_encryption_key', 'BackupEncryptionKey123456789', 'Database backup encryption key', TRUE);

-- VULNERABILITY 9: User sessions table storing sensitive data
CREATE TABLE user_sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT,
    session_data TEXT,  -- Often contains serialized sensitive data
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Sample session data with embedded sensitive information
INSERT INTO user_sessions (id, user_id, session_data, ip_address, user_agent) VALUES
('sess_123abc', 1, '{"username":"admin","password":"admin123","role":"admin","api_key":"admin_api_key_123456","csrf_token":"abc123"}', '192.168.1.100', 'Mozilla/5.0...'),
('sess_456def', 2, '{"username":"test","password":"password","role":"user","last_action":"view_products","session_token":"def456"}', '192.168.1.101', 'Chrome/91.0...');

-- VULNERABILITY 10: Payment information table with PCI compliance issues
CREATE TABLE payment_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    card_number VARCHAR(19),  -- Should never store full card numbers
    card_holder_name VARCHAR(100),
    expiry_month INT,
    expiry_year INT,
    cvv VARCHAR(4),  -- Should never store CVV
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_primary BOOLEAN DEFAULT FALSE
);

-- Sample payment data (PCI violation)
INSERT INTO payment_info (user_id, card_number, card_holder_name, expiry_month, expiry_year, cvv) VALUES
(1, '4111-1111-1111-1111', 'John Admin', 12, 2025, '123'),
(2, '5555-5555-5555-4444', 'Test User', 06, 2024, '456');

-- VULNERABILITY 11: API logs table storing sensitive request data
CREATE TABLE api_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    endpoint VARCHAR(255),
    method VARCHAR(10),
    request_headers TEXT,
    request_body TEXT,  -- May contain sensitive data like passwords
    response_body TEXT,
    status_code INT,
    user_id INT,
    ip_address VARCHAR(45),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample API logs with sensitive data
INSERT INTO api_logs (endpoint, method, request_headers, request_body, response_body, status_code, user_id, ip_address) VALUES
('/api/login', 'POST', '{"Content-Type":"application/json","Authorization":"Bearer token123"}', '{"username":"admin","password":"admin123"}', '{"token":"jwt_token_abc123","user":{"id":1,"role":"admin"}}', 200, 1, '192.168.1.100'),
('/api/users', 'GET', '{"Authorization":"Bearer admin_token"}', '', '[{"id":1,"username":"admin","password":"admin123","api_key":"admin_api_key_123456"}]', 200, 1, '192.168.1.100');

-- VULNERABILITY 12: Database permissions and grants with excessive privileges
-- These would typically be run during setup/migration

-- Create users with excessive privileges
-- CREATE USER 'webapp'@'%' IDENTIFIED BY 'WebAppPassword123!';
-- GRANT ALL PRIVILEGES ON *.* TO 'webapp'@'%' WITH GRANT OPTION;

-- CREATE USER 'readonly'@'%' IDENTIFIED BY 'ReadOnlyPass123!';  
-- GRANT ALL PRIVILEGES ON vulnerable_app.* TO 'readonly'@'%';  -- Should only have SELECT

-- CREATE USER 'backup'@'%' IDENTIFIED BY '';  -- Empty password
-- GRANT SELECT, LOCK TABLES, SHOW VIEW ON *.* TO 'backup'@'%';

-- VULNERABILITY 13: Additional tables for testing various injection types
CREATE TABLE file_uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    filename VARCHAR(255),
    file_path TEXT,
    mime_type VARCHAR(100),
    file_size BIGINT,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_public BOOLEAN DEFAULT FALSE,
    download_count INT DEFAULT 0
);

CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    log_level ENUM('DEBUG', 'INFO', 'WARN', 'ERROR'),
    message TEXT,
    source_file VARCHAR(255),
    line_number INT,
    user_id INT,
    session_id VARCHAR(128),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    additional_data JSON
);

-- Insert sample data with potential injection points
INSERT INTO file_uploads (user_id, filename, file_path, mime_type, file_size, is_public) VALUES
(1, 'document.pdf', '/uploads/user1/document.pdf', 'application/pdf', 1024000, TRUE),
(2, 'image.jpg', '/uploads/user2/image.jpg', 'image/jpeg', 512000, FALSE),
(1, '../../../etc/passwd', '/uploads/user1/../../../etc/passwd', 'text/plain', 1024, FALSE); -- Path traversal attempt

INSERT INTO system_logs (log_level, message, source_file, line_number, user_id, additional_data) VALUES
('INFO', 'User login successful', 'auth.php', 45, 1, '{"ip":"192.168.1.100","user_agent":"Mozilla/5.0"}'),
('ERROR', 'SQL injection attempt detected: SELECT * FROM users WHERE id = 1 UNION SELECT password FROM users', 'database.php', 123, NULL, '{"query":"malicious","blocked":false}'),
('DEBUG', 'API key used: admin_api_key_123456', 'api.php', 67, 1, '{"endpoint":"/api/users","method":"GET"}');