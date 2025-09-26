#!/usr/bin/env python3
"""
File operation vulnerabilities and insecure file handling
WARNING: Contains intentional security flaws for testing purposes
"""

import os
import pickle
import yaml
import json
import csv
import zipfile
import tarfile
import tempfile
import shutil
import subprocess
from pathlib import Path
import xml.etree.ElementTree as ET

# VULNERABILITY 1: Path Traversal (Directory Traversal)
def read_file_vulnerable(filename):
    # No path validation - allows ../../../etc/passwd
    try:
        with open(filename, 'r') as f:
            return f.read()
    except Exception as e:
        return f"Error: {str(e)}"

def write_file_vulnerable(filename, content):
    # Path traversal in write operations
    with open(filename, 'w') as f:
        f.write(content)
    return f"Written to {filename}"

# VULNERABILITY 2: Insecure temporary file creation
def create_temp_file_insecure(content):
    # Predictable temp file names
    temp_name = f"/tmp/myapp_{os.getpid()}.tmp"
    with open(temp_name, 'w') as f:
        f.write(content)
    return temp_name

def create_temp_file_weak_permissions(content):
    # Temp file with weak permissions
    temp_name = tempfile.mktemp()  # Deprecated and insecure
    with open(temp_name, 'w') as f:
        f.write(content)
    os.chmod(temp_name, 0o777)  # World readable/writable
    return temp_name

# VULNERABILITY 3: Insecure file uploads
UPLOAD_DIR = "uploads/"

def handle_file_upload(filename, content):
    # No file type validation
    # No file size limits
    # No filename sanitization
    
    filepath = os.path.join(UPLOAD_DIR, filename)
    
    # Creates directory structure if doesn't exist
    os.makedirs(os.path.dirname(filepath), exist_ok=True)
    
    with open(filepath, 'wb') as f:
        f.write(content)
    
    # Execute uploaded files (extremely dangerous)
    if filename.endswith('.py'):
        exec(compile(content, filename, 'exec'))
    elif filename.endswith('.sh'):
        subprocess.run(['bash', filepath])
    
    return filepath

# VULNERABILITY 4: Insecure deserialization
def load_pickle_data(pickle_data):
    # Unsafe deserialization - allows code execution
    return pickle.loads(pickle_data)

def save_pickle_data(obj, filename):
    # Saving to predictable location
    with open(filename, 'wb') as f:
        pickle.dump(obj, f)

# VULNERABILITY 5: YAML deserialization vulnerabilities
def load_yaml_unsafe(yaml_content):
    # Unsafe YAML loading allows code execution
    return yaml.load(yaml_content, Loader=yaml.Loader)

def process_config_file(config_path):
    # Loading YAML config without validation
    with open(config_path, 'r') as f:
        config = yaml.load(f, Loader=yaml.Loader)  # Dangerous
    return config

# VULNERABILITY 6: XML External Entity (XXE) attacks
def parse_xml_vulnerable(xml_content):
    # Vulnerable XML parser
    parser = ET.XMLParser()
    root = ET.fromstring(xml_content, parser)
    return ET.tostring(root, encoding='unicode')

def process_xml_file(xml_file_path):
    # Processing XML without disabling external entities
    tree = ET.parse(xml_file_path)
    return tree.getroot()

# VULNERABILITY 7: Archive extraction vulnerabilities (Zip Slip)
def extract_zip_vulnerable(zip_path, extract_to):
    # No path validation during extraction
    with zipfile.ZipFile(zip_path, 'r') as zip_ref:
        for member in zip_ref.namelist():
            # Vulnerable: doesn't check for path traversal
            zip_ref.extract(member, extract_to)

def extract_tar_vulnerable(tar_path, extract_to):
    # Tar slip vulnerability
    with tarfile.open(tar_path, 'r') as tar_ref:
        for member in tar_ref.getmembers():
            # No path validation
            tar_ref.extract(member, extract_to)

# VULNERABILITY 8: Symlink attacks
def copy_file_vulnerable(src, dst):
    # Vulnerable to symlink attacks
    shutil.copy2(src, dst)

def create_symlink_vulnerable(target, link_name):
    # Creating symlinks without validation
    os.symlink(target, link_name)

# VULNERABILITY 9: Race conditions in file operations
import time

def secure_file_operation_vulnerable(filename):
    # TOCTOU (Time-of-check-time-of-use) vulnerability
    
    # Check
    if os.path.exists(filename):
        print(f"File {filename} exists")
        
        # Time gap allows for race condition
        time.sleep(0.1)
        
        # Use - file might have been modified/replaced
        with open(filename, 'r') as f:
            return f.read()
    
    return None

# VULNERABILITY 10: File permission vulnerabilities
def create_file_weak_permissions(filename, content):
    # Creating file with overly permissive permissions
    with open(filename, 'w') as f:
        f.write(content)
    os.chmod(filename, 0o666)  # World readable/writable

def create_directory_insecure(dirname):
    # Directory with weak permissions
    os.makedirs(dirname, mode=0o777, exist_ok=True)

# VULNERABILITY 11: CSV injection
def process_csv_data(csv_data):
    # CSV injection vulnerability
    output = []
    reader = csv.reader(csv_data.splitlines())
    for row in reader:
        # No validation of cell content
        # Formulas like =cmd|'/C calc'!A0 can execute code
        output.append(row)
    return output

def create_csv_file(data, filename):
    # Creating CSV without sanitizing content
    with open(filename, 'w', newline='') as csvfile:
        writer = csv.writer(csvfile)
        for row in data:
            writer.writerow(row)  # No formula validation

# VULNERABILITY 12: Log injection
import logging

logging.basicConfig(
    filename='app.log',
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s'
)

def log_user_input(user_input):
    # Log injection - user can inject false log entries
    logging.info(f"User input received: {user_input}")

def log_user_action(username, action):
    # User-controlled data in logs
    logging.info(f"User {username} performed action: {action}")

# VULNERABILITY 13: File inclusion vulnerabilities
def include_template(template_name, user_data):
    # Local file inclusion vulnerability
    template_path = f"templates/{template_name}"
    
    try:
        with open(template_path, 'r') as f:
            template = f.read()
        
        # Simple template processing (vulnerable to injection)
        for key, value in user_data.items():
            template = template.replace(f"{{{key}}}", str(value))
        
        return template
    except Exception as e:
        return f"Error loading template: {e}"

def process_include_directive(include_path):
    # Remote file inclusion if URL is passed
    if include_path.startswith('http'):
        import urllib.request
        with urllib.request.urlopen(include_path) as response:
            return response.read().decode('utf-8')
    else:
        # Local file inclusion
        with open(include_path, 'r') as f:
            return f.read()

# VULNERABILITY 14: Configuration file vulnerabilities
def load_config_insecure(config_file):
    # Loading config files without validation
    config = {}
    
    if config_file.endswith('.json'):
        with open(config_file, 'r') as f:
            config = json.load(f)  # Can contain malicious data
    elif config_file.endswith('.yaml') or config_file.endswith('.yml'):
        with open(config_file, 'r') as f:
            config = yaml.load(f, Loader=yaml.Loader)  # Dangerous
    elif config_file.endswith('.py'):
        # Executing Python config files
        exec(open(config_file).read(), config)
    
    return config

# VULNERABILITY 15: File metadata exposure
def get_file_info(filepath):
    # Exposing sensitive file metadata
    stat = os.stat(filepath)
    return {
        'size': stat.st_size,
        'created': stat.st_ctime,
        'modified': stat.st_mtime,
        'owner': stat.st_uid,
        'permissions': oct(stat.st_mode),
        'full_path': os.path.abspath(filepath),
        'real_path': os.path.realpath(filepath)
    }

def list_directory_contents(directory):
    # Exposing directory contents without authorization
    contents = []
    for root, dirs, files in os.walk(directory):
        for file in files:
            full_path = os.path.join(root, file)
            contents.append({
                'path': full_path,
                'size': os.path.getsize(full_path),
                'is_readable': os.access(full_path, os.R_OK)
            })
    return contents

# VULNERABILITY 16: Backup file exposure
def create_backup_insecure(original_file):
    # Creating backup files in predictable locations
    backup_name = f"{original_file}.bak"
    shutil.copy2(original_file, backup_name)
    
    # Also creating common backup patterns
    backup_patterns = [
        f"{original_file}~",
        f"{original_file}.old",
        f"{original_file}.backup",
        f"#{original_file}#"
    ]
    
    for pattern in backup_patterns:
        shutil.copy2(original_file, pattern)

# VULNERABILITY 17: File locking issues
import fcntl

def write_file_no_lock(filename, content):
    # No file locking - race condition possible
    with open(filename, 'w') as f:
        # Simulating processing time
        time.sleep(0.1)
        f.write(content)

def append_to_shared_file(filename, data):
    # Shared file access without proper locking
    with open(filename, 'a') as f:
        f.write(f"{data}\n")

# VULNERABILITY 18: Executable file creation
def create_executable_script(script_content, filename):
    # Creating executable files without validation
    with open(filename, 'w') as f:
        f.write(script_content)
    
    # Making it executable
    os.chmod(filename, 0o755)
    
    # Potentially executing it immediately
    if filename.endswith('.sh'):
        subprocess.run(['bash', filename])
    elif filename.endswith('.py'):
        subprocess.run(['python', filename])

if __name__ == "__main__":
    # Demonstration of vulnerabilities
    print("Testing file vulnerabilities...")
    
    # Path traversal
    print(read_file_vulnerable("../../../etc/passwd"))
    
    # Insecure temp file
    temp_file = create_temp_file_insecure("sensitive data")
    print(f"Temp file created: {temp_file}")
    
    # YAML deserialization
    malicious_yaml = """
    !!python/object/apply:os.system
    args: ['echo "YAML exploit executed"']
    """
    try:
        result = load_yaml_unsafe(malicious_yaml)
        print(f"YAML result: {result}")
    except Exception as e:
        print(f"YAML error: {e}")