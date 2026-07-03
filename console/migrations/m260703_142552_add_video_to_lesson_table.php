<?php

use yii\db\Migration;

class m260703_142552_add_video_to_lesson_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('{{%lesson}}', 'video', $this->string()->null());
}

public function safeDown()
{
    $this->dropColumn('{{%lesson}}', 'video');
}

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260703_142552_add_video_to_lesson_table cannot be reverted.\n";

        return false;
    }
    */
}
