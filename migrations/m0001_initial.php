<?php

use dwi\core\Application;

class m0001_initial
{
    public function up()
    {
        $db = Application::$app->db->pdo;

        $SQL = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL,
            firstname VARCHAR(255) NOT NULL,
            lastname VARCHAR(255) NOT NULL,
            status INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=INNODB;";

        $db->exec($SQL);
    }

    public function down()
    {
        $db = Application::$app->db->pdo;

        $SQL = "DROP TABLE IF EXISTS users";

        $db->exec($SQL);
    }

}
