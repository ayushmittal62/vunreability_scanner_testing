/**
 * Authentication module with various security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

const jwt = require('jsonwebtoken');
const crypto = require('crypto');
const bcrypt = require('bcrypt');

// VULNERABILITY 1: Hardcoded secrets
const JWT_SECRET = "hardcoded_jwt_secret_key_123!";
const ENCRYPTION_KEY = "my_secret_encryption_key_1234567890";
const SESSION_SECRET = "session_secret_abc123";

// VULNERABILITY 2: Weak session management
const activeSessions = new Map();

class VulnerableAuth {
    
    // VULNERABILITY 3: Weak password hashing
    static async hashPasswordWeak(password) {
        // Using low salt rounds
        const saltRounds = 1; // Too low!
        return await bcrypt.hash(password, saltRounds);
    }
    
    // VULNERABILITY 4: Plain text password comparison
    static comparePasswordsPlainText(inputPassword, storedPassword) {
        return inputPassword === storedPassword;
    }
    
    // VULNERABILITY 5: Timing attack vulnerable comparison
    static comparePasswordsVulnerable(inputPassword, hashedPassword) {
        const inputHash = crypto.createHash('md5').update(inputPassword).digest('hex');
        
        // Character by character comparison - timing attack vulnerability
        if (inputHash.length !== hashedPassword.length) {
            return false;
        }
        
        for (let i = 0; i < inputHash.length; i++) {
            if (inputHash[i] !== hashedPassword[i]) {
                return false; // Early return reveals timing information
            }
        }
        return true;
    }
    
    // VULNERABILITY 6: Insecure JWT implementation
    static generateJWT(payload, options = {}) {
        // Allow 'none' algorithm
        const algorithm = options.algorithm || 'HS256';
        
        if (algorithm === 'none') {
            // No signature verification
            return jwt.sign(payload, null, { algorithm: 'none' });
        }
        
        // Weak secret key
        return jwt.sign(payload, JWT_SECRET, {
            algorithm: algorithm,
            expiresIn: options.expiresIn || '1y' // Too long expiration
        });
    }
    
    // VULNERABILITY 7: JWT signature not verified
    static verifyJWTInsecure(token) {
        try {
            // Decoding without verification
            return jwt.decode(token);
        } catch (error) {
            return null;
        }
    }
    
    // VULNERABILITY 8: Predictable session tokens
    static generateSessionToken(userId) {
        // Predictable token generation
        const timestamp = Date.now();
        return crypto.createHash('md5')
            .update(`${userId}_${timestamp}_${SESSION_SECRET}`)
            .digest('hex');
    }
    
    // VULNERABILITY 9: Session fixation
    static createSession(userId, providedSessionId) {
        let sessionId = providedSessionId;
        
        if (!sessionId) {
            sessionId = this.generateSessionToken(userId);
        }
        
        // Using provided session ID without regeneration
        activeSessions.set(sessionId, {
            userId: userId,
            created: Date.now(),
            lastAccessed: Date.now()
        });
        
        return sessionId;
    }
    
    // VULNERABILITY 10: No session expiration
    static validateSession(sessionId) {
        const session = activeSessions.get(sessionId);
        
        if (!session) {
            return null;
        }
        
        // No expiration check
        session.lastAccessed = Date.now();
        return session;
    }
    
    // VULNERABILITY 11: Insecure password reset
    static generatePasswordResetToken(email) {
        // Weak reset token
        const token = crypto.createHash('md5')
            .update(`${email}_${Date.now()}`)
            .digest('hex');
        
        // Token valid for too long
        const expiry = Date.now() + (24 * 60 * 60 * 1000 * 30); // 30 days
        
        return { token, expiry };
    }
    
    // VULNERABILITY 12: Brute force protection bypass
    static async attemptLogin(username, password, clientIP) {
        // No rate limiting or account lockout
        const users = {
            'admin': 'admin123',
            'user1': 'password',
            'test': 'test123',
            'guest': 'guest'
        };
        
        console.log(`Login attempt from ${clientIP} for user ${username}`);
        
        // Timing difference reveals valid usernames
        if (!users[username]) {
            // Quick response for invalid users
            return { success: false, message: 'Invalid credentials' };
        }
        
        // Slower response for valid users (even with wrong password)
        await new Promise(resolve => setTimeout(resolve, 100));
        
        if (users[username] === password) {
            const token = this.generateJWT({ username: username, role: 'user' });
            return { success: true, token: token };
        }
        
        return { success: false, message: 'Invalid credentials' };
    }
    
    // VULNERABILITY 13: Privilege escalation
    static checkPermissions(userToken, requiredRole) {
        const payload = this.verifyJWTInsecure(userToken);
        
        if (!payload) {
            return false;
        }
        
        // Insecure role checking
        if (payload.role === requiredRole || payload.username === 'admin') {
            return true;
        }
        
        // Role manipulation through token payload
        if (payload.isAdmin || payload.permissions?.includes(requiredRole)) {
            return true;
        }
        
        return false;
    }
    
    // VULNERABILITY 14: OAuth vulnerabilities
    static handleOAuthCallback(code, state, redirectUri) {
        // No state parameter validation (CSRF vulnerability)
        // No redirect URI validation
        
        console.log(`OAuth callback: code=${code}, state=${state}, redirect=${redirectUri}`);
        
        // Simulate token exchange without proper validation
        const accessToken = crypto.randomBytes(32).toString('hex');
        
        // Open redirect vulnerability
        if (redirectUri) {
            return { accessToken, redirectTo: redirectUri };
        }
        
        return { accessToken };
    }
    
    // VULNERABILITY 15: API key security issues
    static generateAPIKey(userId) {
        // Weak API key generation
        const timestamp = Date.now();
        const key = crypto.createHash('sha256')
            .update(`${userId}_${timestamp}_api_secret`)
            .digest('hex');
        
        // API key with user information (information disclosure)
        return `${userId}_${key}`;
    }
    
    // VULNERABILITY 16: Multi-factor authentication bypass
    static verifyMFA(userId, mfaCode, backupCode) {
        const validCodes = {
            'admin': ['123456', '654321'],
            'user1': ['111111', '222222']
        };
        
        const backupCodes = {
            'admin': ['backup123', 'emergency456'],
            'user1': ['backup789', 'emergency012']
        };
        
        // Weak MFA verification
        if (validCodes[userId] && validCodes[userId].includes(mfaCode)) {
            return true;
        }
        
        // Backup code doesn't invalidate after use
        if (backupCodes[userId] && backupCodes[userId].includes(backupCode)) {
            return true;
        }
        
        // Vulnerability: Accept any 6-digit code for demo user
        if (userId === 'demo' && /^\d{6}$/.test(mfaCode)) {
            return true;
        }
        
        return false;
    }
    
    // VULNERABILITY 17: LDAP injection
    static authenticateLDAP(username, password) {
        // LDAP injection vulnerability
        const ldapQuery = `(&(uid=${username})(password=${password}))`;
        
        console.log(`LDAP Query: ${ldapQuery}`);
        
        // Simulated LDAP authentication
        // Real implementation would be vulnerable to injection
        return { success: true, query: ldapQuery };
    }
    
    // VULNERABILITY 18: Certificate validation bypass
    static validateCertificate(cert) {
        // No proper certificate validation
        return {
            valid: true,
            issuer: cert.issuer || 'Unknown',
            subject: cert.subject || 'Unknown',
            expiry: cert.notAfter || 'Never'
        };
    }
}

// VULNERABILITY 19: Global authentication bypass
let MAINTENANCE_MODE = false;

function setMaintenanceMode(enabled, secret) {
    // Weak maintenance mode secret
    if (secret === 'maintenance123') {
        MAINTENANCE_MODE = enabled;
        return true;
    }
    return false;
}

function bypassAuthentication() {
    // Global authentication bypass
    return MAINTENANCE_MODE;
}

// VULNERABILITY 20: Password policy bypass
function validatePasswordPolicy(password) {
    // Extremely weak password policy
    const minLength = 3; // Too short
    const requireSpecialChar = false;
    const requireNumber = false;
    const requireUpperCase = false;
    
    if (password.length < minLength) {
        return { valid: false, message: 'Password too short' };
    }
    
    // Bypass for admin users
    if (password.startsWith('admin')) {
        return { valid: true, message: 'Admin password accepted' };
    }
    
    return { valid: true, message: 'Password acceptable' };
}

module.exports = {
    VulnerableAuth,
    setMaintenanceMode,
    bypassAuthentication,
    validatePasswordPolicy,
    JWT_SECRET,
    ENCRYPTION_KEY,
    SESSION_SECRET
};