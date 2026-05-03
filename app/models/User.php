<?php
/**
 * User Model
 * Handles user database operations
 */

class User
{
    private $db;
    
    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }
    
    /**
     * Register a new user
     * @param array $data User data (email, password, password_confirm)
     * @return bool
     */
    public function register($data)
    {
        try {
            // Hash the password
            $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);
            
            // Prepare the query
            $this->db->query('INSERT INTO users (email, password_hash, role, created_at) 
                             VALUES (:email, :password_hash, :role, NOW())');
            
            // Bind values
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':password_hash', $password_hash);
            $this->db->bind(':role', 'student');
            
            // Execute
            if ($this->db->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log('Registration error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email)
    {
        try {
            $this->db->query('SELECT * FROM users WHERE email = :email LIMIT 1');
            $this->db->bind(':email', $email);
            
            $result = $this->db->single();
            return $result ? $result : false;
        } catch (Exception $e) {
            error_log('Find user error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by ID
     * @param int $id
     * @return array|false
     */
    public function findById($id)
    {
        try {
            $this->db->query('SELECT id, email, role FROM users WHERE id = :id LIMIT 1');
            $this->db->bind(':id', $id, PDO::PARAM_INT);
            
            $result = $this->db->single();
            return $result ? $result : false;
        } catch (Exception $e) {
            error_log('Find user by ID error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verify password
     * @param string $password
     * @param string $password_hash
     * @return bool
     */
    public function verifyPassword($password, $password_hash)
    {
        return password_verify($password, $password_hash);
    }
    
    /**
     * Check if email exists
     * @param string $email
     * @return bool
     */
    public function emailExists($email)
    {
        $user = $this->findByEmail($email);
        return $user !== false;
    }
    
    /**
     * Request password reset token
     * @param string $email
     * @return string|false
     */
    public function requestPasswordReset($email)
    {
        try {
            $user = $this->findByEmail($email);
            
            if (!$user) {
                return false;
            }
            
            // Generate token
            $token = bin2hex(random_bytes(32));
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Update user with reset token
            $this->db->query('UPDATE users SET reset_token = :token, reset_token_expires = :expires 
                             WHERE id = :id');
            $this->db->bind(':token', $token);
            $this->db->bind(':expires', $expires_at);
            $this->db->bind(':id', $user['id'], PDO::PARAM_INT);
            
            if ($this->db->execute()) {
                return $token;
            }
            return false;
        } catch (Exception $e) {
            error_log('Password reset request error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by reset token
     * @param string $token
     * @return array|false
     */
    public function findByResetToken($token)
    {
        try {
            $this->db->query('SELECT * FROM users WHERE reset_token = :token 
                             AND reset_token_expires > NOW() LIMIT 1');
            $this->db->bind(':token', $token);
            
            $result = $this->db->single();
            return $result ? $result : false;
        } catch (Exception $e) {
            error_log('Find by reset token error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Reset password
     * @param int $id
     * @param string $password
     * @return bool
     */
    public function resetPassword($id, $password)
    {
        try {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            
            error_log('Resetting password for user ID: ' . $id);
            error_log('New password hash: ' . substr($password_hash, 0, 20) . '...');
            
            $this->db->query('UPDATE users SET password_hash = :password 
                             WHERE id = :id');
            $this->db->bind(':password', $password_hash);
            $this->db->bind(':id', $id, PDO::PARAM_INT);
            
            $result = $this->db->execute();
            $rowCount = $this->db->rowCount();
            
            error_log('Reset password result: ' . ($result ? 'true' : 'false') . ', Rows affected: ' . $rowCount);
            
            return $result;
        } catch (Exception $e) {
            error_log('Password reset error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login time
     * @param int $id
     * @return bool
     */
    public function updateLastLogin($id)
    {
        try {
            $this->db->query('UPDATE users SET updated_at = NOW() WHERE id = :id');
            $this->db->bind(':id', $id, PDO::PARAM_INT);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log('Update last login error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
