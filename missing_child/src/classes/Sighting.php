<?php
require_once __DIR__ . '/Database.php';

class Sighting {
    
    public static function reportSighting($data) {
        $errors = [];
        
        // Validation
        if (empty($data['missing_child_id']) || !is_numeric($data['missing_child_id'])) {
            $errors[] = 'Invalid case ID';
        }
        if (empty($data['description'])) $errors[] = 'Description is required';
        if (empty($data['location'])) $errors[] = 'Location is required';
        if (empty($data['sighting_date'])) $errors[] = 'Sighting date is required';
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        try {
            $sightingData = [
                'missing_child_id' => (int)$data['missing_child_id'],
                'user_id' => $data['user_id'] ?? null,
                'description' => $data['description'],
                'location' => $data['location'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'sighting_date' => $data['sighting_date'],
                'photo_url' => $data['photo_url'] ?? '',
                'reporter_name' => $data['reporter_name'] ?? 'Anonymous',
                'reporter_contact' => $data['reporter_contact'] ?? '',
                'confidence' => (int)($data['confidence'] ?? 50)
            ];
            
            $sightingId = Database::insert('sightings', $sightingData);
            
            // Notify case reporter
            self::notifyCaseReporter($data['missing_child_id'], 'A potential sighting has been reported');
            
            return ['success' => true, 'message' => 'Sighting reported successfully', 'sighting_id' => $sightingId];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }
    
    public static function getSighting($id) {
        try {
            return Database::selectOne(
                "SELECT s.*, mc.child_name, mc.age
                 FROM sightings s
                 JOIN missing_children mc ON s.missing_child_id = mc.id
                 WHERE s.id = ?",
                "i",
                [$id]
            );
        } catch (Exception $e) {
            return null;
        }
    }
    
    public static function getCaseSightings($caseId) {
        try {
            return Database::selectAll(
                "SELECT * FROM sightings WHERE missing_child_id = ? ORDER BY sighting_date DESC",
                "i",
                [$caseId]
            );
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getAllSightings($filters = []) {
        try {
            $sql = "SELECT s.*, mc.child_name, mc.photo_url as child_photo
                    FROM sightings s
                    JOIN missing_children mc ON s.missing_child_id = mc.id
                    WHERE s.status = 'Verified'";
            
            $types = "";
            $params = [];
            
            if (!empty($filters['status'])) {
                $sql .= " AND s.status = ?";
                $types .= "s";
                $params[] = $filters['status'];
            }
            
            $sql .= " ORDER BY s.sighting_date DESC LIMIT 50";
            
            return Database::selectAll($sql, $types, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function verifySighting($sightingId) {
        try {
            Database::update(
                'sightings',
                ['status' => 'Verified'],
                'id = ?',
                'i',
                [$sightingId]
            );
            
            return ['success' => true, 'message' => 'Sighting verified'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function rejectSighting($sightingId) {
        try {
            Database::update(
                'sightings',
                ['status' => 'Rejected'],
                'id = ?',
                'i',
                [$sightingId]
            );
            
            return ['success' => true, 'message' => 'Sighting rejected'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function updateConfidence($sightingId, $confidence) {
        try {
            if ($confidence < 0 || $confidence > 100) {
                return ['success' => false, 'error' => 'Confidence must be between 0 and 100'];
            }
            
            Database::update(
                'sightings',
                ['confidence' => $confidence],
                'id = ?',
                'i',
                [$sightingId]
            );
            
            return ['success' => true, 'message' => 'Confidence updated'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private static function notifyCaseReporter($caseId, $message) {
        try {
            $case = Database::selectOne(
                "SELECT user_id FROM missing_children WHERE id = ?",
                "i",
                [$caseId]
            );
            
            if ($case) {
                Database::insert('notifications', [
                    'user_id' => $case['user_id'],
                    'missing_child_id' => $caseId,
                    'type' => 'sighting_reported',
                    'message' => $message
                ]);
            }
        } catch (Exception $e) {
            // Silent fail
        }
    }
}
?>
