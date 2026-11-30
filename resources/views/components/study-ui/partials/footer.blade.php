<footer class="su-footer">
    <span>
        <i class="bi bi-shield-lock"></i>
        Confidential – for medical use only
    </span>

    <span>
        {{ now()->format('d M Y') }}
        · {{ config('app.name') }}
    </span>
</footer>