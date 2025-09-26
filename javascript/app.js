/**
 * Node.js Express application with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

const express = require('express');
const mysql = require('mysql');
const { exec } = require('child_process');
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const jwt = require('jsonwebtoken');
const bodyParser = require('body-parser');
const multer = require('multer');
const cookieParser = require('cookie-parser');

const app = express();
const port = 3000;

// VULNERABILITY 1: Hardcoded secrets and credentials
const JWT_SECRET = "hardcoded_jwt_secret_123";
const DB_PASSWORD = "admin123";
const API_KEY = "sk_test_FAKE_STRIPE_KEY_FOR_TESTING_ONLY";
const ENCRYPTION_KEY = "my_secret_key_123456789012345";

// VULNERABILITY 2: Database connection with hardcoded credentials
const dbConfig = {
    host: 'localhost',
    user: 'root',
    password: DB_PASSWORD,
    database: 'vulnerable_app'
};

console.log('Database config:', dbConfig); // Logging credentials

// VULNERABILITY 3: Insecure middleware configuration
app.use(express.json({ limit: '50mb' })); // No size limit protection
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());

// VULNERABILITY 4: Missing security headers
app.use((req, res, next) => {
    // No CSP, HSTS, X-Frame-Options, etc.
    res.header('X-Powered-By', 'Express 4.17.1'); // Information disclosure
    next();
});

// VULNERABILITY 5: SQL Injection
app.get('/user/:id', (req, res) => {
    const userId = req.params.id;
    const connection = mysql.createConnection(dbConfig);
    
    // Direct string interpolation - SQL injection
    const query = `SELECT * FROM users WHERE id = ${userId}`;
    console.log('Executing query:', query); // Query logging
    
    connection.query(query, (error, results) => {
        if (error) {
            res.status(500).json({ error: error.message });
        } else {
            res.json(results);
        }
        connection.end();
    });
});

// VULNERABILITY 6: Command Injection
app.get('/ping', (req, res) => {
    const host = req.query.host || 'localhost';
    
    // Direct command execution without validation
    exec(`ping -c 1 ${host}`, (error, stdout, stderr) => {
        if (error) {
            res.status(500).json({ error: error.message });
        } else {
            res.json({ output: stdout });
        }
    });
});

// VULNERABILITY 7: Path Traversal
app.get('/file', (req, res) => {
    const filename = req.query.name;
    
    if (!filename) {
        return res.status(400).json({ error: 'Filename required' });
    }
    
    // No path validation - directory traversal
    const filePath = path.join(__dirname, 'uploads', filename);
    
    fs.readFile(filePath, 'utf8', (err, data) => {
        if (err) {
            res.status(404).json({ error: 'File not found' });
        } else {
            res.send(data);
        }
    });
});

// VULNERABILITY 8: Insecure file upload
const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        cb(null, 'uploads/');
    },
    filename: (req, file, cb) => {
        // No filename sanitization
        cb(null, file.originalname);
    }
});

const upload = multer({ 
    storage: storage,
    // No file type validation
    // No file size limits
});

app.post('/upload', upload.single('file'), (req, res) => {
    if (!req.file) {
        return res.status(400).json({ error: 'No file uploaded' });
    }
    
    const uploadedFile = req.file;
    
    // Execute uploaded JavaScript files
    if (uploadedFile.originalname.endsWith('.js')) {
        try {
            const code = fs.readFileSync(uploadedFile.path, 'utf8');
            eval(code); // Code execution vulnerability
        } catch (error) {
            console.error('Execution error:', error);
        }
    }
    
    res.json({ 
        message: 'File uploaded',
        filename: uploadedFile.filename,
        path: uploadedFile.path
    });
});

// VULNERABILITY 9: NoSQL Injection
app.post('/login', (req, res) => {
    const { username, password } = req.body;
    
    // MongoDB-style NoSQL injection
    const query = {
        username: username,
        password: password
    };
    
    // Vulnerable to injections like {"$ne": null}
    console.log('Login query:', JSON.stringify(query));
    
    // Simulated database check
    if (typeof username === 'object' || typeof password === 'object') {
        // NoSQL injection successful
        res.json({ 
            success: true, 
            message: 'Login successful',
            token: jwt.sign({ user: 'admin' }, JWT_SECRET)
        });
    } else {
        res.status(401).json({ error: 'Invalid credentials' });
    }
});

// VULNERABILITY 10: JWT vulnerabilities
app.get('/profile', (req, res) => {
    const token = req.headers.authorization?.split(' ')[1];
    
    if (!token) {
        return res.status(401).json({ error: 'No token provided' });
    }
    
    try {
        // Vulnerable JWT verification
        const decoded = jwt.verify(token, JWT_SECRET, { 
            algorithms: ['HS256', 'none'] // Accepting 'none' algorithm
        });
        
        res.json({ 
            user: decoded,
            secret_data: 'This is confidential information',
            api_key: API_KEY
        });
    } catch (error) {
        res.status(401).json({ error: 'Invalid token' });
    }
});

// VULNERABILITY 11: Server-Side Request Forgery (SSRF)
app.get('/fetch', async (req, res) => {
    const url = req.query.url;
    
    if (!url) {
        return res.status(400).json({ error: 'URL required' });
    }
    
    try {
        // No URL validation - SSRF vulnerability
        const response = await fetch(url);
        const data = await response.text();
        
        res.json({ 
            status: response.status,
            data: data.substring(0, 1000) // Limit response size
        });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
});

// VULNERABILITY 12: XXE (XML External Entity)
const libxmljs = require('libxmljs');

app.post('/parse-xml', (req, res) => {
    const xmlData = req.body.xml;
    
    if (!xmlData) {
        return res.status(400).json({ error: 'XML data required' });
    }
    
    try {
        // Vulnerable XML parsing - allows XXE
        const xmlDoc = libxmljs.parseXmlString(xmlData);
        res.json({ 
            parsed: xmlDoc.toString(),
            root: xmlDoc.root().name()
        });
    } catch (error) {
        res.status(400).json({ error: 'Invalid XML' });
    }
});

// VULNERABILITY 13: Prototype Pollution
app.post('/update-config', (req, res) => {
    const config = req.body;
    
    // Merge configuration without validation
    function merge(target, source) {
        for (let key in source) {
            if (source[key] && typeof source[key] === 'object') {
                if (!target[key]) target[key] = {};
                merge(target[key], source[key]);
            } else {
                target[key] = source[key]; // Prototype pollution here
            }
        }
        return target;
    }
    
    const appConfig = {};
    merge(appConfig, config); // Vulnerable merge
    
    res.json({ 
        message: 'Configuration updated',
        config: appConfig
    });
});

// VULNERABILITY 14: Regular Expression Denial of Service (ReDoS)
app.get('/validate', (req, res) => {
    const input = req.query.input;
    
    if (!input) {
        return res.status(400).json({ error: 'Input required' });
    }
    
    // Vulnerable regex - causes ReDoS
    const vulnerableRegex = /^(([a-zA-Z]|\\d|[!#\\$%&'\\*\\+\\-\\/=\\?\\^_`{\\|}~]|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])+(\\.([a-zA-Z]|\\d|[!#\\$%&'\\*\\+\\-\\/=\\?\\^_`{\\|}~]|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])+)*)?@((([a-zA-Z]|\\d|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])|(([a-zA-Z]|\\d|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])([a-zA-Z]|\\d|-|\\.|_|~|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])*([a-zA-Z]|\\d|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])))\\.)+(([a-zA-Z]|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])|(([a-zA-Z]|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])([a-zA-Z]|\\d|-|\\.|_|~|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])*([a-zA-Z]|[\\u00A0-\\uD7FF\\uF900-\\uFDCF\\uFDF0-\\uFFEF])))$/;
    
    const isValid = vulnerableRegex.test(input);
    
    res.json({ 
        input: input,
        isValid: isValid
    });
});

// VULNERABILITY 15: Insecure randomness
app.get('/token', (req, res) => {
    // Weak random token generation
    const token = Math.random().toString(36).substr(2, 9);
    
    res.json({ 
        token: token,
        timestamp: Date.now()
    });
});

// VULNERABILITY 16: Information disclosure
app.get('/debug', (req, res) => {
    // Exposing sensitive information
    res.json({
        environment: process.env,
        version: process.version,
        platform: process.platform,
        memory: process.memoryUsage(),
        uptime: process.uptime(),
        cwd: process.cwd(),
        secret_key: JWT_SECRET,
        db_config: dbConfig
    });
});

// VULNERABILITY 17: Timing attack vulnerable authentication
const validUsers = {
    'admin': 'admin123',
    'user1': 'password123',
    'test': 'test123'
};

app.post('/auth', (req, res) => {
    const { username, password } = req.body;
    
    if (!username || !password) {
        return res.status(400).json({ error: 'Username and password required' });
    }
    
    // Timing attack vulnerable comparison
    if (validUsers[username] && validUsers[username] === password) {
        // Simulate processing delay for valid users
        setTimeout(() => {
            res.json({ 
                success: true, 
                token: jwt.sign({ user: username }, JWT_SECRET)
            });
        }, 100);
    } else {
        // Quick response for invalid users reveals timing information
        res.status(401).json({ error: 'Invalid credentials' });
    }
});

// VULNERABILITY 18: Unsafe redirect
app.get('/redirect', (req, res) => {
    const url = req.query.url;
    
    if (!url) {
        return res.status(400).json({ error: 'URL parameter required' });
    }
    
    // No validation - open redirect vulnerability
    res.redirect(url);
});

// VULNERABILITY 19: Mass assignment
app.put('/user/:id', (req, res) => {
    const userId = req.params.id;
    const updateData = req.body;
    
    // No validation of which fields can be updated
    // Allows updating sensitive fields like role, permissions, etc.
    
    console.log(`Updating user ${userId} with data:`, updateData);
    
    res.json({
        message: 'User updated',
        userId: userId,
        updatedFields: Object.keys(updateData)
    });
});

// VULNERABILITY 20: Denial of Service through resource exhaustion
app.post('/process', (req, res) => {
    const data = req.body.data;
    
    if (!data || !Array.isArray(data)) {
        return res.status(400).json({ error: 'Data array required' });
    }
    
    // No limits on array size or processing time
    const results = [];
    
    for (let i = 0; i < data.length; i++) {
        // CPU-intensive operation without limits
        for (let j = 0; j < 10000000; j++) {
            Math.sqrt(j);
        }
        results.push(data[i] * 2);
    }
    
    res.json({ results });
});

// Start the vulnerable server
app.listen(port, '0.0.0.0', () => {
    console.log(`Vulnerable app listening on http://0.0.0.0:${port}`);
    console.log(`JWT Secret: ${JWT_SECRET}`);
    console.log(`API Key: ${API_KEY}`);
});