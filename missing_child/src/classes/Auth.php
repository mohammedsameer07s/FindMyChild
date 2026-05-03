<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/Database.php';

class Auth {
    
    public static function register($data) {
        $errors = [];
        
        // Validation
        if (empty($data['username']) || strlen($data['username']) < 3) {
            $errors[] = "Username must be at least 3 characters";
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email address";
        }
        
        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errors[] = "Password must be at least 6 characters";
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = "Passwords do not match";
        }
        
        if (empty($data['full_name'])) {
            $errors[] = "Full name is required";
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        // Check if user exists
        $existing = Database::selectOne("SELECT id FROM users WHERE email = ? OR username = ?", "ss", [$data['email'], $data['username']]);
        
        if ($existing) {
            return ['success' => false, 'errors' => ['Email or username already exists']];
        }
        
        // Create user
        try {
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            
            $userData = [
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $hashedPassword,
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? '',
                'role' => $data['role'] ?? 'volunteer',
                'verified' => 1
            ];
            
            $userId = Database::insert('users', $userData);
            
            return ['success' => true, 'message' => 'Registration successful! You can now log in.', 'user_id' => $userId];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => ['Registration failed: ' . $e->getMessage()]];
        }
    }
    
    public static function login($emailOrUsername, $password, $requireAdmin = false) {
        $errors = [];
        
        if (empty($emailOrUsername)) {
            return ['success' => false, 'error' => 'Email or username is required'];
        }
        
        if (empty($password)) {
            return ['success' => false, 'error' => 'Password is required'];
        }
        
        try {
            $user = Database::selectOne(
                "SELECT id, username, email, password, role, verified FROM users WHERE email = ? OR username = ?",
                "ss",
                [$emailOrUsername, $emailOrUsername]
            );
            
            if (!$user) {
                return ['success' => false, 'error' => 'Invalid credentials'];
            }
            
            $storedPassword = $user['password'];
            $passwordMatches = false;
            
            $passwordInfo = password_get_info($storedPassword);
            if ($passwordInfo['algo'] !== null && $passwordInfo['algo'] !== 0) {
                $passwordMatches = password_verify($password, $storedPassword);
            } else {
                $passwordMatches = hash_equals($storedPassword, $password);
            }

            if (!$passwordMatches) {
                return ['success' => false, 'error' => 'Invalid credentials'];
            }

            if ($requireAdmin && $user['role'] !== 'admin') {
                return ['success' => false, 'error' => 'Case management credentials are required'];
            }
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function logout() {
        session_start();
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public static function isAdmin() {
        return self::isLoggedIn() && $_SESSION['role'] === 'admin';
    }
    
    public static function isPolice() {
        return self::isLoggedIn() && $_SESSION['role'] === 'police';
    }
    
    public static function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function canViewPhotos() {
        return self::isLoggedIn() || self::isAdmin() || self::isPolice();  // Adjust based on requirements
    }
}
?>
