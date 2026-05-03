<?php
class Database {
    private static $connection = null;
    
    public static function connect() {
        if (self::$connection === null) {
            self::$connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME
            );
            
            if (self::$connection->connect_error) {
                die("Connection Failed: " . self::$connection->connect_error);
            }
            
            self::$connection->set_charset("utf8mb4");
        }
        
        return self::$connection;
    }
    
    public static function query($sql, $types = "", $params = []) {
        $conn = self::connect();
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Prepare Failed: " . $conn->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Execute Failed: " . $stmt->error);
        }
        
        return $stmt;
    }
    
    public static function selectAll($sql, $types = "", $params = []) {
        $stmt = self::query($sql, $types, $params);
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    
    public static function selectOne($sql, $types = "", $params = []) {
        $stmt = self::query($sql, $types, $params);
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    
    public static function insert($table, $data) {
        $columns = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $types = str_repeat('s', count($data));
        $params = array_values($data);
        
        $stmt = self::query($sql, $types, $params);
        
        $insertId = self::connect()->insert_id;
        $stmt->close();
        
        return $insertId;
    }
    
    public static function update($table, $data, $where, $whereTypes = "i", $whereParams = []) {
        $setClause = implode(',', array_map(fn($key) => "$key=?", array_keys($data)));
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        
        $types = str_repeat('s', count($data)) . $whereTypes;
        $params = array_merge(array_values($data), $whereParams);
        
        $stmt = self::query($sql, $types, $params);
        $affectedRows = self::connect()->affected_rows;
        $stmt->close();
        
        return $affectedRows;
    }
    
    public static function delete($table, $where, $types = "i", $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        
        $stmt = self::query($sql, $types, $params);
        $affectedRows = self::connect()->affected_rows;
        $stmt->close();
        
        return $affectedRows;
    }
    
    public static function lastInsertId() {
        return self::connect()->insert_id;
    }
    
    public static function close() {
        if (self::$connection !== null) {
            self::$connection->close();
        }
    }
}
?>
