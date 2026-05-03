<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/FileHandler.php';

class Admin {
    
    public static function getPendingSightings() {
        try {
            return Database::selectAll(
                "SELECT s.*, mc.child_name, u.email as reporter_email
                 FROM sightings s
                 JOIN missing_children mc ON s.missing_child_id = mc.id
                 LEFT JOIN users u ON s.user_id = u.id
                 WHERE s.status = 'Pending'
                 ORDER BY s.created_at DESC"
            );
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getAllUsers($role = null) {
        try {
            $sql = "SELECT id, username, email, full_name, role, phone, verified, created_at FROM users";
            $types = "";
            $params = [];
            
            if ($role) {
                $sql .= " WHERE role = ?";
                $types = "s";
                $params[] = $role;
            }
            
            $sql .= " ORDER BY created_at DESC";
            
            return Database::selectAll($sql, $types, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function updateUserRole($userId, $newRole) {
        try {
            if (!in_array($newRole, ['parent', 'volunteer', 'admin', 'police'])) {
                return ['success' => false, 'error' => 'Invalid role'];
            }
            
            Database::update('users', ['role' => $newRole], 'id = ?', 'i', [$userId]);
            
            return ['success' => true, 'message' => 'User role updated'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function suspendUser($userId) {
        try {
            Database::update('users', ['verified' => 0], 'id = ?', 'i', [$userId]);
            return ['success' => true, 'message' => 'User suspended'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function deleteUser($userId) {
        try {
            // Prevent deleting admin users
            $user = Database::selectOne("SELECT role FROM users WHERE id = ?", "i", [$userId]);
            if (!$user) {
                return ['success' => false, 'error' => 'User not found'];
            }
            
            if ($user['role'] === 'admin') {
                return ['success' => false, 'error' => 'Cannot delete admin users'];
            }
            
            Database::delete('users', 'id = ?', 'i', [$userId]);
            self::logAdminAction($_SESSION['user_id'] ?? 0, 'DELETE', 'users', $userId);
            
            return ['success' => true, 'message' => 'User deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function updateCaseStatus($caseId, $newStatus) {
        try {
            if (!in_array($newStatus, ['Active', 'Found', 'Closed'])) {
                return ['success' => false, 'error' => 'Invalid status'];
            }
            
            Database::update('missing_children', ['status' => $newStatus], 'id = ?', 'i', [$caseId]);
            self::logAdminAction($_SESSION['user_id'] ?? 0, 'UPDATE_STATUS', 'missing_children', $caseId);
            
            return ['success' => true, 'message' => 'Case status updated'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function deleteCase($caseId) {
        try {
            $case = Database::selectOne("SELECT id, photo_url FROM missing_children WHERE id = ?", "i", [$caseId]);

            if (!$case) {
                return ['success' => false, 'error' => 'Case not found'];
            }

            if (!empty($case['photo_url'])) {
                $photoUrl = str_replace('\\', '/', $case['photo_url']);
                $photoUrl = preg_replace('#^/+#', '', $photoUrl);

                if (strpos($photoUrl, '/missing_child/public/') === 0) {
                    $photoUrl = substr($photoUrl, strlen('/missing_child/public/'));
                }

                if (strpos($photoUrl, 'uploads/') === 0) {
                    $filePath = realpath(__DIR__ . '/../../public/' . $photoUrl);
                    $uploadsRoot = realpath(__DIR__ . '/../../public/uploads');
                    if ($filePath && $uploadsRoot && str_starts_with($filePath, $uploadsRoot) && file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }
            }

            Database::delete('missing_children', 'id = ?', 'i', [$caseId]);
            self::logAdminAction($_SESSION['user_id'] ?? 0, 'DELETE', 'missing_children', $caseId);

            return ['success' => true, 'message' => 'Case deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function getStatistics() {
        try {
            $stats = [];
            
            // Total active cases
            $stats['active_cases'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM missing_children WHERE status = 'Active'"
            )['count'];
            
            // Total found cases
            $stats['found_cases'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM missing_children WHERE status = 'Found'"
            )['count'];
            
            // Total sightings
            $stats['total_sightings'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM sightings"
            )['count'];
            
            // Verified sightings
            $stats['verified_sightings'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM sightings WHERE status = 'Verified'"
            )['count'];
            
            // Total users
            $stats['total_users'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM users"
            )['count'];
            
            // Active volunteers
            $stats['active_volunteers'] = Database::selectOne(
                "SELECT COUNT(*) as count FROM users WHERE role = 'volunteer' AND verified = 1"
            )['count'];
            
            return $stats;
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getAdminLogs($limit = 100) {
        try {
            return Database::selectAll(
                "SELECT al.*, u.username as admin_name
                 FROM admin_logs al
                 LEFT JOIN users u ON al.admin_id = u.id
                 ORDER BY al.created_at DESC
                 LIMIT ?",
                "i",
                [$limit]
            );
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function addHelplineContact($data) {
        try {
            $contactData = [
                'name' => $data['name'],
                'type' => $data['type'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? '',
                'area_coverage' => $data['area_coverage'] ?? ''
            ];
            
            $contactId = Database::insert('helpline_contacts', $contactData);
            
            return ['success' => true, 'message' => 'Contact added', 'contact_id' => $contactId];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function getHelplineContacts($type = null) {
        try {
            $sql = "SELECT * FROM helpline_contacts";
            $types = "";
            $params = [];
            
            if ($type) {
                $sql .= " WHERE type = ?";
                $types = "s";
                $params[] = $type;
            }
            
            $sql .= " ORDER BY name ASC";
            
            return Database::selectAll($sql, $types, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function deleteHelplineContact($contactId) {
        try {
            Database::delete('helpline_contacts', 'id = ?', 'i', [$contactId]);
            
            return ['success' => true, 'message' => 'Contact deleted'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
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
