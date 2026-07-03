<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Course;
use common\models\Lesson;
use common\models\Comment;

class CourseController extends Controller
{
public function actionView($id, $lesson_id = null)
{
    $course = Course::findOne(['id' => $id, 'status' => 1]);
    if ($course === null) {
        throw new \yii\web\NotFoundHttpException('Kurs nie istnieje.');
    }

    $lessons = $course->lessons;
    $activeLesson = null;
    if ($lesson_id) {
        $activeLesson = Lesson::findOne(['id' => $lesson_id, 'course_id' => $id]);
    } elseif (!empty($lessons)) {
        $activeLesson = $lessons[0];
    }

    // --- NOWA LOGIKA KOMENTARZY ---
    $newComment = new Comment();

    if ($activeLesson && !Yii::$app->user->isGuest) {
        if ($newComment->load(Yii::$app->request->post())) {
            $newComment->lesson_id = $activeLesson->id;
            $newComment->user_id = Yii::$app->user->id;
            $newComment->created_at = time();
            
            if ($newComment->save()) {
                // Odświeżamy stronę po zapisaniu, żeby wyczyścić formularz
                return $this->refresh('#comments-section');
            }
        }
    }
    // ------------------------------

    return $this->render('view', [
        'course' => $course,
        'lessons' => $lessons,
        'activeLesson' => $activeLesson,
        'newComment' => $newComment, // przekazujemy model formularza
    ]);
}
}