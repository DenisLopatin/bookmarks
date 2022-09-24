<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="/login">
        <div class="text-end">
            <a class="text-decoration-none text-info" href="/recover">Забыли пароль?</a>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Электронная почта</label>
            <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="Введите адрес электронной почты"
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
            >
        </div>
        <button
            class="btn btn-outline-success"
            type="submit"
        >
            Войти
            <span class="badge bg-primary d-none d-sm-inline">Авторизуйтесь в системе</span>
        </button>
        <a
            class="btn btn-outline-warning md-0 ms-md-2 mt-2 mt-md-0 d-block d-md-inline-block"
            href="/registration"
        >
            Зарегистрироваться <span class="badge bg-danger d-none d-sm-inline">У вас еще нет аккаунта?</span>
        </a>
    </form>
</div>
