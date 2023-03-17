<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
        <div class="mb-3">
            <label for="email" class="form-label">Ваша электронная почта</label>
            <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="Введите адрес электронной почты"
                required
            >
        </div>
        <button
            class="btn btn-outline-success mb-2"
            type="submit"
        >
            Отправить
            <span class="badge bg-primary d-none d-sm-inline">Восстановить пароль</span>
        </button>
        <a
            class="btn btn-outline-warning mb-2"
            href="/login"
        >
            Войти <span class="badge bg-danger d-none d-sm-inline">Авторизуйтесь в системе</span>
        </a>
    </form>
</div>
