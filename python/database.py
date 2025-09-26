d#!/usr/bin/env python3
"""
Database interaction module with various SQL injection vulnerabilities
WARNING: Contains intentional security flaws for testing purposes
"""

import sqlite3
import mysql.connector
import psycopg2
import pymongo
from sqlalchemy import create_engine, text
import logging

# VULNERABILITY 1: Hardcoded database credentials
MYSQL_CONFIG = {
    'user': 'root',
    'password': 'admin123',
    'host': 'localhost',
    'database': 'testdb'
}

POSTGRES_URL = "postgresql://admin:secretpassword@localhost:5432/webapp"
MONGO_URI = "mongodb://admin:password123@localhost:27017/testdb"

# VULNERABILITY 2: Database credentials in logs
logging.basicConfig(level=logging.DEBUG)
logger = logging.getLogger(__name__)
logger.info(f"Connecting to database with credentials: {MYSQL_CONFIG}")

class VulnerableDatabase:
    def __init__(self):
        self.sqlite_conn = sqlite3.connect(':memory:')
        self.setup_test_data()
    
    def setup_test_data(self):
        cursor = self.sqlite_conn.cursor()
        cursor.execute('''
            CREATE TABLE users (
                id INTEGER PRIMARY KEY,
                username TEXT,
                password TEXT,
                email TEXT,
                role TEXT,
                credit_card TEXT
            )
        ''')
        
        # VULNERABILITY 3: Storing sensitive data in plain text
        test_users = [
            (1, 'admin', 'admin123', 'admin@test.com', 'admin', '4111-1111-1111-1111'),
            (2, 'user1', 'password', 'user1@test.com', 'user', '4222-2222-2222-2222'),
            (3, 'test', 'test123', 'test@test.com', 'user', '4333-3333-3333-3333')
        ]
        
        cursor.executemany(
            'INSERT INTO users VALUES (?, ?, ?, ?, ?, ?)',
            test_users
        )
        self.sqlite_conn.commit()

    # VULNERABILITY 4: Classic SQL Injection
    def get_user_by_username(self, username):
        cursor = self.sqlite_conn.cursor()
        # Direct string interpolation - SQL injection
        query = f"SELECT * FROM users WHERE username = '{username}'"
        logger.debug(f"Executing query: {query}")
        cursor.execute(query)
        return cursor.fetchall()

    # VULNERABILITY 5: Blind SQL Injection
    def check_username_exists(self, username):
        cursor = self.sqlite_conn.cursor()
        # Boolean-based blind SQL injection
        query = f"SELECT COUNT(*) FROM users WHERE username = '{username}'"
        cursor.execute(query)
        result = cursor.fetchone()
        return result[0] > 0

    # VULNERABILITY 6: Time-based SQL Injection
    def authenticate_user(self, username, password):
        cursor = self.sqlite_conn.cursor()
        # Time-based SQL injection vulnerability
        query = f"SELECT * FROM users WHERE username = '{username}' AND password = '{password}'"
        cursor.execute(query)
        return cursor.fetchall()

    # VULNERABILITY 7: Union-based SQL Injection
    def search_users(self, search_term):
        cursor = self.sqlite_conn.cursor()
        # Union-based SQL injection
        query = f"SELECT username, email FROM users WHERE username LIKE '%{search_term}%'"
        cursor.execute(query)
        return cursor.fetchall()

    # VULNERABILITY 8: ORDER BY SQL Injection
    def get_users_sorted(self, sort_column):
        cursor = self.sqlite_conn.cursor()
        # ORDER BY injection
        query = f"SELECT * FROM users ORDER BY {sort_column}"
        cursor.execute(query)
        return cursor.fetchall()

    # VULNERABILITY 9: INSERT SQL Injection
    def create_user(self, username, password, email):
        cursor = self.sqlite_conn.cursor()
        # INSERT injection
        query = f"INSERT INTO users (username, password, email, role) VALUES ('{username}', '{password}', '{email}', 'user')"
        cursor.execute(query)
        self.sqlite_conn.commit()
        return cursor.lastrowid

    # VULNERABILITY 10: UPDATE SQL Injection
    def update_user_email(self, user_id, new_email):
        cursor = self.sqlite_conn.cursor()
        # UPDATE injection
        query = f"UPDATE users SET email = '{new_email}' WHERE id = {user_id}"
        cursor.execute(query)
        self.sqlite_conn.commit()

    # VULNERABILITY 11: DELETE SQL Injection
    def delete_user(self, username):
        cursor = self.sqlite_conn.cursor()
        # DELETE injection
        query = f"DELETE FROM users WHERE username = '{username}'"
        cursor.execute(query)
        self.sqlite_conn.commit()

# VULNERABILITY 12: MySQL-specific vulnerabilities
class MySQLVulnerable:
    def __init__(self):
        try:
            self.connection = mysql.connector.connect(**MYSQL_CONFIG)
        except Exception as e:
            logger.error(f"MySQL connection failed: {e}")
            self.connection = None

    def get_user_info(self, user_id):
        if not self.connection:
            return None
        
        cursor = self.connection.cursor()
        # MySQL-specific injection with INFORMATION_SCHEMA
        query = f"SELECT * FROM users WHERE id = {user_id} UNION SELECT NULL,table_name,NULL,NULL,NULL,NULL FROM INFORMATION_SCHEMA.TABLES"
        cursor.execute(query)
        return cursor.fetchall()

    def file_read_vulnerability(self, filename):
        if not self.connection:
            return None
        
        cursor = self.connection.cursor()
        # MySQL LOAD_FILE function abuse
        query = f"SELECT LOAD_FILE('{filename}')"
        cursor.execute(query)
        return cursor.fetchone()

# VULNERABILITY 13: PostgreSQL-specific vulnerabilities
class PostgreSQLVulnerable:
    def __init__(self):
        try:
            self.connection = psycopg2.connect(POSTGRES_URL)
        except Exception as e:
            logger.error(f"PostgreSQL connection failed: {e}")
            self.connection = None

    def get_system_info(self, table_name):
        if not self.connection:
            return None
        
        cursor = self.connection.cursor()
        # PostgreSQL system function abuse
        query = f"SELECT * FROM {table_name} UNION SELECT version(), current_user, current_database()"
        cursor.execute(query)
        return cursor.fetchall()

    def command_execution(self, command):
        if not self.connection:
            return None
        
        cursor = self.connection.cursor()
        # PostgreSQL command execution via COPY
        try:
            cursor.execute(f"COPY (SELECT '') TO PROGRAM '{command}'")
        except Exception as e:
            logger.error(f"Command execution failed: {e}")

# VULNERABILITY 14: SQLAlchemy vulnerabilities
class SQLAlchemyVulnerable:
    def __init__(self):
        # Insecure connection string
        self.engine = create_engine('sqlite:///vulnerable.db', echo=True)

    def raw_sql_execution(self, user_input):
        # Using text() with user input - SQL injection
        with self.engine.connect() as conn:
            result = conn.execute(text(f"SELECT * FROM users WHERE name = '{user_input}'"))
            return result.fetchall()

    def dynamic_table_name(self, table_name, column):
        # Dynamic table/column names - SQL injection
        with self.engine.connect() as conn:
            query = f"SELECT {column} FROM {table_name}"
            result = conn.execute(text(query))
            return result.fetchall()

# VULNERABILITY 15: NoSQL Injection (MongoDB)
class MongoDBVulnerable:
    def __init__(self):
        try:
            self.client = pymongo.MongoClient(MONGO_URI)
            self.db = self.client.testdb
        except Exception as e:
            logger.error(f"MongoDB connection failed: {e}")
            self.client = None

    def find_user(self, query_dict):
        if not self.client:
            return None
        
        # NoSQL injection through unsanitized dictionary
        # Example: {"username": {"$ne": null}} bypasses authentication
        return list(self.db.users.find(query_dict))

    def javascript_injection(self, js_code):
        if not self.client:
            return None
        
        # JavaScript injection in MongoDB
        return list(self.db.users.find({"$where": js_code}))

# VULNERABILITY 16: Connection string exposure
def get_database_url():
    # Exposing database credentials in return values
    return {
        'mysql': f"mysql://{MYSQL_CONFIG['user']}:{MYSQL_CONFIG['password']}@{MYSQL_CONFIG['host']}/{MYSQL_CONFIG['database']}",
        'postgres': POSTGRES_URL,
        'mongodb': MONGO_URI
    }

# VULNERABILITY 17: Weak database configuration
def setup_insecure_database():
    # Creating database with weak settings
    conn = sqlite3.connect('insecure.db', check_same_thread=False)
    cursor = conn.cursor()
    
    # No input validation on table creation
    def create_table(table_name, columns):
        query = f"CREATE TABLE {table_name} ({columns})"
        cursor.execute(query)
    
    return create_table

if __name__ == "__main__":
    # Demo of vulnerabilities
    db = VulnerableDatabase()
    
    # These would be exploitable:
    print("Testing SQL injections...")
    print(db.get_user_by_username("admin' OR '1'='1"))
    print(db.search_users("test' UNION SELECT password,credit_card FROM users--"))
    print(db.get_users_sorted("1; DROP TABLE users; --"))