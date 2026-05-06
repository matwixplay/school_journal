@extends('layouts.app')

@section('content')
    <style>
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('/assets/img/iew.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.5) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .hero-buttons .btn {
            margin: 0.5rem;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .info-cards {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .card-custom {
            position: relative;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            min-height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(0,0,0,0.2);
        }

        .card-custom .card-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .card-custom .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .card-custom .card-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            padding: 30px;
        }

        .card-custom h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .card-custom p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .footer {
            background: #212529;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
    </style>

    <!-- Hero секция с фоном -->
    <div class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Школьный журнал</h1>
            <p class="hero-subtitle">Современная система учета успеваемости и посещаемости</p>

            <div class="hero-buttons">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary">Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-success">Зарегистрироваться</a>
                @else
                    <a href="{{ route('diary') }}" class="btn btn-primary">Перейти в дневник</a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Информационные карточки -->
    <div class="info-cards">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card-custom">
                        <img src="/assets/img/diary-card.jpeg" class="card-bg" alt="Дневник">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h4>Электронный дневник</h4>
                            <p>Все оценки и посещаемость в одном месте</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-custom">
                        <img src="/assets/img/teacher-card.jpg" class="card-bg" alt="Учитель">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h4>Удобно учителям</h4>
                            <p>Быстрое выставление оценок и контроль успеваемости</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card-custom">
                        <img src="/assets/img/stats-card.jpg" class="card-bg" alt="Статистика">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <h4>Статистика</h4>
                            <p>Анализ успеваемости и посещаемости</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Информация о студенте -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="alert alert-info shadow-sm">
                    <h4 class="mb-2">Студент</h4>
                    <p class="mb-0"><strong>Поздеев Матвей</strong></p>
                    <p class="mb-0">Группа: <strong>ДИС 233.3/21</strong></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Футер -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">© 2026 Школьный журнал</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Поздеев Матвей | ДИС 233.3/21</p>
                </div>
            </div>
            <hr class="my-2" style="border-color: rgba(255,255,255,0.2);">
            <div class="text-center">
                <small>Система учета успеваемости и посещаемости</small>
            </div>
        </div>
    </div>
@endsection
