<?php
/**
 * Birthday Class
 * Handles birthday management operations
 */

require_once __DIR__ . '/../config/config.php';

class Birthday {
    private $conn;
    private $table_name = "birthdays";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Add a new birthday
     */
    public function add($user_id, $name, $birth_date, $email = '', $phone = '', $notes = '', $relationship = '', $reminder_days_before = 7) {
        try {
            // Validate input
            if (empty($name) || empty($birth_date)) {
                return ['success' => false, 'message' => 'Name and birth date are required.'];
            }

            // Validate date format
            if (!$this->isValidDate($birth_date)) {
                return ['success' => false, 'message' => 'Invalid date format. Please use YYYY-MM-DD.'];
            }

            // Validate email if provided
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email format.'];
            }

            // Insert new birthday
            $query = "INSERT INTO " . $this->table_name . " 
                     (user_id, name, birth_date, email, phone, notes, relationship, reminder_days_before) 
                     VALUES (:user_id, :name, :birth_date, :email, :phone, :notes, :relationship, :reminder_days_before)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':user_id' => $user_id,
                ':name' => $name,
                ':birth_date' => $birth_date,
                ':email' => $email,
                ':phone' => $phone,
                ':notes' => $notes,
                ':relationship' => $relationship,
                ':reminder_days_before' => $reminder_days_before
            ]);

            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Birthday added successfully!'];
            } else {
                return ['success' => false, 'message' => 'Failed to add birthday. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get all birthdays for a user
     */
    public function getAllByUser($user_id, $limit = null, $offset = 0) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " 
                     WHERE user_id = :user_id 
                     ORDER BY 
                         CASE 
                             WHEN DATE_FORMAT(birth_date, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d') 
                             THEN DATE_FORMAT(birth_date, '%m-%d')
                             ELSE CONCAT('1', DATE_FORMAT(birth_date, '%m-%d'))
                         END,
                         name";
            
            // Add LIMIT and OFFSET if specified (cannot bind these as parameters)
            if ($limit !== null) {
                $query .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get birthday by ID
     */
    public function getById($id, $user_id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " 
                     WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id, ':user_id' => $user_id]);

            return $stmt->fetch();

        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Update birthday
     */
    public function update($id, $user_id, $name, $birth_date, $email = '', $phone = '', $notes = '', $relationship = '', $reminder_days_before = 7) {
        try {
            // Validate input
            if (empty($name) || empty($birth_date)) {
                return ['success' => false, 'message' => 'Name and birth date are required.'];
            }

            // Validate date format
            if (!$this->isValidDate($birth_date)) {
                return ['success' => false, 'message' => 'Invalid date format. Please use YYYY-MM-DD.'];
            }

            // Validate email if provided
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email format.'];
            }

            // Update birthday
            $query = "UPDATE " . $this->table_name . " 
                     SET name = :name, birth_date = :birth_date, email = :email, 
                         phone = :phone, notes = :notes, relationship = :relationship, 
                         reminder_days_before = :reminder_days_before 
                     WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':name' => $name,
                ':birth_date' => $birth_date,
                ':email' => $email,
                ':phone' => $phone,
                ':notes' => $notes,
                ':relationship' => $relationship,
                ':reminder_days_before' => $reminder_days_before,
                ':id' => $id,
                ':user_id' => $user_id
            ]);

            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Birthday updated successfully!'];
            } else {
                return ['success' => false, 'message' => 'Failed to update birthday. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Delete birthday
     */
    public function delete($id, $user_id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " 
                     WHERE id = :id AND user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id, ':user_id' => $user_id]);

            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Birthday deleted successfully!'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete birthday. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get upcoming birthdays
     */
    public function getUpcoming($user_id, $days = 30) {
        try {
            $query = "SELECT *, 
                         CASE 
                             WHEN DATE_FORMAT(birth_date, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d') 
                             THEN DATEDIFF(
                                 STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(birth_date, '%m-%d')), '%Y-%m-%d'),
                                 CURDATE()
                             )
                             ELSE DATEDIFF(
                                 STR_TO_DATE(CONCAT(YEAR(CURDATE()) + 1, '-', DATE_FORMAT(birth_date, '%m-%d')), '%Y-%m-%d'),
                                 CURDATE()
                             )
                         END as days_until
                     FROM " . $this->table_name . " 
                     WHERE user_id = :user_id 
                     HAVING days_until <= :days 
                     ORDER BY days_until, name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id, ':days' => $days]);

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Search birthdays
     */
    public function search($user_id, $search_term, $month = null) {
        try {
            // Use execute with parameter array for more robust binding
            $params = [
                ':user_id' => $user_id,
                ':search_term' => '%' . $search_term . '%'
            ];
            
            $query = "SELECT * FROM " . $this->table_name . " 
                     WHERE user_id = :user_id 
                     AND (
                         name LIKE :search_term OR 
                         relationship LIKE :search_term OR 
                         notes LIKE :search_term
                     )";
            
            // Add month filter if specified
            if ($month !== null) {
                $query .= " AND MONTH(birth_date) = :month";
                $params[':month'] = $month;
            }
            
            $query .= " ORDER BY name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get birthday statistics
     */
    public function getStats($user_id) {
        try {
            $stats = [];

            // Total birthdays
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $stats['total'] = $stmt->fetch()['total'];

            // This month
            $query = "SELECT COUNT(*) as this_month FROM " . $this->table_name . " 
                     WHERE user_id = :user_id AND MONTH(birth_date) = MONTH(CURDATE())";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $stats['this_month'] = $stmt->fetch()['this_month'];

            // Next 7 days
            $upcoming = $this->getUpcoming($user_id, 7);
            $stats['next_7_days'] = count($upcoming);

            return $stats;

        } catch (PDOException $e) {
            return ['total' => 0, 'this_month' => 0, 'next_7_days' => 0];
        }
    }

    /**
     * Validate date format
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
?>

