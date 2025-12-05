<?php
class Database
{
    public $connection;
    public function __construct($config, $username = 'root', $password = '')
    {
        $dns = "mysql:" . http_build_query($config, '', ';');
        $this->connection = new PDO($dns, $username, $password);
    }
    public function query($query)
    {
        $statement = $this->connection->prepare($query);

        $statement->execute();

        return  $statement;
    }
}
