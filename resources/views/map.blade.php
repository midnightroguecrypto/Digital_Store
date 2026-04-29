@extends('layouts.app')

@section('content')
<main>

    <section class="contacts-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">КОНТАКТЫ</h1>
                    <p class="lead">Мы всегда на связи! Быстро ответим на ваши вопросы</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">

                <!-- Блок с контактами (слева) -->
                <div class="col-lg-4">
                    <div class="contact-info-card">
                        <h3 class="mb-4">СВЯЖИТЕСЬ С НАМИ</h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-headset"></i>
                            </div>
                            <div class="contact-details">
                                <h5>ТЕХНИЧЕСКАЯ ПОДДЕРЖКА</h5>
                                <p>24/7 онлайн-поддержка</p>
                                <a href="tel:+74951234567" class="text-decoration-none">+7 (495) 123-45-67</a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h5>EMAIL ДЛЯ СВЯЗИ</h5>
                                <p>support@digitalstore.ru</p>
                                <p>sales@digitalstore.ru</p>
                                <small class="text-muted">Ответ в течение 2-х часов</small>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-chat-dots"></i>
                            </div>
                            <div class="contact-details">
                                <h5>МЕССЕНДЖЕРЫ</h5>
                                <p>Telegram: @digital_store</p>
                                <p>WhatsApp: +7 (495) 123-45-67</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="contact-details">
                                <h5>ВРЕМЯ ОТВЕТА</h5>
                                <p>Пн-Пт: 9:00 - 21:00 (онлайн-чат)</p>
                                <p>Сб-Вс: 10:00 - 18:00 (email)</p>
                                <p class="text-success mt-2">✓ Круглосуточная авто-доставка лицензий</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Карта и как добраться (справа) -->
                <div class="col-lg-8">
                    <div class="map-card">
                        <div class="map-wrapper">
                            <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A8d4e9e2c27e851b29da9e9e465b42c46392460949ba24db0e9beccd98a55b5eb&amp;source=constructor" 
                                    width="100%" 
                                    height="400" 
                                    frameborder="0">
                            </iframe>
                        </div>
                        
                        <div class="map-info mt-4">
                            <h5 class="mb-3">КАК ДОБРАТЬСЯ ДО ОФИСА</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="transport-item">
                                        <i class="bi bi-geo-alt text-primary"></i>
                                        <p>Метро "Спортивная"<br>выход к ул. Спортивная, 15</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="transport-item">
                                        <i class="bi bi-bus-front text-primary"></i>
                                        <p>Автобус №15, 23, 45<br>остановка "Спорт Сити"</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="transport-item">
                                        <i class="bi bi-p-square text-primary"></i>
                                        <p>Парковка для клиентов<br>вход со стороны двора</p>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Внимание:</strong> Приезжайте по предварительной записи. Онлайн-покупки доступны 24/7!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Блок с отзывами о поддержке -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <i class="bi bi-trophy fs-1 text-primary"></i>
                    <h5 class="mt-2">Более 10 000 клиентов</h5>
                    <small class="text-muted">доверяют нам</small>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="bi bi-star-fill fs-1 text-warning"></i>
                    <h5 class="mt-2">4.9 из 5 средняя оценка</h5>
                    <small class="text-muted">по отзывам покупателей</small>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="bi bi-lightning-charge fs-1 text-primary"></i>
                    <h5 class="mt-2">Мгновенная доставка</h5>
                    <small class="text-muted">ключей и файлов после оплаты</small>
                </div>
            </div>
        </div>
    </section>

</main>
@endsection

