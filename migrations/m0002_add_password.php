<?php

use dwi\core\Application;

class m0002_add_password
{
    public function up()
    {
        $db = Application::$app->db->pdo;

        $SQL = ("ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL AFTER email");

        $db->exec($SQL);
    }

    public function down()
    {
        $db = Application::$app->db->pdo;

        $SQL = "ALTER TABLE users DROP COLUMN password";

        $db->exec($SQL);
    }
}
