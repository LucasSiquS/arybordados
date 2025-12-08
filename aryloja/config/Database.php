
<?php
// config/Database.php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host = '40.160.64.65';
        $dbname = 'ifhostgru_aryloja';
        $user = 'ifhostgru_aryloja';
        $pass = 'rl8DHEf)ONT$68ts';

        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Registrar o erro no log do PHP e lançar uma exceção
            error_log('Database connection error: ' . $e->getMessage());
            throw new Exception('Erro na conexão com o banco de dados.');
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}
