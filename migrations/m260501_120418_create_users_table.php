<?php

use yii\db\Migration;

class m260501_120418_create_users_table extends Migration
{
    public function up()
    {
        $this->createTable('user', [
            'id'       => $this->primaryKey(),
            'imie'     => $this->string(100)->notNull(),
            'email'    => $this->string(255)->notNull()->unique(),
            'haslo'    => $this->string(255)->notNull(),
            'auth_key' => $this->string(32)->notNull()->defaultValue(''),
        ]);

        $this->insert('user', [
            'imie'     => 'Admin',
            'email'    => 'admin@test.pl',
            'haslo'    => '$2y$13$bGVzdDEyMw==.hash',
            'auth_key' => 'randomauthkey1234567890123456',
        ]);
    }

    public function down()
    {
        $this->dropTable('user');
    }
}