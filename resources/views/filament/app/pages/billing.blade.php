<x-filament-panels::page>
    <div style="max-width: 1400px; margin: 0 auto; padding-bottom: 5rem;">
        {{-- Header Section --}}
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 style="font-size: 3.5rem; font-weight: 900; color: #fff; line-height: 1.2; margin-bottom: 1rem;">
                Propulsez votre <span style="color: #34d399;">Business</span>
            </h2>
            <p style="font-size: 1.25rem; color: #9ca3af; max-width: 800px; margin: 0 auto;">
                Choisissez le plan idéal pour gérer vos finances avec une fluidité inégalée.
            </p>
        </div>

        {{-- Trial Banner --}}
        @php 
            $tenant = \tenant(); 
            $hasActiveTrial = $tenant->trial_ends_at && $tenant->trial_ends_at->isFuture();
        @endphp
        <div style="max-width: 1000px; margin: 0 auto 4rem auto; padding: 0 1rem;">
            @if($hasActiveTrial)
                <div class="hero-banner" style="display: flex; align-items: center; justify-content: space-between; padding: 2.5rem; border-radius: 2rem; border: 1px solid rgba(52,211,153,0.3); background: linear-gradient(135deg, rgba(52,211,153,0.1), rgba(52,211,153,0.02));">
                    <div style="display: flex; align-items: center; gap: 2rem;">
                        <div style="padding: 1rem; background: rgba(52,211,153,0.2); border-radius: 1.5rem;">
                            <x-heroicon-o-sparkles style="width: 48px; height: 48px; color: #34d399;" />
                        </div>
                        <div>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #fff;">Accès Premium Actif</h3>
                            <p style="color: #9ca3af; font-size: 1.125rem;">{{ $this->getTrialDaysLeft() }} jours d'essai restants.</p>
                        </div>
                    </div>
                </div>
            @elseif(!$tenant->subscribed('default'))
                <div style="display: flex; align-items: center; gap: 2rem; padding: 2.5rem; border-radius: 2rem; background: rgba(244,63,94,0.1); border-left: 8px solid #f43f5e;">
                    <div style="padding: 1rem; background: rgba(244,63,94,0.2); border-radius: 1.5rem;">
                        <x-heroicon-o-lock-closed style="width: 48px; height: 48px; color: #f43f5e;" />
                    </div>
                    <div>
                        <h3 style="font-size: 1.75rem; font-weight: 700; color: #fff;">Fin de l'essai gratuit</h3>
                        <p style="color: #d1d5db; font-size: 1.125rem;">Veuillez choisir un plan pour continuer.</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Plans Grid - FORCED HORIZONTAL --}}
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; align-items: stretch; padding: 0 1rem;">
            @foreach(config('billing.plans') as $key => $plan)
                <div class="premium-card" style="position: relative; padding: 3rem; border-radius: 3rem; display: flex; flex-direction: column; height: 100%; @if($key === 'premium') border: 2px solid rgba(52,211,153,0.5); box-shadow: 0 20px 40px rgba(52,211,153,0.1); @endif">
                    @if($key === 'premium')
                        <div class="premium-badge" style="position: absolute; top: -1.25rem; left: 50%; transform: translateX(-50%); padding: 0.5rem 1.5rem; border-radius: 9999px; font-weight: 900; font-size: 0.75rem; color: #000; white-space: nowrap;">
                            POPULAIRE
                        </div>
                    @endif

                    <div style="margin-bottom: 2.5rem;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <h4 style="font-size: 2.25rem; font-weight: 900; color: #fff;">{{ $plan['name'] }}</h4>
                            @if($key === 'premium') <x-heroicon-s-fire style="width: 40px; height: 40px; color: #34d399;" /> @endif
                        </div>
                        <p style="color: #9ca3af; font-size: 1rem; min-height: 3rem;">{{ $plan['description'] }}</p>
                    </div>

                    <div style="margin-bottom: 2.5rem; display: flex; align-items: baseline; gap: 0.5rem;">
                        <span class="price-text" style="font-size: 4rem; font-weight: 900;">{{ number_format($plan['price_amount'], 0, ',', ' ') }}</span>
                        <div style="display: flex; flex-direction: column;">
                            <span style="font-weight: 700; color: #9ca3af;">{{ $plan['currency'] }}</span>
                            <span style="font-size: 0.75rem; color: #4b5563; font-weight: 700;">/ {{ $plan['interval'] === 'month' ? 'mois' : 'an' }}</span>
                        </div>
                    </div>

                    <div style="flex-grow: 1; margin-bottom: 3rem;">
                        @foreach($plan['features'] as $feature)
                            <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.25rem;">
                                <div style="margin-top: 0.25rem; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px; background: rgba(52,211,153,0.1); border-radius: 9999px; border: 1px solid rgba(52,211,153,0.2);">
                                    <x-heroicon-o-check style="width: 16px; height: 16px; color: #34d399;" />
                                </div>
                                <span style="color: #d1d5db; font-weight: 600;">{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>

                    @php $isCurrent = $tenant->subscribedToPrice($plan['price_id'], 'default'); @endphp

                    <button 
                        wire:click="subscribe('{{ $key }}')"
                        wire:loading.attr="disabled"
                        class="premium-btn"
                        style="width: 100%; padding: 1.5rem; border-radius: 2rem; font-size: 1.25rem; font-weight: 900; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 1rem; transition: all 0.3s; @if($isCurrent) opacity: 0.5; cursor: default; filter: grayscale(1); @endif"
                        @if($isCurrent) disabled @endif
                    >
                        @if($isCurrent)
                            <x-heroicon-s-check-circle style="width: 28px; height: 28px;" />
                            <span>Plan Actuel</span>
                        @else
                            <x-heroicon-s-bolt style="width: 28px; height: 28px;" />
                            <span>ACTIVER MON ESSAI</span>
                        @endif
                    </button>

                    <p style="text-align: center; margin-top: 1rem; font-size: 0.875rem; color: #4b5563; font-weight: 600;">
                        Zéro prélèvement aujourd'hui.<br>Facturation après vos {{ config('billing.trial_days') }} jours d'essai.
                    </p>
                    
                    <div wire:loading.flex wire:target="subscribe('{{ $key }}')" style="position: absolute; inset: 0; background: rgba(52,211,153,0.8); border-radius: 3rem; align-items: center; justify-content: center; z-index: 50;">
                         <x-filament::loading-indicator style="width: 48px; height: 48px; color: #000;" />
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Trust Section --}}
        <div style="margin-top: 6rem; padding-top: 4rem; border-top: 1px solid rgba(255,255,255,0.05); text-align: center;">
            <p style="color: #4b5563; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 2rem;">Paiements sécurisés par</p>
            <div style="display: flex; justify-content: center; align-items: center; gap: 3rem; opacity: 0.5;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe" style="height: 32px;">
            </div>
        </div>
    </div>
</x-filament-panels::page>




