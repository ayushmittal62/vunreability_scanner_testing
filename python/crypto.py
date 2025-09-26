#!/usr/bin/env python3
"""
Cryptographic vulnerabilities and insecure implementations
WARNING: Contains intentional security flaws for testing purposes
"""

import hashlib
import random
import string
import base64
from cryptography.hazmat.primitives.ciphers import Cipher, algorithms, modes
from cryptography.hazmat.primitives import hashes, serialization
from cryptography.hazmat.primitives.asymmetric import rsa, padding
from cryptography.hazmat.primitives.kdf.pbkdf2 import PBKDF2HMAC
import os
import secrets

# VULNERABILITY 1: Hardcoded cryptographic keys
HARDCODED_KEY = b"this_is_a_secret_key_12345678"
SECRET_KEY = "MySecretKey123!"
API_SECRET = "sk_test_FAKE_STRIPE_KEY_FOR_TESTING_ONLY"

# VULNERABILITY 2: Weak random number generation
def generate_weak_token():
    # Using predictable random instead of cryptographically secure
    random.seed(1234)  # Fixed seed makes it predictable
    return ''.join(random.choices(string.ascii_letters + string.digits, k=32))

def generate_weak_password():
    # Weak password generation
    return random.choice(['password', 'admin', '123456', 'qwerty'])

# VULNERABILITY 3: Insecure hash algorithms
def hash_password_md5(password):
    # MD5 is cryptographically broken
    return hashlib.md5(password.encode()).hexdigest()

def hash_password_sha1(password):
    # SHA1 is deprecated and vulnerable
    return hashlib.sha1(password.encode()).hexdigest()

def hash_password_no_salt(password):
    # SHA256 without salt - vulnerable to rainbow table attacks
    return hashlib.sha256(password.encode()).hexdigest()

# VULNERABILITY 4: Weak salt generation
def hash_with_weak_salt(password):
    # Predictable salt
    salt = "fixed_salt_123"
    return hashlib.sha256((password + salt).encode()).hexdigest()

def hash_with_short_salt(password):
    # Salt too short
    salt = random.randint(1, 999)
    return hashlib.sha256((password + str(salt)).encode()).hexdigest()

# VULNERABILITY 5: Insecure key derivation
def derive_key_weak(password, iterations=1000):
    # Too few iterations for PBKDF2
    salt = b"shortsalt"  # Fixed short salt
    kdf = PBKDF2HMAC(
        algorithm=hashes.SHA256(),
        length=32,
        salt=salt,
        iterations=iterations,  # Too low
    )
    return kdf.derive(password.encode())

# VULNERABILITY 6: ECB mode encryption (pattern revealing)
def encrypt_ecb_vulnerable(plaintext):
    # ECB mode reveals patterns in data
    key = HARDCODED_KEY
    cipher = Cipher(algorithms.AES(key), modes.ECB())
    encryptor = cipher.encryptor()
    
    # No padding - will fail on non-16-byte-aligned data
    padded_data = plaintext.ljust((len(plaintext) + 15) // 16 * 16, '\0')
    ciphertext = encryptor.update(padded_data.encode()) + encryptor.finalize()
    return base64.b64encode(ciphertext).decode()

# VULNERABILITY 7: Reused IV/Nonce
FIXED_IV = b"1234567890123456"  # Fixed IV - major vulnerability

def encrypt_with_fixed_iv(plaintext):
    # Reusing IV breaks semantic security
    key = HARDCODED_KEY
    cipher = Cipher(algorithms.AES(key), modes.CBC(FIXED_IV))
    encryptor = cipher.encryptor()
    
    padded_data = plaintext.ljust((len(plaintext) + 15) // 16 * 16, '\0')
    ciphertext = encryptor.update(padded_data.encode()) + encryptor.finalize()
    return base64.b64encode(ciphertext).decode()

# VULNERABILITY 8: Weak RSA key size
def generate_weak_rsa_key():
    # 1024-bit RSA is considered weak
    private_key = rsa.generate_private_key(
        public_exponent=65537,
        key_size=1024,  # Too small
    )
    return private_key

# VULNERABILITY 9: Insecure RSA padding
def encrypt_rsa_no_padding(plaintext, public_key):
    # No padding is extremely insecure
    ciphertext = public_key.encrypt(
        plaintext.encode(),
        padding.PKCS1v15()  # Vulnerable to padding oracle attacks
    )
    return base64.b64encode(ciphertext).decode()

# VULNERABILITY 10: Custom broken encryption
def custom_broken_cipher(plaintext, key):
    # Homebrew encryption - always insecure
    result = ""
    for i, char in enumerate(plaintext):
        # Simple XOR with predictable pattern
        key_char = key[i % len(key)]
        encrypted_char = chr(ord(char) ^ ord(key_char))
        result += encrypted_char
    return base64.b64encode(result.encode()).decode()

# VULNERABILITY 11: Insecure random for crypto
def generate_crypto_key_insecure():
    # Using non-cryptographic random for key generation
    return ''.join(random.choices(string.ascii_letters + string.digits, k=32))

# VULNERABILITY 12: Timing attack vulnerable comparison
def insecure_compare(a, b):
    # Vulnerable to timing attacks
    if len(a) != len(b):
        return False
    
    for i in range(len(a)):
        if a[i] != b[i]:
            return False  # Early return reveals timing information
    return True

# VULNERABILITY 13: Weak JWT implementation
import jwt
import datetime

def create_insecure_jwt(payload):
    # Weak JWT with predictable secret
    secret = "weak_secret_123"
    payload['exp'] = datetime.datetime.utcnow() + datetime.timedelta(years=10)  # Too long expiry
    
    # Using none algorithm (no signature verification)
    token_none = jwt.encode(payload, None, algorithm='none')
    
    # Using weak secret
    token_weak = jwt.encode(payload, secret, algorithm='HS256')
    
    return {
        'none_algorithm': token_none,
        'weak_secret': token_weak
    }

# VULNERABILITY 14: Insecure session token generation
def generate_session_token(username):
    # Predictable session token
    timestamp = str(int(datetime.datetime.now().timestamp()))
    return hashlib.md5((username + timestamp).encode()).hexdigest()

# VULNERABILITY 15: Hardcoded certificates and keys
PRIVATE_KEY_PEM = """-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQC7VJTUt9Us8cKB
wBUSDyFRzgLDDXotwWe0QBkWLn3VXpAUBKCDzL+/gXYT7fMgRfCbNDVGRz6VZLM5
WeRzLQ7VgLwgJxU1QGvC1Pz5gBQa2zVc9WkZJwQdBAcEUqC7dGhpjJUqghUvSkj1
YEqKDLIWJsU+L6EJeZ2L9BaR4l1O2cMXaEqCgXYPBzV8LaFuRr3/E6A9PqR6L7X2
EXAMPLEKEYprivPp0Cg9WfFeRjEnUc2hG9DmyJvVcdEJxUfBdKoZH3KBcC6oBaOt
NDfRcgWl4b6CdBMOILXcJJdM1tWnQ4PzGCzKvNlLsxArTN9OfkgZHm7RbqI45ROk
AgMBAAECggEAS6Qjp0NjvQoaq30c...
-----END PRIVATE KEY-----"""

CERTIFICATE_PEM = """-----BEGIN CERTIFICATE-----
MIIDQTCCAimgAwIBAgITBmyfz5m/jAo54vB4ikPmljZbyjANBgkqhkiG9w0BAQsF
ADA5MQswCQYDVQQGEwJVUzEPMA0GA1UEChMGQW1hem9uMRkwFwYDVQQDExBBbWF6
b24gUm9vdCBDQSAxMB4XDTE1MDUyNjAwMDAwMFoXDTM4MDExNzAwMDAwMFowOTEL
MAkGA1UEBhMCVVMxDzANBgNVBAoTBkFtYXpvbjEZMBcGA1UEAxMQQW1hem9uIFJv
b3QgQ0EgMTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBALhJHn5v6+QR
wBUSDyFRzgLDEXotwWe0QBkWLn3VXpAUBKCDzL...
-----END CERTIFICATE-----"""

# VULNERABILITY 16: Insecure password validation
def validate_password_weak(password):
    # Extremely weak password requirements
    return len(password) >= 3

def check_password_strength(password):
    # Flawed strength checking
    score = 0
    if len(password) > 6:
        score += 1
    if any(c.isdigit() for c in password):
        score += 1
    # Missing checks for uppercase, special chars, etc.
    return score >= 1  # Very low bar

# VULNERABILITY 17: Cryptocurrency-related vulnerabilities
def generate_bitcoin_private_key():
    # Insecure private key generation
    return random.randint(1, 2**256)  # Not cryptographically secure

def create_wallet_seed():
    # Weak seed phrase generation
    words = ['apple', 'banana', 'cat', 'dog', 'elephant', 'fish']
    return ' '.join(random.choices(words, k=12))

# VULNERABILITY 18: API key exposure in logs
import logging

logging.basicConfig(level=logging.DEBUG)
logger = logging.getLogger(__name__)

def process_api_request(api_key, data):
    # Logging sensitive information
    logger.debug(f"Processing request with API key: {api_key}")
    logger.info(f"Request data: {data}")
    
    # Processing logic here
    return {"status": "processed", "api_key_used": api_key}

# VULNERABILITY 19: Insecure encryption of stored data
def store_user_data(username, password, credit_card):
    # Weak encryption for storage
    key = "storage_key_123"
    encrypted_password = custom_broken_cipher(password, key)
    encrypted_cc = base64.b64encode(credit_card.encode()).decode()  # Just base64, not encryption
    
    return {
        'username': username,
        'password': encrypted_password,
        'credit_card': encrypted_cc
    }

if __name__ == "__main__":
    # Demonstration of vulnerabilities
    print("Weak token:", generate_weak_token())
    print("MD5 hash:", hash_password_md5("admin"))
    print("Encrypted with ECB:", encrypt_ecb_vulnerable("sensitive data pattern"))
    print("Insecure JWT:", create_insecure_jwt({"user": "admin"}))
    
    # These would be exploitable in real scenarios