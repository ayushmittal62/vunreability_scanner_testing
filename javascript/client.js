/**
 * Client-side JavaScript with multiple security vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

// VULNERABILITY 1: Hardcoded API keys and secrets
const API_KEY = "sk_test_FAKE_STRIPE_KEY_FOR_TESTING_ONLY";
const SECRET_TOKEN = "secret_client_token_123";
const STRIPE_PUBLIC_KEY = "pk_test_FAKE_PUBLIC_KEY_FOR_TESTING_ONLY";

// VULNERABILITY 2: XSS vulnerabilities
function displayUserInput(input) {
    // Direct DOM manipulation without sanitization
    document.getElementById('output').innerHTML = input; // XSS vulnerability
}

function showMessage(message) {
    // Another XSS vector
    document.write(`<div class="message">${message}</div>`);
}

function updateProfile(name, bio) {
    // DOM-based XSS
    const profileDiv = document.querySelector('.profile');
    profileDiv.innerHTML = `<h3>${name}</h3><p>${bio}</p>`;
}

// VULNERABILITY 3: DOM-based XSS
function processUrlParameters() {
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');
    const redirect = urlParams.get('redirect');
    
    if (message) {
        // Reflecting URL parameters without sanitization
        document.getElementById('alert').innerHTML = message;
    }
    
    if (redirect) {
        // Open redirect vulnerability
        window.location.href = redirect;
    }
}

// VULNERABILITY 4: Insecure local storage usage
function storeUserData(username, password, creditCard) {
    // Storing sensitive data in localStorage
    localStorage.setItem('username', username);
    localStorage.setItem('password', password); // Plain text password
    localStorage.setItem('creditCard', creditCard);
    localStorage.setItem('apiKey', API_KEY);
    localStorage.setItem('sessionToken', SECRET_TOKEN);
}

function getUserData() {
    // Exposing sensitive data from storage
    return {
        username: localStorage.getItem('username'),
        password: localStorage.getItem('password'),
        creditCard: localStorage.getItem('creditCard'),
        apiKey: localStorage.getItem('apiKey')
    };
}

// VULNERABILITY 5: Eval-based code injection
function processUserCode(userCode) {
    try {
        // Direct eval of user input
        const result = eval(userCode); // Code injection vulnerability
        return result;
    } catch (error) {
        console.error('Code execution error:', error);
    }
}

function dynamicFunction(functionBody) {
    // Dynamic function creation
    const userFunction = new Function('return ' + functionBody);
    return userFunction();
}

// VULNERABILITY 6: JSONP callback injection
function loadJsonp(url, callback) {
    const script = document.createElement('script');
    // No validation of callback parameter
    script.src = `${url}?callback=${callback}`;
    document.head.appendChild(script);
}

// VULNERABILITY 7: Insecure AJAX requests
function makeApiRequest(endpoint, data) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', endpoint, true);
    
    // No CSRF protection
    // Sending credentials with cross-origin requests
    xhr.withCredentials = true;
    
    // No input validation
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-API-Key', API_KEY); // Exposing API key
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Processing response without validation
            const response = JSON.parse(xhr.responseText);
            document.getElementById('result').innerHTML = response.html; // Potential XSS
        }
    };
    
    xhr.send(JSON.stringify(data));
}

// VULNERABILITY 8: Prototype pollution
function mergeObjects(target, source) {
    for (let key in source) {
        if (source[key] !== null && typeof source[key] === 'object') {
            if (!target[key]) target[key] = {};
            mergeObjects(target[key], source[key]);
        } else {
            target[key] = source[key]; // Prototype pollution vulnerability
        }
    }
    return target;
}

// VULNERABILITY 9: Insecure random number generation
function generateSessionId() {
    // Weak random generation
    return Math.random().toString(36).substr(2, 9);
}

function generateToken() {
    // Predictable token generation
    const timestamp = Date.now();
    return btoa(`${timestamp}_${Math.random()}`);
}

// VULNERABILITY 10: Client-side authentication bypass
let isAuthenticated = false;
let userRole = 'guest';

function authenticate(username, password) {
    // Client-side authentication (easily bypassed)
    if (username === 'admin' && password === 'admin123') {
        isAuthenticated = true;
        userRole = 'admin';
        localStorage.setItem('auth', 'true');
        localStorage.setItem('role', 'admin');
        return true;
    }
    return false;
}

function checkAccess(requiredRole) {
    // Client-side access control (bypassable)
    const auth = localStorage.getItem('auth');
    const role = localStorage.getItem('role');
    
    return auth === 'true' && role === requiredRole;
}

// VULNERABILITY 11: Information disclosure
function debugInfo() {
    // Exposing sensitive client information
    return {
        userAgent: navigator.userAgent,
        platform: navigator.platform,
        language: navigator.language,
        cookieEnabled: navigator.cookieEnabled,
        onLine: navigator.onLine,
        url: window.location.href,
        referrer: document.referrer,
        localStorage: localStorage,
        sessionStorage: sessionStorage,
        cookies: document.cookie
    };
}

// VULNERABILITY 12: Insecure iframe usage
function loadExternalContent(url) {
    // Loading external content without validation
    const iframe = document.createElement('iframe');
    iframe.src = url; // No domain validation
    iframe.style.width = '100%';
    iframe.style.height = '500px';
    document.body.appendChild(iframe);
}

// VULNERABILITY 13: PostMessage vulnerabilities
window.addEventListener('message', function(event) {
    // No origin validation
    const data = event.data;
    
    if (data.type === 'update') {
        // Processing messages from any origin
        document.getElementById('content').innerHTML = data.html; // XSS
    }
    
    if (data.type === 'redirect') {
        window.location.href = data.url; // Open redirect
    }
    
    if (data.type === 'eval') {
        eval(data.code); // Code execution
    }
});

function sendMessage(targetWindow, message) {
    // Sending sensitive data via postMessage
    targetWindow.postMessage({
        type: 'sensitive',
        apiKey: API_KEY,
        userToken: SECRET_TOKEN,
        userData: getUserData()
    }, '*'); // Wildcard origin
}

// VULNERABILITY 14: RegEx Denial of Service
function validateEmail(email) {
    // Vulnerable regex causing ReDoS
    const emailRegex = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    const vulnerableRegex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    
    // This can cause ReDoS with crafted input
    return vulnerableRegex.test(email);
}

// VULNERABILITY 15: Timing attacks
function compareSecrets(userSecret, actualSecret) {
    // Vulnerable to timing attacks
    if (userSecret.length !== actualSecret.length) {
        return false;
    }
    
    for (let i = 0; i < userSecret.length; i++) {
        if (userSecret[i] !== actualSecret[i]) {
            return false; // Early return reveals timing information
        }
    }
    return true;
}

// VULNERABILITY 16: WebSocket security issues
function connectWebSocket() {
    // Insecure WebSocket connection
    const ws = new WebSocket('ws://localhost:8080');
    
    ws.onmessage = function(event) {
        const data = JSON.parse(event.data);
        // No validation of incoming data
        document.getElementById('messages').innerHTML += data.html; // XSS
        
        if (data.eval) {
            eval(data.eval); // Remote code execution
        }
    };
    
    ws.onopen = function() {
        // Sending sensitive data over WebSocket
        ws.send(JSON.stringify({
            type: 'auth',
            apiKey: API_KEY,
            token: SECRET_TOKEN,
            userData: getUserData()
        }));
    };
}

// VULNERABILITY 17: Clickjacking preparation
function enableClickjacking() {
    // Removing frame-busting code
    if (top !== self) {
        // This should prevent framing, but it's commented out
        // top.location = self.location;
    }
}

// VULNERABILITY 18: CSRF token exposure
let csrfToken = null;

function getCsrfToken() {
    // Weak CSRF token generation
    csrfToken = Math.random().toString(36).substr(2, 9);
    
    // Exposing CSRF token in URL
    window.history.pushState({}, '', `?csrf=${csrfToken}`);
    
    return csrfToken;
}

// VULNERABILITY 19: Insecure cookie handling
function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    
    // Insecure cookie - no HttpOnly, Secure, or SameSite
    document.cookie = `${name}=${value};expires=${date.toUTCString()};path=/`;
}

function setSessionCookie(sessionId) {
    // Session cookie without security flags
    setCookie('session', sessionId, 30);
    setCookie('auth_token', SECRET_TOKEN, 30);
    setCookie('api_key', API_KEY, 30);
}

// VULNERABILITY 20: File upload client-side validation bypass
function validateFile(file) {
    // Client-side only validation (easily bypassed)
    const allowedTypes = ['image/jpeg', 'image/png'];
    const maxSize = 1024 * 1024; // 1MB
    
    if (!allowedTypes.includes(file.type)) {
        alert('Invalid file type');
        return false;
    }
    
    if (file.size > maxSize) {
        alert('File too large');
        return false;
    }
    
    return true; // This can be bypassed by modifying client-side code
}

// Initialize vulnerable behaviors when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Process URL parameters (XSS vector)
    processUrlParameters();
    
    // Enable clickjacking
    enableClickjacking();
    
    // Get CSRF token
    getCsrfToken();
    
    // Set insecure session cookie
    setSessionCookie(generateSessionId());
    
    // Log sensitive information
    console.log('Debug info:', debugInfo());
    console.log('API Key:', API_KEY);
    console.log('Secret Token:', SECRET_TOKEN);
});

// Export functions for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        displayUserInput,
        processUserCode,
        mergeObjects,
        generateSessionId,
        validateEmail,
        compareSecrets
    };
}