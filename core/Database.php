<?php
/**
 * Database Connection Class
 * Handles MySQL database connections and prepared statements
 */

class Database
{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $password = DB_PASSWORD;
    private $database = DB_NAME;
    private $charset = DB_CHARSET;
    
    private $connection;
    private $statement;
    
    /**
     * Connect to Database
     */
    public function connect()
    {
        try {
            $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->database . ';charset=' . $this->charset;
            
            $options = array(
                PDO::ATTR_PERSISTENT => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            );
            
            $this->connection = new PDO($dsn, $this->user, $this->password, $options);
            
            return $this->connection;
        } catch (PDOException $e) {
            die('Database Connection Error: ' . $e->getMessage());
        }
    }
    
    /**
     * Prepare SQL Query
     */
    public function query($sql)
    {
        $this->statement = $this->connection->prepare($sql);
    }
    
    /**
     * Bind Parameters
     * @param string $param
     * @param mixed $value
     * @param int $type
     */
    public function bind($param, $value, $type = PDO::PARAM_STR)
    {
        $this->statement->bindValue($param, $value, $type);
    }
    
    /**
     * Execute Prepared Statement
     */
    public function execute()
    {
        return $this->statement->execute();
    }
    
    /**
     * Get Single Record
     */
    public function single()
    {
        $this->execute();
        return $this->statement->fetch();
    }
    
    /**
     * Get Multiple Records
     */
    public function resultSet()
    {
        $this->execute();
        return $this->statement->fetchAll();
    }
    
    /**
     * Get Row Count
     */
    public function rowCount()
    {
        return $this->statement->rowCount();
    }
    
    /**
     * Get Last Insert ID
     */
    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Begin Transaction
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Commit Transaction
     */
    public function commit()
    {
        return $this->connection->commit();
    }
    
    /**
     * Rollback Transaction
     */
    public function rollback()
    {
        return $this->connection->rollBack();
    }
}
?>
