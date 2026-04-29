<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аккаунт заблокирован</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .ban-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .ban-header {
            background: linear-gradient(135deg, #dc3545, #c82333);
            padding: 30px;
            text-align: center;
        }
        .ban-icon {
            font-size: 80px;
            color: white;
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-15px); }
            75% { transform: translateX(15px); }
        }
        .ban-body {
            padding: 40px;
            text-align: center;
        }
        .ban-title {
            font-size: 32px;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .ban-message {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 30px;
        }
        .support-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="ban-card">
                    <div class="ban-header">
                        <i class="bi bi-shield-slash ban-icon"></i>
                    </div>
                    <div class="ban-body">
                        <h1 class="ban-title">ДОСТУП ЗАБЛОКИРОВАН</h1>
                        <div class="ban-message">
                            <p>Ваш аккаунт был заблокирован администратором сайта.</p>
                            <p class="mb-0">Вы не можете совершать покупки и пользоваться функционалом сайта.</p>
                        </div>
                        
                        <div class="support-info">
                            <i class="bi bi-envelope fs-4 text-primary"></i>
                            <h5 class="mt-2">Свяжитесь с нами</h5>
                            <p class="mb-0">Если вы считаете, что это ошибка, напишите нам:</p>
                            <a href="mailto:support@yourstore.com" class="text-decoration-none">
                                support@yourstore.com
                            </a>
                        </div>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg w-100">
                                <i class="bi bi-box-arrow-right me-2"></i>Выйти из аккаунта
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>