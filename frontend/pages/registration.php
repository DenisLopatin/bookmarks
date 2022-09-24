<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="/registration">
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input
                type="text"
                name="name"
                class="form-control"
                id="name"
                placeholder="Введите ваше имя"
                required
                value="<?= $_SESSION['registration_data']['name'] ?? '' ?>"
            >
        </div>
        <div class="mb-3">
            <label for="surname" class="form-label">Фамилия</label>
            <input
                type="text"
                name="surname"
                class="form-control"
                id="surname"
                placeholder="Введите вашу фамилию"
                required
                value="<?= $_SESSION['registration_data']['surname'] ?? '' ?>"
            >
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
                value="<?= $_SESSION['registration_data']['email'] ?? '' ?>"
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
        <div class="mb-3">
            <label for="password_repeat" class="form-label">Повторите пароль</label>
            <input
                type="password"
                name="password_repeat"
                class="form-control"
                id="password_repeat"
                placeholder="Повторите пароль"
                required
            >
        </div>
        <button type="submit" class="btn btn-outline-success">
            Зарегистрироваться
            <span class="badge bg-primary d-none d-sm-inline">Зарегистрируйтесь в системе</span>
        </button>
        <a
            class="btn btn-outline-warning md-0 ms-md-2 mt-2 mt-md-0 d-block d-md-inline-block"
            href="login"
        >
            Войти <span class="badge bg-danger d-none d-sm-inline">У вас есть аккаунт?</span>
        </a>
    </form>
</div>
