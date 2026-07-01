<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%course}}`.
 */
class m260701_143352_create_course_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->createTable('{{%course}}', [
        'id' => $this->primaryKey(),
        'title' => $this->string()->notNull(),
        'slug' => $this->string()->notNull()->unique(),
        'description' => $this->text(),
        'price' => $this->decimal(10, 2)->notNull()->defaultValue(0.00),
        'status' => $this->integer()->notNull()->defaultValue(0), // 0-szkic, 1-opublikowany
        'created_at' => $this->integer()->notNull(),
        'updated_at' => $this->integer()->notNull(),
    ]);
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%course}}');
    }
}
