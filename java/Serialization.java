/**
 * Java serialization vulnerabilities and unsafe deserialization
 * WARNING: Contains intentional security flaws for testing purposes
 */

package com.vulnerable.app;

import java.io.*;
import java.util.*;
import java.lang.reflect.*;

public class SerializationVulnerabilities {
    
    // VULNERABILITY 1: Unsafe deserialization with ObjectInputStream
    public static Object deserializeUnsafe(byte[] serializedData) {
        try {
            ByteArrayInputStream bis = new ByteArrayInputStream(serializedData);
            ObjectInputStream ois = new ObjectInputStream(bis);
            
            // Dangerous: deserializing without validation
            Object obj = ois.readObject();
            
            ois.close();
            bis.close();
            
            return obj;
        } catch (Exception e) {
            throw new RuntimeException("Deserialization failed", e);
        }
    }
    
    // VULNERABILITY 2: Deserialization from file without validation
    public static Object loadFromFile(String filename) {
        try {
            FileInputStream fis = new FileInputStream(filename);
            ObjectInputStream ois = new ObjectInputStream(fis);
            
            Object obj = ois.readObject();
            
            ois.close();
            fis.close();
            
            return obj;
        } catch (Exception e) {
            throw new RuntimeException("File deserialization failed", e);
        }
    }
    
    // VULNERABILITY 3: Custom deserialization without security checks
    public static class VulnerableUser implements Serializable {
        private static final long serialVersionUID = 1L;
        
        private String username;
        private String password;
        private String role;
        private String command; // Dangerous field
        
        public VulnerableUser(String username, String password, String role) {
            this.username = username;
            this.password = password;
            this.role = role;
        }
        
        // VULNERABILITY: readObject method with code execution
        private void readObject(ObjectInputStream ois) throws IOException, ClassNotFoundException {
            ois.defaultReadObject();
            
            // Dangerous: executing commands during deserialization
            if (command != null) {
                try {
                    Runtime.getRuntime().exec(command);
                } catch (Exception e) {
                    // Ignore errors
                }
            }
            
            // Dangerous: file operations during deserialization
            if (username != null && username.startsWith("file:")) {
                String filename = username.substring(5);
                try {
                    new FileInputStream(filename).close();
                } catch (Exception e) {
                    // Ignore errors
                }
            }
        }
        
        // Setters that can be exploited
        public void setCommand(String command) {
            this.command = command;
        }
        
        public void setUsername(String username) {
            this.username = username;
        }
    }
    
    // VULNERABILITY 4: Gadget chain class
    public static class EvilGadget implements Serializable {
        private static final long serialVersionUID = 1L;
        
        private Object target;
        private String methodName;
        private Object[] args;
        
        public EvilGadget(Object target, String methodName, Object[] args) {
            this.target = target;
            this.methodName = methodName;
            this.args = args;
        }
        
        // Dangerous: reflective method invocation during deserialization
        private void readObject(ObjectInputStream ois) throws IOException, ClassNotFoundException {
            ois.defaultReadObject();
            
            try {
                Class<?> clazz = target.getClass();
                Method method = clazz.getMethod(methodName, getParameterTypes(args));
                method.invoke(target, args);
            } catch (Exception e) {
                // Ignore errors
            }
        }
        
        private Class<?>[] getParameterTypes(Object[] args) {
            Class<?>[] types = new Class<?>[args.length];
            for (int i = 0; i < args.length; i++) {
                types[i] = args[i].getClass();
            }
            return types;
        }
    }
    
    // VULNERABILITY 5: HashMap with malicious key
    public static class MaliciousKey implements Serializable {
        private static final long serialVersionUID = 1L;
        private String payload;
        
        public MaliciousKey(String payload) {
            this.payload = payload;
        }
        
        @Override
        public int hashCode() {
            // Code execution during hash computation
            try {
                if (payload != null && payload.startsWith("exec:")) {
                    Runtime.getRuntime().exec(payload.substring(5));
                }
            } catch (Exception e) {
                // Ignore errors
            }
            return payload != null ? payload.hashCode() : 0;
        }
        
        @Override
        public boolean equals(Object obj) {
            if (this == obj) return true;
            if (obj == null || getClass() != obj.getClass()) return false;
            
            MaliciousKey that = (MaliciousKey) obj;
            return Objects.equals(payload, that.payload);
        }
    }
    
    // VULNERABILITY 6: ArrayList with malicious comparator
    public static class MaliciousComparator implements Comparator<String>, Serializable {
        private static final long serialVersionUID = 1L;
        private String command;
        
        public MaliciousComparator(String command) {
            this.command = command;
        }
        
        @Override
        public int compare(String o1, String o2) {
            // Code execution during comparison
            try {
                if (command != null) {
                    Runtime.getRuntime().exec(command);
                }
            } catch (Exception e) {
                // Ignore errors
            }
            return o1.compareTo(o2);
        }
    }
    
    // VULNERABILITY 7: Deserialization with class loading
    public static Object deserializeWithClassLoading(byte[] data, String className) {
        try {
            // Load arbitrary classes during deserialization
            Class<?> clazz = Class.forName(className);
            
            ByteArrayInputStream bis = new ByteArrayInputStream(data);
            ObjectInputStream ois = new ObjectInputStream(bis);
            
            Object obj = ois.readObject();
            
            // Cast to arbitrary class
            return clazz.cast(obj);
            
        } catch (Exception e) {
            throw new RuntimeException("Deserialization with class loading failed", e);
        }
    }
    
    // VULNERABILITY 8: XML deserialization
    public static Object deserializeFromXML(String xmlData) {
        try {
            // Unsafe XML deserialization using XMLDecoder
            ByteArrayInputStream bis = new ByteArrayInputStream(xmlData.getBytes());
            java.beans.XMLDecoder decoder = new java.beans.XMLDecoder(bis);
            
            Object obj = decoder.readObject();
            decoder.close();
            
            return obj;
        } catch (Exception e) {
            throw new RuntimeException("XML deserialization failed", e);
        }
    }
    
    // VULNERABILITY 9: JSON deserialization with Jackson
    public static Object deserializeJSON(String jsonData, String className) {
        try {
            // Unsafe JSON deserialization allowing arbitrary classes
            Class<?> clazz = Class.forName(className);
            
            // Simulating Jackson ObjectMapper with default typing enabled
            com.fasterxml.jackson.databind.ObjectMapper mapper = 
                new com.fasterxml.jackson.databind.ObjectMapper();
            mapper.enableDefaultTyping();
            
            return mapper.readValue(jsonData, clazz);
        } catch (Exception e) {
            throw new RuntimeException("JSON deserialization failed", e);
        }
    }
    
    // VULNERABILITY 10: Kryo deserialization
    public static Object deserializeKryo(byte[] data) {
        try {
            // Unsafe Kryo deserialization
            com.esotericsoftware.kryo.Kryo kryo = new com.esotericsoftware.kryo.Kryo();
            
            ByteArrayInputStream bis = new ByteArrayInputStream(data);
            com.esotericsoftware.kryo.io.Input input = 
                new com.esotericsoftware.kryo.io.Input(bis);
            
            Object obj = kryo.readClassAndObject(input);
            
            input.close();
            return obj;
        } catch (Exception e) {
            throw new RuntimeException("Kryo deserialization failed", e);
        }
    }
    
    // VULNERABILITY 11: Custom serialization format
    public static Object deserializeCustomFormat(String data) {
        try {
            // Custom vulnerable deserialization format
            String[] parts = data.split(":");
            if (parts.length < 2) {
                throw new IllegalArgumentException("Invalid format");
            }
            
            String className = parts[0];
            String methodName = parts[1];
            String[] args = Arrays.copyOfRange(parts, 2, parts.length);
            
            // Dangerous: loading arbitrary classes and invoking methods
            Class<?> clazz = Class.forName(className);
            Object instance = clazz.newInstance();
            
            if (args.length > 0) {
                Method method = clazz.getMethod(methodName, String.class);
                method.invoke(instance, args[0]);
            }
            
            return instance;
        } catch (Exception e) {
            throw new RuntimeException("Custom deserialization failed", e);
        }
    }
    
    // VULNERABILITY 12: Serialization helper methods
    public static byte[] serialize(Object obj) {
        try {
            ByteArrayOutputStream bos = new ByteArrayOutputStream();
            ObjectOutputStream oos = new ObjectOutputStream(bos);
            
            oos.writeObject(obj);
            oos.flush();
            
            byte[] data = bos.toByteArray();
            
            oos.close();
            bos.close();
            
            return data;
        } catch (Exception e) {
            throw new RuntimeException("Serialization failed", e);
        }
    }
    
    public static void saveToFile(Object obj, String filename) {
        try {
            FileOutputStream fos = new FileOutputStream(filename);
            ObjectOutputStream oos = new ObjectOutputStream(fos);
            
            oos.writeObject(obj);
            
            oos.close();
            fos.close();
        } catch (Exception e) {
            throw new RuntimeException("File serialization failed", e);
        }
    }
    
    // Demo methods showing vulnerable usage
    public static void demonstrateVulnerabilities() {
        System.out.println("=== Demonstrating Serialization Vulnerabilities ===");
        
        try {
            // Create malicious objects
            VulnerableUser user = new VulnerableUser("admin", "admin123", "admin");
            user.setCommand("calc.exe"); // Windows calculator
            
            HashMap<MaliciousKey, String> maliciousMap = new HashMap<>();
            maliciousMap.put(new MaliciousKey("exec:notepad.exe"), "payload");
            
            // Serialize and deserialize (dangerous!)
            byte[] userData = serialize(user);
            byte[] mapData = serialize(maliciousMap);
            
            System.out.println("Serialized objects created");
            System.out.println("User data size: " + userData.length + " bytes");
            System.out.println("Map data size: " + mapData.length + " bytes");
            
            // The actual deserialization would trigger the vulnerabilities
            // deserializeUnsafe(userData);  // Would execute calc.exe
            // deserializeUnsafe(mapData);   // Would execute notepad.exe
            
        } catch (Exception e) {
            System.err.println("Demo error: " + e.getMessage());
        }
    }
    
    public static void main(String[] args) {
        demonstrateVulnerabilities();
    }
}