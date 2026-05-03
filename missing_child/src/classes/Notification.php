<?php
require_once __DIR__ . '/Database.php';

class Notification {
    
    public static function createNotification($userId, $caseId, $type, $message) {
        try {
            Database::insert('notifications', [
                'user_id' => $userId,
                'missing_child_id' => $caseId,
                'type' => $type,
                'message' => $message
            ]);
            
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function getUserNotifications($userId, $unreadOnly = false) {
        try {
            $sql = "SELECT * FROM notifications WHERE user_id = ?";
            $types = "i";
            $params = [$userId];
            
            if ($unreadOnly) {
                $sql .= " AND is_read = 0";
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT 50";
            
            return Database::selectAll($sql, $types, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getUnreadCount($userId) {
        try {
            return Database::selectOne(
                "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0",
                "i",
                [$userId]
            )['count'];
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public static function markAsRead($notificationId) {
        try {
            Database::update('notifications', ['is_read' => 1], 'id = ?', 'i', [$notificationId]);
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false];
        }
    }
    
    public static function markAllAsRead($userId) {
        try {
            Database::update('notifications', ['is_read' => 1], 'user_id = ?', 'i', [$userId]);
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false];
        }
    }
    
    public static function sendEmailNotification($email, $subject, $body) {
        // Use PHPMailer in production
        // For now, just use mail()
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: noreply@missingchild.local\r\n";
        
        return mail($email, $subject, $body, $headers);
    }
}
?>
