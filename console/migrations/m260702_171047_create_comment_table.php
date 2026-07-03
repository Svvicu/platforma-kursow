<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%comment}}`.
 */
class m260702_171047_create_comment_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->createTable('{{%comment}}', [
        'id' => $this->primaryKey(),
        'lesson_id' => $this->integer()->notNull(),
        'user_id' => $this->integer()->notNull(),
        'content' => $this->text()->notNull(),
        'created_at' => $this->integer()->notNull(),
    ]);

    // Relacja z lekcją (jeśli usuwamy lekcję -> usuwamy komentarze)
    $this->addForeignKey(
        'fk-comment-lesson_id',
        '{{%comment}}',
        'lesson_id',
        '{{%lesson}}',
        'id',
        'CASCADE'
    );

    // Relacja z użytkownikiem (jeśli usuwamy użytkownika -> usuwamy komentarze)
    $this->addForeignKey(
        'fk-comment-user_id',
        '{{%comment}}',
        'user_id',
        '{{%user}}',
        'id',
        'CASCADE'
    );
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%comment}}');
    }
}
