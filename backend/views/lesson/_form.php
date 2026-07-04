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
        'id' => 'course-upload-form',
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
            <span id="progress-status">Przygotowanie pliku...</span>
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
    e.preventDefault();
    var form = $(this);
    var fileInput = form.find('input[type="file"]')[0];

    // Jeśli nie wybrano pliku wideo, pozwól Yii wysłać formularz w tradycyjny sposób
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        return true;
    }

    var file = fileInput.files[0];
    var chunkSize = 10 * 1024 * 1024; // Rozmiar kawałka: 10 MB
    var totalChunks = Math.ceil(file.size / chunkSize);
    var currentChunk = 0;
    
    // Generujemy unikalne ID przesyłania
    var fileGuid = Math.random().toString(36).substring(2) + Date.now().toString(36);

    $('#progress-container').show();
    form.find('button[type="submit"]').prop('disabled', true).text('Wysyłanie kawałkowe...');

    function uploadChunk() {
        var start = currentChunk * chunkSize;
        var end = Math.min(start + chunkSize, file.size);
        var blob = file.slice(start, end);

        var formData = new FormData();
        formData.append('videoChunk', blob);
        formData.append('chunkIndex', currentChunk);
        formData.append('totalChunks', totalChunks);
        formData.append('fileName', file.name);
        formData.append('fileGuid', fileGuid);

        // Dodaj token CSRF wymagany przez Yii2
        var csrfParam = yii.getCsrfParam ? yii.getCsrfParam() : '_csrf-backend';
        var csrfToken = yii.getCsrfToken ? yii.getCsrfToken() : $('meta[name="csrf-token"]').attr('content');
        formData.append(csrfParam, csrfToken);

        // Przy pierwszym kawałku (index 0) dołączamy resztę pól tekstowych z formularza
        if (currentChunk === 0) {
            var formSerialized = form.serializeArray();
            $.each(formSerialized, function(i, field) {
                formData.append(field.name, field.value);
            });
        }

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            cache: false,
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        // Obliczamy całkowity postęp na podstawie aktualnego kawałka i postępu w jego obrębie
                        var chunkProgress = evt.loaded / evt.total;
                        var totalProgress = ((currentChunk + chunkProgress) / totalChunks) * 100;
                        var percentComplete = Math.round(totalProgress);
                        
                        var loadedMB = ((start + evt.loaded) / (1024 * 1024)).toFixed(1);
                        var totalMB = (file.size / (1024 * 1024)).toFixed(1);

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
                    
                    if (res.success === false) {
                        alert('Błąd serwera: ' + res.error);
                        resetForm();
                        return;
                    }

                    if (res.status === 'chunk_saved') {
                        // Kawałek zapisany poprawnie, przejdź do kolejnego
                        currentChunk++;
                        if (currentChunk < totalChunks) {
                            uploadChunk();
                        }
                        return;
                    }

                    // Jeśli to był ostatni kawałek i mamy przekierowanie
                    if (res.success === true && (res.redirectUrl || res.redirect)) {
                        window.location.href = res.redirectUrl || res.redirect;
                    }
                } catch(e) {
                    // Blokujemy przeładowanie strony! Wyświetlamy błąd w konsoli i alert
                    console.error("Surowa odpowiedź serwera:", response);
                    alert('Błąd parsowania odpowiedzi serwera. Sprawdź konsolę (F12 -> Console).');
                    resetForm();
                }
            },
            error: function() {
                alert('Wystąpił błąd podczas przesyłania pakietu danych.');
                resetForm();
            }
        });
    }

    function resetForm() {
        form.find('button[type="submit"]').prop('disabled', false).text('Save');
        $('#progress-container').hide();
    }

    // Uruchamiamy pętlę przesyłania od pierwszego kawałka
    uploadChunk();
    return false; 
});
JS;
$this->registerJs($js);
?>