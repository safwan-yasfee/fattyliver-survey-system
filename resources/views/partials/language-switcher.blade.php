<div class="app-language-switcher">

    <i class="bi bi-globe2 language-icon"></i>

    <form method="POST"
          action="{{ route('language.switch', 'en') }}">
        @csrf

        <button type="submit"
                class="language-btn
                {{ app()->getLocale() === 'en' ? 'selected' : '' }}"
                aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">
            English
        </button>

    </form>

    <form method="POST"
          action="{{ route('language.switch', 'bn') }}">
        @csrf

        <button type="submit"
                class="language-btn
                {{ app()->getLocale() === 'bn' ? 'selected' : '' }}"
                aria-pressed="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}">
            বাংলা
        </button>

    </form>

</div>