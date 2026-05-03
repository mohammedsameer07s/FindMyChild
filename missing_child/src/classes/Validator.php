<?php
class Validator {
    
    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    public static function sanitizeEmail($email) {
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validatePhone($phone) {
        $phone = preg_replace('/[^0-9+\-\s]/', '', $phone);
        return strlen($phone) >= 7;
    }
    
    public static function validateDate($date, $format = 'Y-m-d H:i:s') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    public static function validateCoordinate($latitude, $longitude) {
        $lat = floatval($latitude);
        $lon = floatval($longitude);
        return ($lat >= -90 && $lat <= 90 && $lon >= -180 && $lon <= 180);
    }
    
    public static function validateAge($age) {
        $ageInt = intval($age);
        return $ageInt > 0 && $ageInt < 120;
    }
    
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
    
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
?>
