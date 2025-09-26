# Vulnerability Scanner Testing Repository

⚠️ **WARNING: This repository contains intentional security vulnerabilities for testing purposes only. DO NOT deploy to production environments!** ⚠️

## 🔒 **IMPORTANT: Test Secrets Notice**

**ALL SECRETS IN THIS REPOSITORY ARE FAKE AND FOR TESTING ONLY**

This repository contains hardcoded API keys, passwords, and other credentials that appear real but are:
- ✅ **Fake test data** - Not real credentials
- ✅ **Example patterns** - Based on real formats but invalid
- ✅ **AWS documentation examples** - Official fake keys from AWS docs
- ✅ **Generated for testing** - Created specifically for vulnerability detection

**Examples of fake credentials included:**
- AWS Keys: `AKIAIOSFODNN7EXAMPLE` (official AWS example key)
- API Keys: `SuperSecretAPIKey123!` (test pattern)
- Passwords: `DatabasePassword123!` (test pattern)
- JWT Secrets: `my_super_secret_jwt_key_123456789` (test pattern)

These are intentionally included to test secret detection capabilities of security scanners.

## Overview

This repository serves as a comprehensive testing environment for vulnerability scanners, containing a diverse collection of security flaws across multiple programming languages, frameworks, and configuration formats. It's designed to help security professionals test and validate their vulnerability detection tools.

The repository includes **500+ distinct security vulnerabilities** spanning:
- **8 programming languages/frameworks** (Python, JavaScript/Node.js, PHP, Java, HTML/CSS/JS, SQL, YAML/JSON, Terraform/CloudFormation)
- **25+ vulnerability categories** from OWASP Top 10 and beyond
- **Real-world attack scenarios** commonly found in production environments

## Repository Structure

```
vulnerability-scanner-testing/
├── README.md
├── python/                 # Python vulnerabilities (Flask, Django, FastAPI patterns)
│   ├── web_app.py         # 30+ web vulnerabilities (SQLi, XSS, CSRF, etc.)
│   ├── database.py        # 18+ database vulnerabilities 
│   ├── crypto.py          # 20+ cryptographic vulnerabilities
│   ├── file_ops.py        # 15+ file operation vulnerabilities
│   └── requirements.txt   # 10+ vulnerable dependencies
├── javascript/            # JavaScript/Node.js vulnerabilities (Express, React patterns)
│   ├── app.js            # 25+ server-side vulnerabilities
│   ├── client.js         # 20+ client-side vulnerabilities  
│   ├── auth.js           # 15+ authentication vulnerabilities
│   └── package.json      # 15+ vulnerable npm packages
├── php/                  # PHP vulnerabilities (Laravel, WordPress patterns)
│   ├── index.php         # 25+ web application vulnerabilities
│   ├── upload.php        # 15+ file upload vulnerabilities
│   ├── database.php      # 20+ PHP database vulnerabilities
│   └── config.php        # 10+ configuration vulnerabilities
├── java/                 # Java vulnerabilities (Spring Boot, Struts patterns)
│   ├── WebApp.java       # 20+ Spring Boot vulnerabilities
│   ├── Database.java     # 15+ JDBC vulnerabilities
│   ├── Serialization.java # 10+ deserialization vulnerabilities
│   └── pom.xml           # 10+ Maven dependency vulnerabilities
├── web/                  # Client-side web vulnerabilities
│   ├── index.html        # 40+ XSS, CSRF, clickjacking vulnerabilities
│   ├── vulnerable.css    # 30+ CSS injection and UI redress attacks
│   └── vulnerable.js     # 35+ JavaScript security issues
├── config/               # Configuration vulnerabilities
│   ├── docker-compose.yml # 25+ container security issues
│   ├── nginx.conf        # 30+ web server misconfigurations
│   ├── database.yml      # 17+ database config with secrets
│   ├── secrets.env       # 25+ environment variables with secrets
│   ├── app.json          # 20+ application config vulnerabilities
│   └── kubernetes.yml    # 50+ Kubernetes security issues
├── database/             # Database vulnerabilities
│   ├── schema.sql        # 25+ SQL injection vulnerabilities
│   └── injection_examples.sql # 25+ SQL injection attack patterns
└── infrastructure/       # Infrastructure as Code vulnerabilities
    ├── main.tf           # 60+ Terraform misconfigurations
    └── cloudformation.yml # 50+ AWS CloudFormation security issues
```

## Purpose

This testing repository is designed to validate vulnerability scanners by providing real-world examples of common security issues across different:
- Programming languages
- File types  
- Vulnerability categories
- Security frameworks

## Vulnerability Categories Covered

### 1. Injection Vulnerabilities (100+ instances)
- **SQL Injection**: Union-based, Boolean-based blind, Time-based blind, Error-based, Stacked queries, Second-order
- **Command Injection**: OS command injection, PowerShell injection, Shell injection
- **Code Injection**: eval() usage, Function constructor, Dynamic imports, Expression injection
- **NoSQL Injection**: MongoDB injection, CouchDB injection, Redis injection
- **LDAP Injection**: LDAP filter injection, LDAP search injection
- **XML Injection**: XXE (XML External Entity), XML bomb, XPath injection
- **Template Injection**: Server-side template injection (SSTI)

### 2. Cross-Site Scripting (XSS) (50+ instances)
- **Reflected XSS**: URL parameter injection, HTTP header injection
- **Stored XSS**: Persistent XSS in databases, Comment injection
- **DOM-based XSS**: Hash-based XSS, PostMessage XSS, innerHTML injection
- **Blind XSS**: Delayed execution XSS, Admin panel XSS
- **CSS Injection**: Style injection, Expression() XSS, @import XSS

### 3. Authentication & Authorization (40+ instances)
- **Broken Authentication**: Weak passwords, Default credentials, Brute force vulnerabilities
- **Session Management**: Session fixation, Session hijacking, Insecure session storage
- **JWT Vulnerabilities**: Algorithm confusion, Key confusion, None algorithm
- **Privilege Escalation**: Horizontal escalation, Vertical escalation, RBAC bypass
- **OAuth Vulnerabilities**: State parameter issues, Redirect URI validation

### 4. Security Misconfigurations (80+ instances)
- **Hardcoded Secrets**: API keys, Passwords, Private keys, Tokens
- **Weak Cryptography**: MD5, SHA1, Weak encryption algorithms
- **SSL/TLS Issues**: Weak ciphers, Self-signed certificates, Mixed content
- **Debug Mode**: Debug flags enabled, Stack traces exposed
- **Default Configurations**: Default passwords, Unnecessary services enabled

### 5. Sensitive Data Exposure (60+ instances)
- **Information Disclosure**: Error messages, Debug info, Directory listings
- **Insecure Storage**: Passwords in plaintext, Unencrypted databases
- **Data in Transit**: HTTP instead of HTTPS, Unencrypted protocols
- **Logging Vulnerabilities**: Sensitive data in logs, Log injection
- **Backup Files**: Database backups exposed, Source code backups

### 6. Server-Side Request Forgery (SSRF) (20+ instances)
- **Full SSRF**: Internal network scanning, Cloud metadata access
- **Blind SSRF**: DNS exfiltration, Time-based SSRF
- **Semi-blind SSRF**: HTTP response code analysis

### 7. File Operation Vulnerabilities (30+ instances)
- **Path Traversal**: Directory traversal, Zip slip, Symlink attacks
- **File Upload**: Unrestricted file upload, Extension bypass, MIME type bypass
- **File Inclusion**: Local file inclusion (LFI), Remote file inclusion (RFI)
- **Insecure Deserialization**: Python pickle, Java serialization, PHP unserialize

### 8. Business Logic Flaws (25+ instances)
- **Race Conditions**: Time-of-check/time-of-use (TOCTOU), Payment race conditions
- **Mass Assignment**: Parameter pollution, Object injection
- **Workflow Vulnerabilities**: State machine bypass, Process flow manipulation
- **Rate Limiting**: Missing rate limits, Bypass techniques

### 9. Infrastructure & Container Security (100+ instances)
- **Docker Misconfigurations**: Privileged containers, Host network access, Secret management
- **Kubernetes Issues**: RBAC misconfigurations, Pod security contexts, Service accounts
- **Cloud Misconfigurations**: S3 bucket permissions, IAM over-privileges, Security groups
- **Web Server Issues**: Nginx/Apache misconfigurations, SSL/TLS setup, Directory permissions

### 10. Database Security (50+ instances)
- **Stored Procedures**: Dynamic SQL in procedures, Privilege escalation
- **Database Permissions**: Over-privileged users, Public schemas
- **Data Encryption**: Unencrypted columns, Weak encryption at rest
- **Backup Security**: Unencrypted backups, Accessible backup files

## Technology Coverage

### Programming Languages
- **Python**: Flask, Django patterns, async vulnerabilities, dependency issues
- **JavaScript/Node.js**: Express, React patterns, npm vulnerabilities, prototype pollution
- **PHP**: WordPress, Laravel patterns, include vulnerabilities, session issues
- **Java**: Spring Boot, Struts patterns, serialization issues, Maven vulnerabilities
- **SQL**: MySQL, PostgreSQL, SQL Server injection patterns
- **HTML/CSS/JS**: DOM manipulation, CSS injection, client-side storage issues

### Infrastructure as Code
- **Terraform**: AWS, Azure, GCP misconfigurations, hardcoded secrets
- **CloudFormation**: Security group issues, IAM over-privileges, encryption settings
- **Docker Compose**: Container security, network isolation, secret management
- **Kubernetes**: YAML misconfigurations, RBAC issues, pod security

### Configuration Files
- **Environment Variables**: .env files with secrets, configuration exposure
- **YAML/JSON**: Configuration files with hardcoded credentials
- **XML**: Configuration with XXE vulnerabilities
- **Properties Files**: Java configuration issues

## Testing Your Scanner

### Quick Start
1. Clone this repository to a secure, isolated environment
2. Point your vulnerability scanner at the repository root
3. Run comprehensive scans across all file types
4. Verify detection against the vulnerability checklist below

### Scanner Validation Checklist

#### Critical Severity (Must Detect)
- [ ] SQL injection in multiple languages (Python, PHP, Java)
- [ ] Hardcoded API keys and passwords in source code
- [ ] XSS vulnerabilities in HTML/JavaScript files
- [ ] Command injection vulnerabilities
- [ ] Insecure deserialization patterns
- [ ] Weak cryptographic algorithms (MD5, DES, etc.)
- [ ] Default/weak authentication credentials

#### High Severity (Should Detect)
- [ ] SSRF vulnerabilities in web applications
- [ ] Path traversal/directory traversal issues
- [ ] Insecure file upload implementations
- [ ] JWT security issues (algorithm confusion, weak secrets)
- [ ] Privilege escalation vulnerabilities
- [ ] Unencrypted sensitive data storage
- [ ] Missing security headers configurations

#### Medium Severity (Good to Detect)
- [ ] Information disclosure through error messages
- [ ] Session management vulnerabilities
- [ ] CSRF protection bypasses
- [ ] Prototype pollution in JavaScript
- [ ] Race condition vulnerabilities
- [ ] Weak random number generation
- [ ] Missing rate limiting implementations

#### Infrastructure Specific
- [ ] Docker container privilege escalation
- [ ] Kubernetes RBAC misconfigurations
- [ ] Cloud service over-permissions (S3, IAM)
- [ ] SSL/TLS configuration weaknesses
- [ ] Database access control issues
- [ ] Backup file security problems

### Language-Specific Testing

#### Python Scanner Testing
```bash
# Test Python-specific vulnerabilities
python_files = ["python/web_app.py", "python/database.py", "python/crypto.py", "python/file_ops.py"]
expected_vulnerabilities = ["sql_injection", "command_injection", "weak_crypto", "path_traversal", "deserialization"]
```

#### JavaScript Scanner Testing
```bash
# Test Node.js/JavaScript vulnerabilities  
js_files = ["javascript/app.js", "javascript/client.js", "web/vulnerable.js"]
expected_vulnerabilities = ["xss", "prototype_pollution", "code_injection", "ssrf", "nosql_injection"]
```

#### Infrastructure Scanner Testing
```bash
# Test infrastructure vulnerabilities
iac_files = ["infrastructure/main.tf", "infrastructure/cloudformation.yml", "config/kubernetes.yml"]
expected_vulnerabilities = ["hardcoded_secrets", "overpermissive_policies", "unencrypted_storage", "public_access"]
```

## Usage Guidelines

### ⚠️ Security Warning
- **NEVER** deploy this code to production environments
- **ONLY** use in isolated testing environments
- **ENSURE** proper network segmentation when testing
- **AVOID** connecting to real databases or external services

### Best Practices for Testing
1. **Isolated Environment**: Use dedicated test environments or containers
2. **Network Isolation**: Prevent access to production networks
3. **Logging**: Monitor all scanner activities during testing
4. **Baseline Validation**: Verify scanner detects known vulnerabilities before testing unknowns
5. **False Positive Analysis**: Document and analyze any false positives for scanner improvement

### Expected Results
A comprehensive vulnerability scanner should detect:
- **Critical vulnerabilities**: 100+ instances across injection, authentication, and crypto issues
- **High-risk configurations**: 80+ misconfigurations in infrastructure and application settings  
- **Medium-risk issues**: 50+ information disclosure and business logic flaws
- **Total detections**: 500+ distinct security issues across all categories

## Contributing

When adding new vulnerabilities:
1. **Document clearly**: Add comments explaining the vulnerability type
2. **Realistic patterns**: Use patterns found in real-world applications
3. **Multiple variants**: Include different ways to exploit the same vulnerability class
4. **Update documentation**: Add new vulnerabilities to the checklist
5. **Test coverage**: Ensure new vulnerabilities are detectable by common scanners

## File Structure Detail

```
vulnerability-scanner-testing/
├── README.md                       # This documentation
├── python/                         # Python ecosystem vulnerabilities
│   ├── web_app.py                 # Flask app: SQLi, XSS, CSRF, authentication
│   ├── database.py                # Database operations: SQLi, connection security
│   ├── crypto.py                  # Cryptography: weak algorithms, key management
│   ├── file_ops.py               # File operations: path traversal, upload issues
│   └── requirements.txt          # Dependencies: known vulnerable packages
├── javascript/                     # JavaScript/Node.js ecosystem
│   ├── app.js                    # Express server: SSRF, injection, auth bypass  
│   ├── client.js                 # Client-side: XSS, DOM manipulation, storage
│   ├── auth.js                   # Authentication: JWT issues, session problems
│   └── package.json             # NPM dependencies: vulnerable packages
├── php/                           # PHP ecosystem vulnerabilities
│   ├── index.php                # Main app: SQLi, XSS, include vulnerabilities
│   ├── upload.php               # File uploads: bypass techniques, validation
│   ├── database.php             # Database: PHP-specific SQLi patterns
│   └── config.php               # Configuration: hardcoded secrets, debug mode
├── java/                          # Java ecosystem vulnerabilities  
│   ├── WebApp.java              # Spring Boot: XXE, mass assignment, injection
│   ├── Database.java            # JDBC: SQLi, connection pooling issues
│   ├── Serialization.java       # Deserialization: unsafe object handling
│   └── pom.xml                  # Maven: vulnerable dependencies, plugins
├── web/                          # Client-side web vulnerabilities
│   ├── index.html               # XSS sinks, CSRF forms, clickjacking setup
│   ├── vulnerable.css           # CSS injection, UI redress, data exfiltration
│   └── vulnerable.js            # Client-side: storage, eval, postMessage issues
├── config/                       # Configuration and orchestration files
│   ├── docker-compose.yml       # Container: privileges, secrets, networking
│   ├── nginx.conf              # Web server: SSL, headers, proxy misconfig
│   ├── database.yml            # Database config: credentials, connection security
│   ├── secrets.env             # Environment: API keys, passwords, tokens
│   ├── app.json               # Application config: debug, CORS, validation
│   └── kubernetes.yml          # K8s: RBAC, pod security, network policies
├── database/                     # Database-specific vulnerabilities
│   ├── schema.sql              # Database schema: SQLi in stored procedures
│   └── injection_examples.sql  # SQLi patterns: union, blind, time-based
└── infrastructure/               # Infrastructure as Code vulnerabilities
    ├── main.tf                 # Terraform: AWS misconfig, hardcoded secrets
    └── cloudformation.yml      # CloudFormation: IAM, S3, EC2 security issues
```

## License

This repository is provided for educational and testing purposes only. Use at your own risk in isolated environments only.

---

**Remember**: This is a vulnerability testing repository. Every file contains intentional security flaws. Never use any code from this repository in production systems.
├── php/                  # PHP vulnerabilities
│   ├── index.php         # Web app with classic PHP vulns
│   ├── upload.php        # File upload vulnerabilities
│   ├── database.php      # PHP + MySQL vulnerabilities
│   └── config.php        # Configuration issues
├── java/                 # Java vulnerabilities
│   ├── WebApp.java       # Spring Boot vulnerabilities
│   ├── Database.java     # JDBC injection
│   ├── Serialization.java # Deserialization attacks
│   └── pom.xml          # Maven dependencies
├── web/                  # HTML/CSS/JS client-side
│   ├── index.html        # XSS and CSRF examples
│   ├── vulnerable.js     # Client-side vulnerabilities
│   └── styles.css        # CSS-based attacks
├── config/               # Configuration vulnerabilities
│   ├── docker-compose.yml # Insecure container config
│   ├── nginx.conf        # Web server misconfigurations
│   ├── database.yml      # Database config issues
│   └── secrets.env       # Exposed secrets
├── database/             # Database-related files
│   ├── schema.sql        # Insecure database schema
│   ├── queries.sql       # Vulnerable queries
│   └── migration.sql     # Migration vulnerabilities
└── infrastructure/       # Infrastructure as Code
    ├── terraform.tf      # IaC security issues
    ├── kubernetes.yaml   # K8s misconfigurations
    └── cloudformation.json # AWS config issues
```

## Testing Guidelines

1. **Automated Testing**: Use this repo to test your vulnerability scanner's detection capabilities
2. **False Positive Validation**: Verify that legitimate code patterns aren't flagged
3. **Coverage Analysis**: Ensure your scanner detects vulnerabilities across all file types
4. **Severity Assessment**: Validate that vulnerabilities are correctly categorized by severity

## Security Scanner Test Checklist

- [ ] SQL Injection detection in multiple languages
- [ ] XSS detection (all variants)
- [ ] Authentication bypass detection
- [ ] Hardcoded secret detection
- [ ] Insecure crypto detection
- [ ] SSRF detection
- [ ] Path traversal detection
- [ ] Deserialization vulnerability detection
- [ ] Configuration vulnerability detection
- [ ] Dependency vulnerability detection

## Disclaimer

This repository is for educational and testing purposes only. The code contains intentional security vulnerabilities and should never be deployed to production environments.