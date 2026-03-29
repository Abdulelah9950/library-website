<?php
// Start the session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1); // Show errors for debugging; turn this off in production.
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log'); // Log errors to a specific file.

/**
 * Database class for OOP-based database connection
 * Handles MySQL connection using MySQLi
 */
class Database {
    private $servername = 'localhost';
    private $username = 'root';
    private $password = '';
    private $dbname = 'users';
    public $conn;

    /**
     * Constructor - Establishes database connection
     */
    public function __construct() {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        
        // Check connection
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    /**
     * Get the connection object
     * @return mysqli
     */
    public function getConnection() {
        return $this->conn;
    }

    /**
     * Close the database connection
     */
    public function close() {
        if ($this->conn && $this->conn instanceof mysqli) {
            try {
                $this->conn->close();
            } catch (Error $e) {
                // Connection already closed, ignore
            }
            $this->conn = null;
        }
    }
}

// Create database instance
$database = new Database();
$conn = $database->getConnection();
?>