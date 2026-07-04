<?php

namespace backend\controllers;

use Yii; 
use common\models\Lesson;
use backend\models\LessonSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\Url;

/**
 * LessonController implements the CRUD actions for Lesson model.
 */
class LessonController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Lesson models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LessonSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Lesson model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Lesson model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        set_time_limit(1800); // Zdjęcie limitu czasu dla dużych plików
        $model = new \common\models\Lesson();

        if (Yii::$app->request->isPost) {
            $chunkIndex = Yii::$app->request->post('chunkIndex');
            $totalChunks = Yii::$app->request->post('totalChunks');
            $fileGuid = Yii::$app->request->post('fileGuid');
            $originalName = Yii::$app->request->post('fileName');
            
            if ($chunkIndex !== null) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $tempDir = Yii::getAlias('@frontend/web/videos/temp/') . $fileGuid . '/';
                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0777, true);
                }

                $chunkFile = $_FILES['videoChunk']['tmp_name'];
                move_uploaded_file($chunkFile, $tempDir . $chunkIndex);

                // Jeśli to NIE JEST ostatni kawałek, informujemy JS, że ma wysyłać dalej
                if ($chunkIndex < $totalChunks - 1) {
                    return ['success' => true, 'status' => 'chunk_saved'];
                }

                // Ostatni kawałek - scalanie pliku
                if ($chunkIndex == $totalChunks - 1) {
                    $finalFileName = time() . '_' . uniqid() . '.' . $ext;
                    $finalPath = Yii::getAlias('@frontend/web/videos/') . $finalFileName;
                    
                    $outputFile = fopen($finalPath, 'wb');
                    for ($i = 0; $i < $totalChunks; $i++) {
                        $chunkPath = $tempDir . $i;
                        if (file_exists($chunkPath)) {
                            $chunkContent = file_get_contents($chunkPath);
                            fwrite($outputFile, $chunkContent);
                            unlink($chunkPath);
                        }
                    }
                    fclose($outputFile);
                    @rmdir($tempDir);

                    // Załaduj dane formularza i zapisz model
                    $model->load(Yii::$app->request->post());
                    $model->video = $finalFileName;
                    if ($model->save()) {
                        return [
                            'success' => true,
                            'redirectUrl' => \yii\helpers\Url::to(['view', 'id' => $model->id])
                        ];
                    } else {
                        $errors = implode(', ', \yii\helpers\ArrayHelper::getColumn($model->getErrors(), 0));
                        return ['success' => false, 'error' => 'Błąd walidacji bazy: ' . $errors];
                    }
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        set_time_limit(1800);
        $model = $this->findModel($id);
        $oldVideo = $model->video;

        if (Yii::$app->request->isPost) {
            $chunkIndex = Yii::$app->request->post('chunkIndex');
            $totalChunks = Yii::$app->request->post('totalChunks');
            $fileGuid = Yii::$app->request->post('fileGuid');
            $originalName = Yii::$app->request->post('fileName');
            
            if ($chunkIndex !== null) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $tempDir = Yii::getAlias('@frontend/web/videos/temp/') . $fileGuid . '/';
                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0777, true);
                }

                $chunkFile = $_FILES['videoChunk']['tmp_name'];
                move_uploaded_file($chunkFile, $tempDir . $chunkIndex);

                if ($chunkIndex < $totalChunks - 1) {
                    return ['success' => true, 'status' => 'chunk_saved'];
                }

                if ($chunkIndex == $totalChunks - 1) {
                    $finalFileName = time() . '_' . uniqid() . '.' . $ext;
                    $finalPath = Yii::getAlias('@frontend/web/videos/') . $finalFileName;
                    
                    $outputFile = fopen($finalPath, 'wb');
                    for ($i = 0; $i < $totalChunks; $i++) {
                        $chunkPath = $tempDir . $i;
                        if (file_exists($chunkPath)) {
                            $chunkContent = file_get_contents($chunkPath);
                            fwrite($outputFile, $chunkContent);
                            unlink($chunkPath);
                        }
                    }
                    fclose($outputFile);
                    @rmdir($tempDir);

                    $model->load(Yii::$app->request->post());
                    $model->video = $finalFileName;
                    // Opcjonalnie: usuń stary plik wideo z dysku, jeśli istniał
                    if ($oldVideo && file_exists(Yii::getAlias('@frontend/web/videos/') . $oldVideo)) {
                        @unlink(Yii::getAlias('@frontend/web/videos/') . $oldVideo);
                    }

                    if ($model->save()) {
                        return [
                            'success' => true,
                            'redirectUrl' => \yii\helpers\Url::to(['view', 'id' => $model->id])
                        ];
                    } else {
                        $errors = implode(', ', \yii\helpers\ArrayHelper::getColumn($model->getErrors(), 0));
                        return ['success' => false, 'error' => 'Błąd edycji w bazie: ' . $errors];
                    }
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Lesson model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Lesson model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Lesson the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lesson::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}