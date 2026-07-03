<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "lesson".
 *
 * @property int $id
 * @property int $course_id
 * @property string $title
 * @property string|null $content
 * @property int $sort_order
 *
 * @property Course $course
 */
class Lesson extends \yii\db\ActiveRecord
{
    public $videoFile; // Wirtualne pole na obiekt pliku wideo


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lesson';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['course_id', 'title', 'content', 'created_at', 'updated_at'], 'required'],
        [['course_id', 'sort_order', 'is_free', 'created_at', 'updated_at'], 'integer'],
        [['content'], 'string'],
        [['title', 'video'], 'string', 'max' => 255], // <-- dodane 'video' tutaj
        [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_id' => 'id']],
        [['videoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'mp4', 'maxSize' => 1024 * 1024 * 1024 * 2],    ];
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'course_id' => 'Course ID',
            'title' => 'Title',
            'content' => 'Content',
            'sort_order' => 'Sort Order',
            'is_free' => 'Darmowy podgląd (dostępna bez logowania)',
            'videoFile' => 'Plik wideo lekcji (Format MP4)',
        ];
    }
    public function getComments()
    {
        return $this->hasMany(Comment::class, ['lesson_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }
    /**
     * Gets query for [[Course]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

}
