#!/usr/bin/env python3
"""
Flask web application with multiple security vulnerabilities
WARNING: This code contains intentional security flaws for testing purposes
"""

from flask import Flask, request, render_template_string, redirect, session, jsonify
import sqlite3
import os
import subprocess
import pickle
import hashlib
import random
import requests
from werkzeug.utils import secure_filename

app = Flask(__name__)

# VULNERABILITY 1: Hardcoded secret key
app.secret_key = "super_secret_hardcoded_key_123!"

# VULNERABILITY 2: Hardcoded database credentials
DB_USER = "admin"
DB_PASSWORD = "password123"
DB_HOST = "localhost"
DATABASE_URL = f"postgresql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}/webapp"

# VULNERABILITY 3: Hardcoded API keys
AWS_ACCESS_KEY = "AKIAIOSFODNN7EXAMPLE"
AWS_SECRET_KEY = "wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY"
STRIPE_SECRET_KEY = "sk_test_51HvjC2SIvqyuQm6g2Q3JvGKx8r9YfZmCqB1hHhR"

# VULNERABILITY 4: Debug mode enabled
app.debug = True

@app.route('/')
def index():
    return """
    <h1>Vulnerable Web App</h1>
    <a href="/search">Search Users</a><br>
    <a href="/upload">File Upload</a><br>
    <a href="/admin">Admin Panel</a>
    """

# VULNERABILITY 5: SQL Injection
@app.route('/search')
def search_users():
    query = request.args.get('q', '')
    if query:
        # Direct string interpolation - SQL injection vulnerability
        sql = f"SELECT * FROM users WHERE username = '{query}'"
        conn = sqlite3.connect('users.db')
        cursor = conn.cursor()
        cursor.execute(sql)  # Vulnerable to SQL injection
        results = cursor.fetchall()
        conn.close()
        return f"Results: {results}"
    return '<form><input name="q" placeholder="Search users"><button>Search</button></form>'

# VULNERABILITY 6: Command Injection
@app.route('/ping')
def ping_server():
    host = request.args.get('host', 'localhost')
    # Direct command execution without validation
    try:
        result = subprocess.check_output(f"ping -c 1 {host}", shell=True, text=True)
        return f"<pre>{result}</pre>"
    except Exception as e:
        return f"Error: {str(e)}"

# VULNERABILITY 7: Path Traversal
@app.route('/read_file')
def read_file():
    filename = request.args.get('file', 'default.txt')
    try:
        # No path validation - directory traversal vulnerability
        with open(filename, 'r') as f:
            content = f.read()
        return f"<pre>{content}</pre>"
    except Exception as e:
        return f"Error reading file: {str(e)}"

# VULNERABILITY 8: Template Injection (SSTI)
@app.route('/hello')
def hello():
    name = request.args.get('name', 'World')
    # Server-Side Template Injection vulnerability
    template = f"<h1>Hello {name}!</h1>"
    return render_template_string(template)

# VULNERABILITY 9: Insecure Deserialization
@app.route('/deserialize', methods=['POST'])
def deserialize_data():
    data = request.form.get('data')
    if data:
        try:
            # Unsafe deserialization of user input
            obj = pickle.loads(data.encode('latin1'))
            return f"Deserialized: {obj}"
        except Exception as e:
            return f"Error: {str(e)}"
    return '<form method="post"><input name="data"><button>Deserialize</button></form>'

# VULNERABILITY 10: SSRF (Server-Side Request Forgery)
@app.route('/fetch_url')
def fetch_url():
    url = request.args.get('url')
    if url:
        try:
            # No URL validation - SSRF vulnerability
            response = requests.get(url, timeout=5)
            return f"Status: {response.status_code}<br>Content: {response.text[:500]}"
        except Exception as e:
            return f"Error: {str(e)}"
    return '<form><input name="url" placeholder="Enter URL"><button>Fetch</button></form>'

# VULNERABILITY 11: Information Disclosure
@app.route('/debug')
def debug_info():
    # Exposing sensitive system information
    env_vars = dict(os.environ)
    return jsonify({
        'environment': env_vars,
        'secret_key': app.secret_key,
        'database_url': DATABASE_URL,
        'aws_keys': {'access': AWS_ACCESS_KEY, 'secret': AWS_SECRET_KEY}
    })

# VULNERABILITY 12: Weak Session Management
@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        username = request.form['username']
        password = request.form['password']
        
        # Weak authentication logic
        if username and password:
            # Predictable session token
            session['user'] = username
            session['token'] = hashlib.md5(username.encode()).hexdigest()
            session['role'] = 'user'
            return redirect('/profile')
    
    return '''
    <form method="post">
        Username: <input name="username"><br>
        Password: <input type="password" name="password"><br>
        <button>Login</button>
    </form>
    '''

# VULNERABILITY 13: Privilege Escalation
@app.route('/admin')
def admin_panel():
    if 'user' in session:
        # No proper authorization check
        return f"""
        <h1>Admin Panel</h1>
        <p>Welcome {session['user']}</p>
        <p>You have admin access!</p>
        <a href="/delete_user">Delete User</a>
        """
    return "Not logged in"

# VULNERABILITY 14: Mass Assignment
@app.route('/update_profile', methods=['POST'])
def update_profile():
    if 'user' not in session:
        return "Not logged in"
    
    # Mass assignment vulnerability - allows updating any field
    user_data = request.form.to_dict()
    
    # Dangerous: allows updating role, permissions, etc.
    for key, value in user_data.items():
        session[key] = value
    
    return f"Profile updated: {session}"

# VULNERABILITY 15: Insecure File Upload
UPLOAD_FOLDER = 'uploads'
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER

@app.route('/upload', methods=['GET', 'POST'])
def upload_file():
    if request.method == 'POST':
        file = request.files['file']
        if file:
            # No file type validation or size limits
            filename = file.filename  # No secure filename handling
            filepath = os.path.join(app.config['UPLOAD_FOLDER'], filename)
            file.save(filepath)
            
            # Executing uploaded files (extremely dangerous)
            if filename.endswith('.py'):
                try:
                    exec(open(filepath).read())  # Code execution vulnerability
                except:
                    pass
            
            return f"File uploaded: {filename}"
    
    return '''
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file">
        <button>Upload</button>
    </form>
    '''

# VULNERABILITY 16: XML External Entity (XXE)
import xml.etree.ElementTree as ET

@app.route('/parse_xml', methods=['POST'])
def parse_xml():
    xml_data = request.form.get('xml')
    if xml_data:
        try:
            # Vulnerable XML parser - allows XXE attacks
            root = ET.fromstring(xml_data)
            return f"Parsed XML: {ET.tostring(root, encoding='unicode')}"
        except Exception as e:
            return f"XML Error: {str(e)}"
    
    return '''
    <form method="post">
        <textarea name="xml" placeholder="Enter XML"></textarea>
        <button>Parse XML</button>
    </form>
    '''

# VULNERABILITY 17: Race Condition
user_balances = {'user1': 1000, 'user2': 500}

@app.route('/transfer')
def transfer_money():
    from_user = request.args.get('from')
    to_user = request.args.get('to')
    amount = int(request.args.get('amount', 0))
    
    # Race condition - no proper locking
    if from_user in user_balances and to_user in user_balances:
        if user_balances[from_user] >= amount:
            # Vulnerable: delay allows concurrent requests
            import time
            time.sleep(0.1)  # Simulating processing delay
            
            user_balances[from_user] -= amount
            user_balances[to_user] += amount
            
            return f"Transfer completed. Balances: {user_balances}"
    
    return "Transfer failed"

if __name__ == '__main__':
    # VULNERABILITY 18: Running on all interfaces with debug mode
    app.run(host='0.0.0.0', port=5000, debug=True)