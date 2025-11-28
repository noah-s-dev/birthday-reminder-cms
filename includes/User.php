<?php
/**
 * User Class
 * Handles user authentication and management
 */

require_once __DIR__ . '/../config/config.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Register a new user
     */
    public function register($username, $email, $password, $first_name, $last_name) {
        try {
            // Validate input
            if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name)) {
                return ['success' => false, 'message' => 'All fields are required.'];
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email format.'];
            }

            // Check password strength
            if (strlen($password) < 6) {
                return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
            }

            // Check if username or email already exists
            $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username OR email = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Username or email already exists.'];
            }

            // Hash password
            $password_hash = password_hash($password, HASH_ALGO);

            // Insert new user
            $query = "INSERT INTO " . $this->table_name . " 
                     (username, email, password_hash, first_name, last_name) 
                     VALUES (:username, :email, :password_hash, :first_name, :last_name)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password_hash', $password_hash);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Registration successful!'];
            } else {
                return ['success' => false, 'message' => 'Registration failed. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Login user
     */
    public function login($username, $password) {
        try {
            // Validate input
            if (empty($username) || empty($password)) {
                return ['success' => false, 'message' => 'Username and password are required.'];
            }

            // Get user by username or email
            $query = "SELECT id, username, email, password_hash, first_name, last_name 
                     FROM " . $this->table_name . " 
                     WHERE username = :username OR email = :username";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                
                // Verify password
                if (password_verify($password, $user['password_hash'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['login_time'] = time();

                    return ['success' => true, 'message' => 'Login successful!'];
                } else {
                    return ['success' => false, 'message' => 'Invalid username or password.'];
                }
            } else {
                return ['success' => false, 'message' => 'Invalid username or password.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        // Destroy session
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully!'];
    }

    /**
     * Get current user info
     */
    public function getCurrentUser() {
        if (!is_logged_in()) {
            return null;
        }

        try {
            $query = "SELECT id, username, email, first_name, last_name, created_at 
                     FROM " . $this->table_name . " 
                     WHERE id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();

            return $stmt->fetch();

        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile($first_name, $last_name, $email) {
        if (!is_logged_in()) {
            return ['success' => false, 'message' => 'User not logged in.'];
        }

        try {
            // Validate input
            if (empty($first_name) || empty($last_name) || empty($email)) {
                return ['success' => false, 'message' => 'All fields are required.'];
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email format.'];
            }

            // Check if email already exists for another user
            $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email AND id != :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already exists.'];
            }

            // Update user
            $query = "UPDATE " . $this->table_name . " 
                     SET first_name = :first_name, last_name = :last_name, email = :email 
                     WHERE id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);

            if ($stmt->execute()) {
                // Update session variables
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['email'] = $email;

                return ['success' => true, 'message' => 'Profile updated successfully!'];
            } else {
                return ['success' => false, 'message' => 'Update failed. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Change password
     */
    public function changePassword($current_password, $new_password) {
        if (!is_logged_in()) {
            return ['success' => false, 'message' => 'User not logged in.'];
        }

        try {
            // Validate input
            if (empty($current_password) || empty($new_password)) {
                return ['success' => false, 'message' => 'Both current and new passwords are required.'];
            }

            // Check new password strength
            if (strlen($new_password) < 6) {
                return ['success' => false, 'message' => 'New password must be at least 6 characters long.'];
            }

            // Get current password hash
            $query = "SELECT password_hash FROM " . $this->table_name . " WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();

            $user = $stmt->fetch();

            // Verify current password
            if (!password_verify($current_password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Current password is incorrect.'];
            }

            // Hash new password
            $new_password_hash = password_hash($new_password, HASH_ALGO);

            // Update password
            $query = "UPDATE " . $this->table_name . " SET password_hash = :password_hash WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':password_hash', $new_password_hash);
            $stmt->bindParam(':user_id', $_SESSION['user_id']);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Password changed successfully!'];
            } else {
                return ['success' => false, 'message' => 'Password change failed. Please try again.'];
            }

        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
?>

