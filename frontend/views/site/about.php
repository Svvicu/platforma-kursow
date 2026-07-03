<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'O platformie';
?>

<style>
    .about-header {
        background-color: #242423;
        color: #e8eddf;
        padding: 50px 30px;
        border-radius: 12px;
        border-bottom: 5px solid #f5cb5c;
    }
    .about-header h1 { color: #fff !important; font-weight: 800; }
    
    .info-box {
        background-color: var(--bs-card-bg);
        border: 1px solid #cfdbd5;
        border-radius: 10px;
        padding: 25px;
    }
    [data-bs-theme="dark"] .info-box {
        border-color: #333533;
    }
</style>

<div class="site-about py-4">
    <div class="about-header text-center mb-5 shadow-sm">
        <h1 class="display-5 mb-2"><?= Html::encode($this->title) ?></h1>
        <p class="lead text-muted-custom" style="color: #cfdbd5;">Dowiedz się więcej o naszej misji i technologii, która napędza Twoją edukację.</p>
    </div>

    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-box h-100 shadow-sm">
                    <h3 class="fw-bold mb-3" style="color: var(--bs-heading-color);">🎯 Nasza Misja</h3>
                    <p style="color: var(--bs-body-color); line-height: 1.7;">
                        Stworzyliśmy tę platformę, aby dostarczać najwyższej jakości wiedzę w sposób prosty, intuicyjny i dostępny dla każdego, o każdej porze. Wierzymy, że nowoczesna edukacja powinna opierać się na materiałach wideo wysokiej jakości oraz praktycznych projektach.
                    </p>
                    <p style="color: var(--bs-body-color); line-height: 1.7;">
                        Niezależnie od tego, czy dopiero stawiasz pierwsze kroki, czy chcesz podnieść swoje kwalifikacje zawodowe – znajdziesz tutaj ścieżki edukacyjne, które pozwolą Ci osiągnąć zamierzone cele.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box h-100 shadow-sm">
                    <h3 class="fw-bold mb-3" style="color: var(--bs-heading-color);">💻 Technologia i Funkcje</h3>
                    <ul class="list-unstyled mt-3" style="color: var(--bs-body-color); line-height: 2;">
                        <li>🚀 <strong>Szybki odtwarzacz:</strong> Płynne oglądanie lekcji wideo bez zacięć.</li>
                        <li>🌓 <strong>Tryb nocny:</strong> Komfortowa nauka po zmroku dzięki pełnej integracji Light/Dark mode.</li>
                        <li>💬 <strong>Sekcja dyskusji:</strong> Zadawaj pytania bezpośrednio pod lekcjami i wymieniaj się wiedzą.</li>
                        <li>📈 <strong>Zapis postępów:</strong> Twoje konto pamięta, na której lekcji skończyłeś naukę.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>