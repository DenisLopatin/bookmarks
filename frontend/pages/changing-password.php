<div class="row d-flex justify-content-center">
    <form class="col-12 col-lg-6" method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
        <div class="mb-3">
            <label for="password" class="form-label">Введите новый пароль</label>
            <input
                type="password"
                name="password"
                class="form-control"
                id="password"
                placeholder="Введите новый пароль"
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
        <button
            class="btn btn-outline-success"
            type="submit"
        >
            Применить
            <span class="badge bg-primary d-none d-sm-inline">Сменить пароль</span>
        </button>
        <?php if (isset($_GET['token'])): ?>
            <input
                type="hidden"
                name="token"
                value="<?= $_GET['token'] ?>"
            >
        <?php endif; ?>
    </form>
</div>
