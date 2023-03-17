<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
        <div class="text-end">
            <a class="text-decoration-none text-info" href="/password-recover">Забыли пароль?</a>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Электронная почта</label>
            <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="Введите адрес электронной почты"
                required
            >
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input
                type="password"
                name="password"
                class="form-control"
                id="password"
                placeholder="Введите пароль"
                required
            >
        </div>
        <button
            class="btn btn-outline-success mb-2"
            type="submit"
        >
            Войти
            <span class="badge bg-primary d-none d-sm-inline">Авторизуйтесь в системе</span>
        </button>
        <a
            class="btn btn-outline-warning mb-2"
            href="/registration"
        >
            Зарегистрироваться <span class="badge bg-danger d-none d-sm-inline">У вас еще нет аккаунта?</span>
        </a>
    </form>
</div>
