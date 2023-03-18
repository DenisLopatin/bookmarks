<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
        <div class="mb-3">
            <label class="form-label">Выберите тему</label>
            <select class="form-select" name="theme" aria-label="Выберите тему">
                <option value="mistake">Опечатка или ошибка на сайте</option>
                <option value="feedback">Связь с автором</option>
                <option value="other">Другое</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="feedback" class="form-label">Опишите ваше проблему</label>
            <textarea class="form-control" name="feedback" id="feedback" rows="3"></textarea>
        </div>
        <button
            class="btn btn-outline-success mb-2"
            type="submit"
        >
            Отправить
            <span class="badge bg-primary d-none d-sm-inline">Спасибо за обратную связь!</span>
        </button>
    </form>
</div>
