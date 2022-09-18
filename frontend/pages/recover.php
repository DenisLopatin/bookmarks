<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="recover">
        <div class="mb-3">
            <label for="email" class="form-label">Ваша электронная почта</label>
            <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="Введите адрес электронной почты"
            >
        </div>
        <button
            class="btn btn-outline-success"
            type="submit"
        >
            Отправить
            <span class="badge bg-primary d-none d-sm-inline">Восстановить пароль</span>
        </button>
        <a
            class="btn btn-outline-warning md-0 ms-md-2 mt-2 mt-md-0 d-block d-md-inline-block"
            href="/login"
        >
            Войти <span class="badge bg-danger d-none d-sm-inline">Авторизуйтесь в системе</span>
        </a>
    </form>
</div>
