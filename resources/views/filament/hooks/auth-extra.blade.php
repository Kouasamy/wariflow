@if (str_contains(request()->url(), 'login') || str_contains(request()->url(), 'register') || str_contains(request()->url(), 'password-reset'))
    <div class="auth-decor-strips">
        <div class="strip strip-green"></div>
        <div class="strip strip-blue"></div>
        <div class="strip strip-navy"></div>
    </div>
    
    <div class="premium-auth-image-side"></div>
@endif
