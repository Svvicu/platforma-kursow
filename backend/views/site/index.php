<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Panel Administratora';
?>

<style>
    .backend-home {
        padding: 30px 0;
    }
    .jumbotron-custom {
        background-color: #242423;
        color: #e8eddf; /* W banerze zostawiamy jasny tekst, bo baner jest zawsze ciemny */
        padding: 40px;
        border-radius: 8px;
        border-bottom: 4px solid #f5cb5c;
    }
    .nav-card {
        border: 1px solid #cfdbd5;
        border-radius: 8px;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        /* Zamiast #fff używamy domyślnego tła karty z Bootstrapa, które w trybie nocnym ściemnieje automatycznie */
        background-color: var(--bs-card-bg); 
    }
    .nav-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        border-color: #f5cb5c;
    }
    .card-title-custom {
        /* Używamy systemowego koloru nagłówków, który jest jasny w dark mode i ciemny w light mode */
        color: var(--bs-heading-color); 
    }
    .card-icon {
        font-size: 3.5rem;
        color: var(--bs-body-color);
        margin-bottom: 15px;
    }
    .nav-card:hover .card-icon {
        color: #f5cb5c;
    }
    .btn-backend {
        background-color: #242423;
        color: #f5cb5c;
        font-weight: bold;
        border: none;
    }
    .btn-backend:hover {
        background-color: #333533;
        color: #f5cb5c;
    }
</style>

<div class="backend-home site-index">

    <div class="jumbotron-custom text-center mb-5 shadow-sm">
        <h1 class="display-4 fw-bold">Witaj w Panelu CMS!</h1>
        <p class="lead mt-2 text-muted-custom" style="color: #cfdbd5;">Zarządzaj swoimi kursami, lekcjami oraz plikami multimedialnymi z jednego miejsca.</p>
    </div>

    <div class="body-content">
        <div class="row justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card h-100 shadow-sm text-center nav-card p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-icon">🎓</div>
                            <h3 class="card-title fw-bold" style="color: #242423;">Kursy</h3>
                            <p class="card-text text-muted px-3 mt-3">
                                Twórz nowe programy szkoleniowe, edytuj opisy, ustalaj ceny oraz przypisuj profesjonalne okładki graficzne do swoich kursów.
                            </p>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="<?= Url::to(['/course/index']) ?>" class="btn btn-backend btn-lg py-2">
                                Przejdź do Kursów &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card h-100 shadow-sm text-center nav-card p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-icon">🎥</div>
                            <h3 class="card-title fw-bold" style="color: #242423;">Lekcje</h3>
                            <p class="card-text text-muted px-3 mt-3">
                                Zarządzaj spisem treści wewnątrz kursów. Wgrywaj pliki wideo (aż do 2GB), twórz opisy lekcji oraz decyduj, które materiały są darmowe.
                            </p>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="<?= Url::to(['/lesson/index']) ?>" class="btn btn-backend btn-lg py-2">
                                Przejdź do Lekcji &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>