<?php header('HTTP/1.1 500 Internal Server Error'); ?>

<div class="alert bg-danger ff-text" role="alert">
    <h4 class="alert-heading"> <i class="bi bi-exclamation-octagon"></i> Что-то пошло не так...</h4>
    <p>
        Данные не верны или не могут быть обработаны. Вам необходимо воспользоваться формой обратной связи
        и сообщить об ошибке, указав все необходимые данные. Вы можете проигнорировать это сообщение и вернуться
        на главную страницу сайта.
    </p>
    <hr>
    <div class="d-flex justify-content-between align-items-center">
        <p class="mb-0">Статус ответа - 500</p>
        <a class="btn btn-outline-light" href="/">Домой</a>
    </div>
</div>

<h2 class="error-status text-center cssanimation hu__hu__" data-animation="status-code">
    <span class="ff-header">500</span>
</h2>
