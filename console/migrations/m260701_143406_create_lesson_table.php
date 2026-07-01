<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%lesson}}`.
 */
class m260701_143406_create_lesson_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->createTable('{{%lesson}}', [
        'id' => $this->primaryKey(),
        'course_id' => $this->integer()->notNull(),
        'title' => $this->string()->notNull(),
        'content' => $this->text(), // tu może być tekst lub link do wideo
        'sort_order' => $this->integer()->notNull()->defaultValue(0),
    ]);

    // Dodajemy klucz obcy relacji z tabelą course
    $this->addForeignKey(
        'fk-lesson-course_id',
        '{{%lesson}}',
        'course_id',
        '{{%course}}',
        'id',
        'CASCADE'
    );
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%lesson}}');
    }
}
