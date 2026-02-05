<?php
// classes/User.php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- 1. Registration Logic ---
    public function register($name, $email, $password) {
        // Validate Input
        if(empty($name) || empty($email) || empty($password)) {
            return "All fields are required.";
        }
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format.";
        }
        if(strlen($password) < 6) {
            return "Password must be at least 6 characters.";
        }

        // Check if email exists
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return "Email is already registered.";
        }

        // Hash Password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert Query
        $query = "INSERT INTO " . $this->table_name . " SET name=:name, email=:email, password=:password";
        $stmt = $this->conn->prepare($query);

        // Sanitize (Prevent XSS)
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));

        // Bind Values
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $password_hash);

        if($stmt->execute()) {
            return true;
        }
        return "Registration failed.";
    }

    // --- 2. Login Logic ---
    public function login($email, $password) {
        // Query user by email
        $query = "SELECT id, name, email, password FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify user exists and password matches
        if($row && password_verify($password, $row['password'])) {
            return $row;
        }
        return false;
    }

    // --- 3. Get Profile Logic ---
    public function getUserById($id) {
    // UPDATED: Added 'password' to the list
    $query = "SELECT id, name, email, password FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row;
    }
    // --- 4. Update Profile Logic ---
    public function updateProfile($id, $name, $email, $new_password = null) {
        // Validate Email if changed
        $current_user = $this->getUserById($id);
        if($email !== $current_user['email']) {
            $check_query = "SELECT id FROM " . $this->table_name . " WHERE email = ? AND id != ? LIMIT 0,1";
            $stmt = $this->conn->prepare($check_query);
            $stmt->bindParam(1, $email);
            $stmt->bindParam(2, $id);
            $stmt->execute();
            if($stmt->rowCount() > 0) {
                return "Email already taken by another user.";
            }
        }

        // Query construction (Dynamic if password is provided)
        if(!empty($new_password)) {
            if(strlen($new_password) < 6) return "Password must be at least 6 characters.";
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE " . $this->table_name . " SET name=:name, email=:email, password=:password WHERE id=:id";
        } else {
            $query = "UPDATE " . $this->table_name . " SET name=:name, email=:email WHERE id=:id";
        }

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));

        // Bind
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $id);

        if(!empty($new_password)) {
            $stmt->bindParam(":password", $password_hash);
        }

        if($stmt->execute()) {
            return true;
        }
        return "Update failed.";
    }
}
?>