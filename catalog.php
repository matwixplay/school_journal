<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <script src="assets/js/bootstrap.bundle.js"></script>
    <title>Document</title>
</head>
<body>
<?php
include 'header.php';
?>
<div class="container">
    <div class="text text-center">
        <h1  style="margin: 50px 0 0 0;">Каталог товаров</h1>
    </div>
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center" style="margin: 20px 0 20px 0;">
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="margin: 0 10px 0 0;"">
                    Сортировать
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Название А-Я</a></li>
                    <li><a class="dropdown-item" href="#">Название Я-А</a></li>
                    <li><a class="dropdown-item" href="#">Цена ></a></li>
                    <li><a class="dropdown-item" href="#">Цена <</a></li>
                    <li><a class="dropdown-item" href="#">Дата ></a></li>
                    <li><a class="dropdown-item" href="#">Дата <</a></li>
                </ul>
            </div>
            <a class="btn btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">Поиск</a>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-2">
                    <img src="/assets/img/8nymkq8tq9039yorf8xzlyl38jt7b0b1.png" class="img-fluid rounded-start" alt="..." style="width: 10rem;">
                </div>
                <div class="col-md-2">
                    <div class="card-body">
                        <h5 class="card-title">Заголовок карточки</h5>
                    </div>
                </div>
                <div class="col-md-6">
                    <p class="card-text">Это более широкая карточка с поддерживающим текстом ниже как естественным введением к дополнительному содержимому. Это содержимое немного длиннее.</p>
                </div>
                <div class="col-md-2">
                    <p>50 000 руб</p>
                    <a href="#" class="btn btn-primary">Купить</a>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include 'footer.php';
?>
