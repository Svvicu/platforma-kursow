<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Course;

/** @var yii\web\View $this */
/** @var common\models\Lesson $model */
/** @var yii\widgets\ActiveForm $form */
$courses = Course::find()->all();
$courseList = ArrayHelper::map($courses, 'id', 'title');
?>



<div class="lesson-form">

    <?php $form = ActiveForm::begin([
    'id' => 'course-upload-form', // <-- Dodajemy ID
    'options' => ['enctype' => 'multipart/form-data']
]); ?>
    <input type="hidden" name="MAX_FILE_SIZE" value="2147483648" />

    <?= $form->field($model, 'course_id')->dropDownList(
        $courseList,
        ['prompt' => '--- Wybierz kurs ---']
    ) ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
    

    <?= $form->field($model, 'sort_order')->textInput() ?>

    <?= $form->field($model, 'is_free')->checkbox() ?>

    <?= $form->field($model, 'videoFile')->fileInput() ?>

    <div id="progress-container" class="mb-4" style="display: none;">
        <div class="d-flex justify-content-between mb-1 small text-muted">
            <span id="progress-status">Wysyłanie pliku...</span>
            <span id="progress-percent">0%</span>
        </div>
        <div class="progress" style="height: 20px;">
            <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%"></div>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$js = <<<JS
$('#course-upload-form').on('beforeSubmit', function(e) {
    var form = $(this);
    var formData = new FormData(form[0]);
    var fileInput = form.find('input[type="file"]')[0];

    // Jeśli wybrano plik, wysyłamy go przez AJAX z obsługą paska postępu
    if (fileInput && fileInput.files && fileInput.files.length > 0) {
        e.preventDefault();
        
        $('#progress-container').show();
        form.find('button[type="submit"]').prop('disabled', true).text('Wysyłanie...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            mimeType: "multipart/form-data",
            contentType: false,
            cache: false,
            processData: false,
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                        var loadedMB = (evt.loaded / (1024 * 1024)).toFixed(1);
                        var totalMB = (evt.total / (1024 * 1024)).toFixed(1);
                        
                        $('#progress-bar').css('width', percentComplete + '%').attr('aria-valuenow', percentComplete);
                        $('#progress-percent').text(percentComplete + '%');
                        $('#progress-status').text('Wysłano ' + loadedMB + ' MB z ' + totalMB + ' MB...');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                try {
                    var res = typeof response === 'object' ? response : JSON.parse(response);
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    } else {
                        window.location.reload();
                    }
                } catch(e) {
                    document.open();
                    document.write(response);
                    document.close();
                }
            },
            error: function() {
                alert('Wystąpił błąd podczas przesyłania danych.');
                form.find('button[type="submit"]').prop('disabled', false).text('Zapisz');
                $('#progress-container').hide();
            }
        });
        return false; 
    }
});
JS;
$this->registerJs($js);
?>