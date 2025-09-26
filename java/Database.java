/**
 * Java database operations with SQL injection vulnerabilities
 * WARNING: Contains intentional security flaws for testing purposes
 */

package com.vulnerable.app;

import java.sql.*;
import java.util.*;
import java.io.*;

public class DatabaseManager {
    
    // VULNERABILITY 1: Hardcoded database credentials
    private static final String DB_URL = "jdbc:mysql://localhost:3306/vulnerable_app";
    private static final String DB_USER = "admin";
    private static final String DB_PASSWORD = "SuperSecretPassword123!";
    private static final String DB_DRIVER = "com.mysql.cj.jdbc.Driver";
    
    // VULNERABILITY 2: Logging sensitive information
    static {
        System.out.println("Database URL: " + DB_URL);
        System.out.println("Database User: " + DB_USER);
        System.out.println("Database Password: " + DB_PASSWORD);
    }
    
    private Connection connection;
    
    public DatabaseManager() {
        try {
            Class.forName(DB_DRIVER);
            // VULNERABILITY 3: Connection without SSL
            connection = DriverManager.getConnection(DB_URL, DB_USER, DB_PASSWORD);
            
            // VULNERABILITY 4: Weak SQL mode
            Statement stmt = connection.createStatement();
            stmt.execute("SET sql_mode = 'NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'");
            stmt.close();
            
        } catch (Exception e) {
            // VULNERABILITY 5: Exposing connection details in exception
            throw new RuntimeException("Database connection failed with credentials: " 
                + DB_USER + ":" + DB_PASSWORD + " at " + DB_URL, e);
        }
    }
    
    // VULNERABILITY 6: Classic SQL Injection
    public List<Map<String, Object>> getUserById(String id) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            // Direct string concatenation - SQL injection vulnerability
            String query = "SELECT * FROM users WHERE id = " + id;
            System.out.println("Executing query: " + query);
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 7: String-based SQL Injection
    public List<Map<String, Object>> getUserByUsername(String username) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT * FROM users WHERE username = '" + username + "'";
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 8: UNION-based SQL Injection
    public List<Map<String, Object>> searchUsers(String searchTerm) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT id, username, email FROM users WHERE username LIKE '%" 
                + searchTerm + "%'";
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 9: Boolean-based Blind SQL Injection
    public boolean checkUserExists(String username) {
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT COUNT(*) FROM users WHERE username = '" + username + "'";
            
            ResultSet rs = stmt.executeQuery(query);
            if (rs.next()) {
                return rs.getInt(1) > 0;
            }
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return false;
    }
    
    // VULNERABILITY 10: Time-based Blind SQL Injection
    public boolean authenticateUser(String username, String password) {
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT * FROM users WHERE username = '" + username 
                + "' AND password = '" + password + "'";
            
            ResultSet rs = stmt.executeQuery(query);
            boolean authenticated = rs.next();
            
            rs.close();
            stmt.close();
            
            return authenticated;
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
            return false;
        }
    }
    
    // VULNERABILITY 11: ORDER BY SQL Injection
    public List<Map<String, Object>> getUsersSorted(String sortColumn, String sortOrder) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT * FROM users ORDER BY " + sortColumn + " " + sortOrder;
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 12: INSERT SQL Injection
    public int createUser(String username, String password, String email, String role) {
        try {
            Statement stmt = connection.createStatement();
            String query = "INSERT INTO users (username, password, email, role, created_at) VALUES ('" 
                + username + "', '" + password + "', '" + email + "', '" + role + "', NOW())";
            
            stmt.executeUpdate(query, Statement.RETURN_GENERATED_KEYS);
            
            ResultSet generatedKeys = stmt.getGeneratedKeys();
            if (generatedKeys.next()) {
                int id = generatedKeys.getInt(1);
                generatedKeys.close();
                stmt.close();
                return id;
            }
            
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return -1;
    }
    
    // VULNERABILITY 13: UPDATE SQL Injection
    public boolean updateUser(String userId, String field, String value) {
        try {
            Statement stmt = connection.createStatement();
            String query = "UPDATE users SET " + field + " = '" + value + "' WHERE id = " + userId;
            
            int rowsAffected = stmt.executeUpdate(query);
            stmt.close();
            
            return rowsAffected > 0;
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
            return false;
        }
    }
    
    // VULNERABILITY 14: DELETE SQL Injection
    public boolean deleteUser(String condition) {
        try {
            Statement stmt = connection.createStatement();
            String query = "DELETE FROM users WHERE " + condition;
            
            int rowsAffected = stmt.executeUpdate(query);
            stmt.close();
            
            return rowsAffected > 0;
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
            return false;
        }
    }
    
    // VULNERABILITY 15: Multiple statement execution
    public List<String> executeMultipleQueries(String queries) {
        List<String> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            
            // Split by semicolon and execute multiple statements
            String[] queryArray = queries.split(";");
            
            for (String query : queryArray) {
                query = query.trim();
                if (!query.isEmpty()) {
                    if (query.toUpperCase().startsWith("SELECT")) {
                        ResultSet rs = stmt.executeQuery(query);
                        results.add("Query executed: " + query + " (Results: " + rs.getFetchSize() + ")");
                        rs.close();
                    } else {
                        int rowsAffected = stmt.executeUpdate(query);
                        results.add("Query executed: " + query + " (Rows affected: " + rowsAffected + ")");
                    }
                }
            }
            
            stmt.close();
        } catch (SQLException e) {
            results.add("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 16: Dynamic table/column names
    public List<Map<String, Object>> getDynamicData(String tableName, String columns, String whereClause) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT " + columns + " FROM " + tableName + " WHERE " + whereClause;
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 17: File operations through SQL
    public String readFileViaSQL(String filename) {
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT LOAD_FILE('" + filename + "') as file_content";
            
            ResultSet rs = stmt.executeQuery(query);
            if (rs.next()) {
                String content = rs.getString("file_content");
                rs.close();
                stmt.close();
                return content;
            }
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return null;
    }
    
    public boolean writeFileViaSQL(String filename, String content) {
        try {
            Statement stmt = connection.createStatement();
            String query = "SELECT '" + content + "' INTO OUTFILE '" + filename + "'";
            
            stmt.execute(query);
            stmt.close();
            return true;
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
            return false;
        }
    }
    
    // VULNERABILITY 18: Database information disclosure
    public Map<String, String> getDatabaseInfo() {
        Map<String, String> info = new HashMap<>();
        
        try {
            Statement stmt = connection.createStatement();
            
            String[] queries = {
                "SELECT VERSION() as version",
                "SELECT USER() as user",  
                "SELECT DATABASE() as database",
                "SELECT @@hostname as hostname",
                "SELECT @@datadir as datadir"
            };
            
            for (String query : queries) {
                ResultSet rs = stmt.executeQuery(query);
                if (rs.next()) {
                    String key = query.split(" as ")[1];
                    info.put(key, rs.getString(1));
                }
                rs.close();
            }
            
            stmt.close();
        } catch (SQLException e) {
            info.put("error", e.getMessage());
        }
        
        return info;
    }
    
    // VULNERABILITY 19: Stored procedure call injection  
    public List<Map<String, Object>> callStoredProcedure(String procedureName, String parameters) {
        List<Map<String, Object>> results = new ArrayList<>();
        
        try {
            Statement stmt = connection.createStatement();
            String query = "CALL " + procedureName + "(" + parameters + ")";
            
            ResultSet rs = stmt.executeQuery(query);
            results = resultSetToList(rs);
            
            rs.close();
            stmt.close();
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
        }
        
        return results;
    }
    
    // VULNERABILITY 20: Raw SQL execution
    public Object executeRawSQL(String sql) {
        try {
            Statement stmt = connection.createStatement();
            
            if (sql.trim().toUpperCase().startsWith("SELECT")) {
                ResultSet rs = stmt.executeQuery(sql);
                List<Map<String, Object>> results = resultSetToList(rs);
                rs.close();
                stmt.close();
                return results;
            } else {
                int rowsAffected = stmt.executeUpdate(sql);
                stmt.close();
                return rowsAffected;
            }
        } catch (SQLException e) {
            System.err.println("SQL Error: " + e.getMessage());
            return "Error: " + e.getMessage();
        }
    }
    
    // Helper method to convert ResultSet to List
    private List<Map<String, Object>> resultSetToList(ResultSet rs) throws SQLException {
        List<Map<String, Object>> results = new ArrayList<>();
        ResultSetMetaData metaData = rs.getMetaData();
        int columnCount = metaData.getColumnCount();
        
        while (rs.next()) {
            Map<String, Object> row = new HashMap<>();
            for (int i = 1; i <= columnCount; i++) {
                row.put(metaData.getColumnName(i), rs.getObject(i));
            }
            results.add(row);
        }
        
        return results;
    }
    
    // Cleanup
    public void close() {
        try {
            if (connection != null && !connection.isClosed()) {
                connection.close();
            }
        } catch (SQLException e) {
            System.err.println("Error closing connection: " + e.getMessage());
        }
    }
}