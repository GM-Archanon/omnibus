<?php
session_start();
require_once '../config/db_connect.php';

class AdminAuth {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    /**
     * Login admin user
     */
    public function login($username, $password) {
        try {
            $sql = "SELECT * FROM admin_users WHERE username = :username AND is_active = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':username', $username);
            $stmt->execute();
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Update last login
                $this->updateLastLogin($user['id']);
                
                // Create session
                $this->createSession($user);
                
                return ['success' => true, 'user' => $this->sanitizeUser($user)];
            } else {
                return ['success' => false, 'error' => 'Invalid credentials'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Login failed'];
        }
    }
    
    /**
     * Logout admin user
     */
    public function logout() {
        if (isset($_SESSION['admin_token'])) {
            // Delete session from database
            $sql = "DELETE FROM admin_sessions WHERE session_token = :token";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':token', $_SESSION['admin_token']);
            $stmt->execute();
        }
        
        // Destroy session
        session_destroy();
        return ['success' => true];
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated() {
        if (!isset($_SESSION['admin_user_id']) || !isset($_SESSION['admin_token'])) {
            return false;
        }
        
        // Verify session in database
        $sql = "SELECT au.* FROM admin_sessions as_table
                JOIN admin_users au ON as_table.user_id = au.id
                WHERE as_table.session_token = :token 
                AND as_table.expires_at > NOW()
                AND au.is_active = 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':token', $_SESSION['admin_token']);
        $stmt->execute();
        
        $user = $stmt->fetch();
        
        if ($user) {
            // Extend session
            $this->extendSession($_SESSION['admin_token']);
            return $user;
        }
        
        // Invalid session, clear it
        $this->logout();
        return false;
    }
    
    /**
     * Require authentication
     */
    public function requireAuth() {
        $user = $this->isAuthenticated();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Authentication required']);
            exit;
        }
        return $user;
    }
    
    /**
     * Check user role
     */
    public function hasRole($required_role, $user_role) {
        $roles = ['editor' => 1, 'admin' => 2, 'super_admin' => 3];
        return $roles[$user_role] >= $roles[$required_role];
    }
    
    /**
     * Create admin session
     */
    private function createSession($user) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', time() + ADMIN_SESSION_TIMEOUT);
        
        $sql = "INSERT INTO admin_sessions (user_id, session_token, expires_at, ip_address, user_agent)
                VALUES (:user_id, :token, :expires_at, :ip_address, :user_agent)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $user['id'], PDO::PARAM_INT);
        $stmt->bindValue(':token', $token);
        $stmt->bindValue(':expires_at', $expires_at);
        $stmt->bindValue(':ip_address', $_SERVER['REMOTE_ADDR']);
        $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT']);
        $stmt->execute();
        
        // Set session variables
        $_SESSION['admin_user_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_role'] = $user['role'];
        $_SESSION['admin_token'] = $token;
    }
    
    /**
     * Update last login time
     */
    private function updateLastLogin($user_id) {
        $sql = "UPDATE admin_users SET last_login = NOW() WHERE id = :user_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    /**
     * Extend session expiration
     */
    private function extendSession($token) {
        $expires_at = date('Y-m-d H:i:s', time() + ADMIN_SESSION_TIMEOUT);
        
        $sql = "UPDATE admin_sessions SET expires_at = :expires_at WHERE session_token = :token";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':expires_at', $expires_at);
        $stmt->bindValue(':token', $token);
        $stmt->execute();
    }
    
    /**
     * Sanitize user data for session
     */
    private function sanitizeUser($user) {
        unset($user['password_hash']);
        return $user;
    }
    
    /**
     * Log admin activity
     */
    public function logActivity($user_id, $action, $table_name = null, $record_id = null, $old_values = null, $new_values = null) {
        $sql = "INSERT INTO activity_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
                VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':action', $action);
        $stmt->bindValue(':table_name', $table_name);
        $stmt->bindValue(':record_id', $record_id, PDO::PARAM_INT);
        $stmt->bindValue(':old_values', $old_values ? json_encode($old_values) : null);
        $stmt->bindValue(':new_values', $new_values ? json_encode($new_values) : null);
        $stmt->bindValue(':ip_address', $_SERVER['REMOTE_ADDR']);
        $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT']);
        $stmt->execute();
    }
}
?>
