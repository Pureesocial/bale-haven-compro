@php($c = \App\Support\Content::group('contact'))
@php($m = \App\Support\Content::group('menu'))
@php($waUrl = \App\Support\Content::waLink())
<footer class="bh-foot" id="footer">
  <div class="wrap">
    <div class="bh-foot-grid">
      <div>
        <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('home') }}"><img class="bh-foot-logo" src="{{ \App\Support\Content::url($m['logo']) }}" alt="Bale Haven Apartment"></a>
        <p>{{ $c['about'] }}</p>
        <div class="bh-social">
          @foreach ([['instagram', 'Instagram', 'brand-instagram'], ['facebook', 'Facebook', 'brand-facebook'], ['linkedin', 'LinkedIn', 'brand-linkedin'], ['youtube', 'YouTube', 'brand-youtube'], ['tiktok', 'TikTok', 'brand-tiktok']] as [$k, $l, $ic])
            @if ($c[$k])<a href="{{ $c[$k] }}" target="_blank" rel="noopener" aria-label="{{ $l }}" title="{{ $l }}">{!! \App\Support\Content::icon($ic) !!}</a>@endif
          @endforeach
          @if ($c['wa'])<a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">{!! \App\Support\Content::icon('brand-whatsapp') !!}</a>@endif
        </div>
      </div>
      <div>
        <h4>{{ __('Jelajahi') }}</h4>
        @foreach ($m['nav'] as $n)@if (! empty($n['show']))<a href="{{ \App\Support\Content::navigationUrl($n['anchor']) }}">{{ $n['label'] }}</a>@endif @endforeach
        <h4>{{ __('Legal') }}</h4>
        <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('privacy') }}">{{ __('Kebijakan Privasi') }}</a>
        <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('terms') }}">{{ __('Syarat & Ketentuan') }}</a>
        <a href="{{ \App\Http\Middleware\SetLocale::pageUrl('faq') }}">FAQ</a>
      </div>
      <div>
        <h4>{{ __('Kontak') }}</h4>
        @if ($c['wa'] && $c['wa_label'])<a href="{{ $waUrl }}" target="_blank" rel="noopener">{{ $c['wa_label'] }}</a>@endif
        @foreach (array_unique(array_merge(['info@balehaven.com', 'balehaven.apartment@gmail.com'], preg_split('/[\s|,;]+/', (string) $c['email'], -1, PREG_SPLIT_NO_EMPTY))) as $mail)@if (filter_var($mail, FILTER_VALIDATE_EMAIL))<a href="mailto:{{ $mail }}">{{ $mail }}</a>@endif @endforeach
        <span>{{ $c['address'] }}</span>
        <span>{{ $c['hours'] }}</span>
      </div>
    </div>
    <div class="bh-foot-legal"><p>© {{ date('Y') }} {{ $c['copyright'] }}</p><p>{{ $c['disclaimer'] }}</p></div>
  </div>
</footer>
@if ($c['wa'])
<a class="fab" href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="{{ __('Chat WhatsApp') }}"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.2 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4Z"/></svg></a>
@endif

<nav class="mobile-contact" aria-label="{{ __('Kontak') }}"><a class="btn btn-primary" href="{{ \App\Http\Middleware\SetLocale::pageUrl('contact') }}">{{ __('Terima Price List') }}</a>
@if ($waUrl)<a class="btn btn-wa" href="{{ $waUrl }}" target="_blank" rel="noopener">WhatsApp</a>@endif</nav>
