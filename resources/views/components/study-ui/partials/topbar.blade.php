<header class="su-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button"
                class="btn btn-light d-lg-none"
                data-bs-toggle="offcanvas"
                data-bs-target="#suSidebar"
                aria-label="Open navigation">
            <i class="bi bi-list"></i>
        </button>

        <span class="su-top-title text-secondary">
            <i class="bi bi-hospital me-2"></i>
            Clinical study workspace
        </span>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
        <label for="suLanguage" class="visually-hidden">
            Language
        </label>

        <select id="suLanguage"
                class="form-select form-select-sm su-language">
            <option value="en">English</option>
            <option value="bn">বাংলা</option>
        </select>

        <div class="su-user">
            <strong>{{ auth()->user()->name }}</strong>

            <span class="badge text-bg-light">
                {{ ucfirst($role) }}
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                <span data-en="Logout" data-bn="লগআউট">
                    Logout
                </span>
            </button>
        </form>
    </div>
</header>