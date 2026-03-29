@if (str_contains(request()->url(), 'login') || str_contains(request()->url(), 'register') || str_contains(request()->url(), 'password-reset'))
    <div class="auth-mesh-bg"></div>
@endif
