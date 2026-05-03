<?php
require_once __DIR__ . '/Database.php';

class MissingChild {
    
    public static function createCase($data) {
        $errors = [];
        
        // Validation
        if (empty($data['child_name'])) $errors[] = 'Child name is required';
        if (empty($data['age']) || !is_numeric($data['age'])) $errors[] = 'Valid age is required';
        if (empty($data['gender'])) $errors[] = 'Gender is required';
        if (empty($data['last_seen_location'])) $errors[] = 'Last seen location is required';
        if (empty($data['last_seen_date'])) $errors[] = 'Last seen date is required';
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        try {
            $caseNumber = 'CASE-' . date('Ymd') . '-' . mt_rand(1000, 9999);
            
            $childData = [
                'user_id' => $data['user_id'],
                'child_name' => $data['child_name'],
                'age' => (int)$data['age'],
                'gender' => $data['gender'],
                'description' => $data['description'] ?? '',
                'photo_url' => $data['photo_url'] ?? '',
                'last_seen_location' => $data['last_seen_location'],
                'last_seen_date' => $data['last_seen_date'],
                'last_seen_latitude' => $data['latitude'] ?? null,
                'last_seen_longitude' => $data['longitude'] ?? null,
                'distinguishing_marks' => $data['distinguishing_marks'] ?? '',
                'clothes_description' => $data['clothes_description'] ?? '',
                'reward_amount' => $data['reward_amount'] ?? 0,
                'case_number' => $caseNumber
            ];
            
            $childId = Database::insert('missing_children', $childData);
            
            // Log admin action
            self::logAdminAction($data['user_id'], 'CREATE', 'missing_children', $childId);
            
            return ['success' => true, 'message' => 'Case created successfully', 'case_id' => $childId, 'case_number' => $caseNumber];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }
    
    public static function getCase($id) {
        try {
            return Database::selectOne(
                "SELECT mc.*, u.full_name as reporter_name, u.email, u.phone 
                 FROM missing_children mc 
                 JOIN users u ON mc.user_id = u.id 
                 WHERE mc.id = ?",
                "i",
                [$id]
            );
        } catch (Exception $e) {
            return null;
        }
    }

    public static function normalizePhotoUrl($url) {
        if (empty($url)) {
            return '';
        }

        if (strpos($url, '/missing_child/public/uploads/') === 0) {
            return 'uploads/' . basename($url);
        }

        if (strpos($url, '/uploads/') === 0) {
            return ltrim($url, '/');
        }

        return $url;
    }
    
    public static function getAllCases($filters = []) {
        try {
            $sql = "SELECT mc.*, u.full_name as reporter_name, COUNT(s.id) as sighting_count
                    FROM missing_children mc
                    JOIN users u ON mc.user_id = u.id
                    LEFT JOIN sightings s ON mc.id = s.missing_child_id
                    WHERE mc.status = 'Active'";
            
            $types = "";
            $params = [];
            
            if (!empty($filters['search'])) {
                $sql .= " AND (mc.child_name LIKE ? OR mc.description LIKE ?)";
                $types .= "ss";
                $params[] = '%' . $filters['search'] . '%';
                $params[] = '%' . $filters['search'] . '%';
            }
            
            if (!empty($filters['age_min']) && !empty($filters['age_max'])) {
                $sql .= " AND mc.age BETWEEN ? AND ?";
                $types .= "ii";
                $params[] = (int)$filters['age_min'];
                $params[] = (int)$filters['age_max'];
            }
            
            if (!empty($filters['gender'])) {
                $sql .= " AND mc.gender = ?";
                $types .= "s";
                $params[] = $filters['gender'];
            }
            
            $sql .= " GROUP BY mc.id ORDER BY mc.created_at DESC";
            
            if (!empty($filters['limit'])) {
                $sql .= " LIMIT ?";
                $types .= "i";
                $params[] = (int)$filters['limit'];
            }
            
            return Database::selectAll($sql, $types, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function updateCase($id, $data) {
        try {
            // Check if status is being changed to 'Found'
            $oldCase = Database::selectOne("SELECT status, child_name, user_id FROM missing_children WHERE id = ?", "i", [$id]);
            $statusChangedToFound = isset($data['status']) && $data['status'] === 'Found' && $oldCase['status'] !== 'Found';
            
            Database::update('missing_children', $data, 'id = ?', 'i', [$id]);
            self::logAdminAction($_SESSION['user_id'] ?? 0, 'UPDATE', 'missing_children', $id);
            
            // Send notification if case was marked as found
            if ($statusChangedToFound) {
                require_once __DIR__ . '/Notification.php';
                Notification::createNotification(
                    $oldCase['user_id'],
                    $id,
                    'case_found',
                    "Great news! Your case for {$oldCase['child_name']} has been marked as found."
                );
            }
            
            return ['success' => true, 'message' => 'Case updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function closeCase($id, $reason = '') {
        try {
            Database::update(
                'missing_children',
                ['status' => 'Found', 'updated_at' => date('Y-m-d H:i:s')],
                'id = ?',
                'i',
                [$id]
            );
            
            self::logAdminAction($_SESSION['user_id'] ?? 0, 'CLOSE_CASE', 'missing_children', $id);
            
            return ['success' => true, 'message' => 'Case closed successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function getUserCases($userId) {
        try {
            return Database::selectAll(
                "SELECT * FROM missing_children WHERE user_id = ? ORDER BY created_at DESC",
                "i",
                [$userId]
            );
        } catch (Exception $e) {
            return [];
        }
    }
    
    private static function logAdminAction($userId, $action, $table, $recordId) {
        try {
            Database::insert('admin_logs', [
                'admin_id' => $userId,
                'action' => $action,
                'table_name' => $table,
                'record_id' => $recordId
            ]);
        } catch (Exception $e) {
            // Log silently
        }
    }
}
?>
