/**
 * Java Spring Boot web application with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

package com.vulnerable.app;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;
import org.springframework.web.bind.annotation.*;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.beans.factory.annotation.Autowired;

import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;
import javax.sql.DataSource;
import java.sql.*;
import java.io.*;
import java.util.*;
import java.security.MessageDigest;
import java.nio.file.Files;
import java.nio.file.Paths;
import javax.xml.parsers.DocumentBuilderFactory;
import org.w3c.dom.Document;
import java.net.URL;
import java.net.URLConnection;
import java.lang.reflect.Method;

@SpringBootApplication
@RestController
public class VulnerableWebApp {

    // VULNERABILITY 1: Hardcoded database credentials
    private static final String DB_URL = "jdbc:mysql://localhost:3306/vulnerable_app";
    private static final String DB_USER = "root";
    private static final String DB_PASSWORD = "admin123";
    
    // VULNERABILITY 2: Hardcoded API keys and secrets
    private static final String JWT_SECRET = "hardcoded_jwt_secret_key_12345";
    private static final String API_KEY = "sk_test_FAKE_STRIPE_KEY_FOR_TESTING_ONLY";
    private static final String ENCRYPTION_KEY = "MySecretEncryptionKey123!";

    @Autowired
    private JdbcTemplate jdbcTemplate;

    public static void main(String[] args) {
        // VULNERABILITY 3: Logging sensitive information
        System.out.println("Starting application with DB credentials: " + DB_USER + ":" + DB_PASSWORD);
        System.out.println("JWT Secret: " + JWT_SECRET);
        
        SpringApplication.run(VulnerableWebApp.class, args);
    }

    // VULNERABILITY 4: SQL Injection
    @GetMapping("/user/{id}")
    public List<Map<String, Object>> getUser(@PathVariable String id) {
        // Direct string concatenation - SQL injection vulnerability
        String sql = "SELECT * FROM users WHERE id = " + id;
        System.out.println("Executing SQL: " + sql);
        
        return jdbcTemplate.queryForList(sql);
    }

    @GetMapping("/search")
    public List<Map<String, Object>> searchUsers(@RequestParam String query) {
        // SQL injection in search query
        String sql = "SELECT * FROM users WHERE username LIKE '%" + query + "%'";
        
        return jdbcTemplate.queryForList(sql);
    }

    // VULNERABILITY 5: Command Injection
    @GetMapping("/ping")
    public String pingHost(@RequestParam String host) {
        try {
            // Direct command execution without validation
            Process process = Runtime.getRuntime().exec("ping -c 1 " + host);
            
            BufferedReader reader = new BufferedReader(new InputStreamReader(process.getInputStream()));
            StringBuilder result = new StringBuilder();
            String line;
            
            while ((line = reader.readLine()) != null) {
                result.append(line).append("\n");
            }
            
            return result.toString();
        } catch (Exception e) {
            return "Error: " + e.getMessage();
        }
    }

    // VULNERABILITY 6: Path Traversal
    @GetMapping("/file")
    public String readFile(@RequestParam String filename) {
        try {
            // No path validation - directory traversal vulnerability
            String content = new String(Files.readAllBytes(Paths.get(filename)));
            return content;
        } catch (Exception e) {
            return "Error reading file: " + e.getMessage();
        }
    }

    // VULNERABILITY 7: Insecure Deserialization
    @PostMapping("/deserialize")
    public String deserializeObject(@RequestBody byte[] data) {
        try {
            ObjectInputStream ois = new ObjectInputStream(new ByteArrayInputStream(data));
            Object obj = ois.readObject(); // Unsafe deserialization
            return "Deserialized object: " + obj.toString();
        } catch (Exception e) {
            return "Deserialization error: " + e.getMessage();
        }
    }

    // VULNERABILITY 8: XXE (XML External Entity)
    @PostMapping("/parse-xml")
    public String parseXML(@RequestBody String xmlData) {
        try {
            DocumentBuilderFactory factory = DocumentBuilderFactory.newInstance();
            // Not disabling external entities - XXE vulnerability
            factory.setExpandEntityReferences(true);
            
            Document doc = factory.newDocumentBuilder().parse(
                new ByteArrayInputStream(xmlData.getBytes())
            );
            
            return "XML parsed successfully: " + doc.getDocumentElement().getNodeName();
        } catch (Exception e) {
            return "XML parsing error: " + e.getMessage();
        }
    }

    // VULNERABILITY 9: Server-Side Request Forgery (SSRF)
    @GetMapping("/fetch")
    public String fetchURL(@RequestParam String url) {
        try {
            // No URL validation - SSRF vulnerability
            URL target = new URL(url);
            URLConnection connection = target.openConnection();
            
            BufferedReader reader = new BufferedReader(
                new InputStreamReader(connection.getInputStream())
            );
            
            StringBuilder result = new StringBuilder();
            String line;
            
            while ((line = reader.readLine()) != null) {
                result.append(line).append("\n");
            }
            
            return result.toString();
        } catch (Exception e) {
            return "Error fetching URL: " + e.getMessage();
        }
    }

    // VULNERABILITY 10: Reflection-based Code Injection
    @PostMapping("/invoke")
    public String invokeMethod(@RequestParam String className, 
                              @RequestParam String methodName,
                              @RequestParam String parameter) {
        try {
            // Unsafe reflection - code execution vulnerability
            Class<?> clazz = Class.forName(className);
            Method method = clazz.getMethod(methodName, String.class);
            Object result = method.invoke(clazz.newInstance(), parameter);
            
            return "Method result: " + result.toString();
        } catch (Exception e) {
            return "Reflection error: " + e.getMessage();
        }
    }

    // VULNERABILITY 11: Weak Cryptography
    @GetMapping("/hash")
    public String hashPassword(@RequestParam String password) {
        try {
            // Using weak MD5 algorithm
            MessageDigest md = MessageDigest.getInstance("MD5");
            byte[] hash = md.digest(password.getBytes());
            
            StringBuilder hexString = new StringBuilder();
            for (byte b : hash) {
                String hex = Integer.toHexString(0xff & b);
                if (hex.length() == 1) {
                    hexString.append('0');
                }
                hexString.append(hex);
            }
            
            return hexString.toString();
        } catch (Exception e) {
            return "Hashing error: " + e.getMessage();
        }
    }

    // VULNERABILITY 12: Information Disclosure
    @GetMapping("/debug")
    public Map<String, Object> getDebugInfo() {
        Map<String, Object> debugInfo = new HashMap<>();
        
        // Exposing sensitive system information
        debugInfo.put("java_version", System.getProperty("java.version"));
        debugInfo.put("os_name", System.getProperty("os.name"));
        debugInfo.put("user_dir", System.getProperty("user.dir"));
        debugInfo.put("java_home", System.getProperty("java.home"));
        debugInfo.put("db_password", DB_PASSWORD);
        debugInfo.put("jwt_secret", JWT_SECRET);
        debugInfo.put("api_key", API_KEY);
        debugInfo.put("environment_vars", System.getenv());
        
        return debugInfo;
    }

    // VULNERABILITY 13: LDAP Injection
    @GetMapping("/ldap-auth")
    public String authenticateLDAP(@RequestParam String username, 
                                  @RequestParam String password) {
        try {
            // LDAP injection vulnerability
            String ldapQuery = "(&(uid=" + username + ")(password=" + password + "))";
            System.out.println("LDAP Query: " + ldapQuery);
            
            // Simulated LDAP authentication
            return "LDAP authentication result for query: " + ldapQuery;
        } catch (Exception e) {
            return "LDAP error: " + e.getMessage();
        }
    }

    // VULNERABILITY 14: Insecure File Upload
    @PostMapping("/upload")
    public String uploadFile(@RequestParam("file") org.springframework.web.multipart.MultipartFile file) {
        try {
            if (file.isEmpty()) {
                return "No file uploaded";
            }
            
            // No file type validation
            // No file size limits
            String filename = file.getOriginalFilename();
            String uploadDir = "uploads/";
            
            // No filename sanitization - path traversal possible
            File dest = new File(uploadDir + filename);
            file.transferTo(dest);
            
            // Execute uploaded JAR files (extremely dangerous)
            if (filename.endsWith(".jar")) {
                Runtime.getRuntime().exec("java -jar " + dest.getAbsolutePath());
            }
            
            // Execute uploaded class files
            if (filename.endsWith(".class")) {
                String className = filename.replace(".class", "");
                Class.forName(className);
            }
            
            return "File uploaded: " + filename;
        } catch (Exception e) {
            return "Upload error: " + e.getMessage();
        }
    }

    // VULNERABILITY 15: Race Condition
    private static int counter = 0;
    
    @GetMapping("/increment")
    public synchronized String incrementCounter() {
        // Race condition - not properly synchronized
        int currentValue = counter;
        
        // Artificial delay to simulate race condition
        try {
            Thread.sleep(10);
        } catch (InterruptedException e) {
            // Ignore
        }
        
        counter = currentValue + 1;
        return "Counter value: " + counter;
    }

    // VULNERABILITY 16: Timing Attack
    @PostMapping("/authenticate")
    public String authenticate(@RequestParam String username, @RequestParam String password) {
        Map<String, String> users = new HashMap<>();
        users.put("admin", "admin123");
        users.put("user1", "password");
        users.put("test", "test123");
        
        String storedPassword = users.get(username);
        
        if (storedPassword == null) {
            // Quick response for invalid users
            return "Invalid credentials";
        }
        
        // Timing difference reveals valid usernames
        try {
            Thread.sleep(100); // Artificial delay for valid users
        } catch (InterruptedException e) {
            // Ignore
        }
        
        if (storedPassword.equals(password)) {
            return "Authentication successful";
        } else {
            return "Invalid credentials";
        }
    }

    // VULNERABILITY 17: Expression Language Injection
    @GetMapping("/eval")
    public String evaluateExpression(@RequestParam String expression) {
        try {
            // Expression Language injection vulnerability
            javax.el.ExpressionFactory factory = javax.el.ExpressionFactory.newInstance();
            javax.el.ELContext context = new org.springframework.web.context.request.RequestContextHolder()
                .currentRequestAttributes().getReference().getELContext();
            
            javax.el.ValueExpression ve = factory.createValueExpression(context, expression, Object.class);
            Object result = ve.getValue(context);
            
            return "Expression result: " + result.toString();
        } catch (Exception e) {
            return "Expression error: " + e.getMessage();
        }
    }

    // VULNERABILITY 18: Mass Assignment
    @PostMapping("/update-user")
    public String updateUser(@RequestBody Map<String, Object> userData, @RequestParam String userId) {
        try {
            // Mass assignment vulnerability - allows updating any field
            StringBuilder sql = new StringBuilder("UPDATE users SET ");
            List<Object> params = new ArrayList<>();
            
            for (Map.Entry<String, Object> entry : userData.entrySet()) {
                sql.append(entry.getKey()).append(" = ?, ");
                params.add(entry.getValue());
            }
            
            sql.setLength(sql.length() - 2); // Remove last comma
            sql.append(" WHERE id = ?");
            params.add(userId);
            
            jdbcTemplate.update(sql.toString(), params.toArray());
            
            return "User updated successfully";
        } catch (Exception e) {
            return "Update error: " + e.getMessage();
        }
    }

    // VULNERABILITY 19: Open Redirect
    @GetMapping("/redirect")
    public void redirectUser(@RequestParam String url, HttpServletResponse response) {
        try {
            // No URL validation - open redirect vulnerability
            response.sendRedirect(url);
        } catch (Exception e) {
            // Handle error
        }
    }

    // VULNERABILITY 20: Insecure Random Number Generation
    @GetMapping("/token")
    public String generateToken() {
        // Using predictable random generation
        Random random = new Random(12345); // Fixed seed
        long token = random.nextLong();
        
        return "Generated token: " + token;
    }
}