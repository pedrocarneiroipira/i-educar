<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}">
    <title>@if(isset($title)) {!! html_entity_decode($title) !!} - @endif {{ html_entity_decode(config('legacy.app.entity.name')) }} - i-Educar</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
    <link rel="stylesheet" href="{{ Asset::get('intranet/styles/login.css') }}">
    <link rel="stylesheet" href="{{ Asset::get('intranet/styles/font-awesome.css') }}">

    <!-- Google Tag Manager -->
    <script>
        dataLayer = [{
            // 'slug': '{{$config['app']['database']['dbname']}}',
            'user_id': 0
        }];

        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
            var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-55WSB68S' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '{{ config('legacy.gtm') }}');
    </script>
    <!-- End Google Tag Manager -->

    @if($errors->count() && str_contains($errors->first(), 'errou a senha muitas vezes' ))
    <script>
        window.onload = function() {
            document.getElementById("form-login-submit").disabled = true;
            setTimeout(function () {
                document.getElementById("form-login-submit").disabled = false;
            }, 60000);
        }
    </script>
    @endif
</head>

<body>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id={{ config('legacy.gtm') }}" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="lp-page">

    {{-- ===== PAINEL VISUAL (esquerdo) ===== --}}
    <aside class="lp-visual" aria-label="Sobre o i-Educar">

        {{-- Slideshow de ilustrações — fundo animado, puramente visual --}}
        <div class="lp-illus" aria-hidden="true">

            {{-- Slide 1: Educação Infantil --}}
            <div class="lp-illus__slide" style="--n:0">
                <svg viewBox="0 0 560 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- círculos decorativos de fundo -->
                    <circle cx="490" cy="50"  r="130" fill="rgba(255,255,255,0.04)"/>
                    <circle cx="60"  cy="300" r="90"  fill="rgba(255,255,255,0.03)"/>
                    <!-- linha de chão -->
                    <line x1="30" y1="285" x2="530" y2="285" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                    <!-- quadro negro -->
                    <rect x="38" y="80" width="160" height="110" rx="8" fill="rgba(10,30,60,0.65)" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
                    <text x="60" y="130" font-size="30" font-weight="700" font-family="monospace" fill="rgba(255,255,255,0.8)">ABC</text>
                    <line x1="56" y1="150" x2="180" y2="150" stroke="rgba(255,255,255,0.22)" stroke-width="1.5"/>
                    <line x1="56" y1="168" x2="164" y2="168" stroke="rgba(255,255,255,0.18)" stroke-width="1.5"/>
                    <!-- pés do quadro -->
                    <line x1="78"  y1="190" x2="62"  y2="228" stroke="rgba(255,255,255,0.28)" stroke-width="3" stroke-linecap="round"/>
                    <line x1="158" y1="190" x2="174" y2="228" stroke="rgba(255,255,255,0.28)" stroke-width="3" stroke-linecap="round"/>
                    <!-- Criança 1 — cabeça amarela, camiseta azul -->
                    <circle cx="120" cy="234" r="17" fill="rgba(253,230,138,0.88)"/>
                    <circle cx="114" cy="231" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="126" cy="231" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <path d="M113 240 Q120 247 127 240" stroke="rgba(0,0,0,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="105" y="251" width="30" height="34" rx="11" fill="rgba(96,165,250,0.78)"/>
                    <!-- Criança 2 — cabeça rosa, camiseta lilás, braços levantados -->
                    <circle cx="256" cy="228" r="19" fill="rgba(252,165,165,0.88)"/>
                    <circle cx="249" cy="224" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="263" cy="224" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <path d="M248 234 Q256 241 264 234" stroke="rgba(0,0,0,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="241" y="247" width="30" height="38" rx="11" fill="rgba(167,139,250,0.78)"/>
                    <!-- braços levantados -->
                    <path d="M241 256 L220 236" stroke="rgba(167,139,250,0.85)" stroke-width="6" stroke-linecap="round"/>
                    <path d="M271 256 L292 236" stroke="rgba(167,139,250,0.85)" stroke-width="6" stroke-linecap="round"/>
                    <!-- Criança 3 — cabeça verde-água, camiseta esmeralda, segurando livro -->
                    <circle cx="392" cy="236" r="16" fill="rgba(110,231,183,0.88)"/>
                    <circle cx="386" cy="233" r="2" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="398" cy="233" r="2" fill="rgba(0,0,0,0.35)"/>
                    <path d="M385 241 Q392 247 399 241" stroke="rgba(0,0,0,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="378" y="252" width="28" height="33" rx="10" fill="rgba(52,211,153,0.75)"/>
                    <!-- braço segurando livro -->
                    <path d="M378 260 L354 270" stroke="rgba(52,211,153,0.85)" stroke-width="6" stroke-linecap="round"/>
                    <!-- livrinho amarelo -->
                    <rect x="330" y="258" width="26" height="34" rx="4" fill="rgba(251,191,36,0.88)"/>
                    <line x1="343" y1="258" x2="343" y2="292" stroke="rgba(0,0,0,0.18)" stroke-width="1.5"/>
                    <!-- blocos coloridos à direita -->
                    <rect x="460" y="248" width="54" height="37" rx="7" fill="rgba(248,113,113,0.75)"/>
                    <text x="472" y="273" font-size="20" font-weight="700" font-family="monospace" fill="rgba(255,255,255,0.9)">A</text>
                    <rect x="470" y="210" width="44" height="40" rx="7" fill="rgba(251,191,36,0.78)"/>
                    <text x="482" y="237" font-size="18" font-weight="700" font-family="monospace" fill="rgba(255,255,255,0.9)">B</text>
                    <!-- estrelas / faíscas -->
                    <circle cx="48"  cy="52"  r="3.5" fill="rgba(255,255,255,0.5)"/>
                    <circle cx="500" cy="38"  r="3"   fill="rgba(255,213,79,0.65)"/>
                    <circle cx="310" cy="38"  r="2.5" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="450" cy="165" r="3"   fill="rgba(255,213,79,0.5)"/>
                    <circle cx="200" cy="58"  r="2"   fill="rgba(255,255,255,0.35)"/>
                </svg>
                <div class="lp-illus__caption">
                    <span class="lp-illus__stage">Educação Infantil</span>
                    <span class="lp-illus__quote">Aprender começa cedo.</span>
                </div>
            </div>

            {{-- Slide 2: Ensino Fundamental I --}}
            <div class="lp-illus__slide" style="--n:1">
                <svg viewBox="0 0 560 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="500" cy="60"  r="120" fill="rgba(255,255,255,0.04)"/>
                    <circle cx="55"  cy="310" r="80"  fill="rgba(255,255,255,0.03)"/>
                    <line x1="30" y1="285" x2="530" y2="285" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                    <!-- quadro grande -->
                    <rect x="30" y="50" width="220" height="148" rx="10" fill="rgba(10,28,58,0.7)" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
                    <!-- conteúdo no quadro -->
                    <line x1="52" y1="90"  x2="228" y2="90"  stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
                    <line x1="52" y1="112" x2="200" y2="112" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
                    <text x="56" y="146" font-size="26" font-family="monospace" font-weight="700" fill="rgba(255,255,255,0.75)">2+2=4</text>
                    <line x1="52" y1="172" x2="180" y2="172" stroke="rgba(255,255,255,0.18)" stroke-width="1.5"/>
                    <!-- pés do quadro -->
                    <line x1="80"  y1="198" x2="64"  y2="230" stroke="rgba(255,255,255,0.28)" stroke-width="3" stroke-linecap="round"/>
                    <line x1="200" y1="198" x2="216" y2="230" stroke="rgba(255,255,255,0.28)" stroke-width="3" stroke-linecap="round"/>
                    <!-- Professor — cabeça lilás, jaleco branco/azul -->
                    <circle cx="302" cy="193" r="22" fill="rgba(196,181,253,0.88)"/>
                    <circle cx="295" cy="189" r="3"  fill="rgba(0,0,0,0.35)"/>
                    <circle cx="309" cy="189" r="3"  fill="rgba(0,0,0,0.35)"/>
                    <path d="M294 200 Q302 208 310 200" stroke="rgba(0,0,0,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="282" y="215" width="40" height="70" rx="14" fill="rgba(224,231,255,0.72)"/>
                    <!-- ponteiro para o quadro -->
                    <line x1="282" y1="228" x2="246" y2="190" stroke="rgba(224,231,255,0.75)" stroke-width="5" stroke-linecap="round"/>
                    <!-- Aluno 1 — cabeça amarela, uniforme azul -->
                    <circle cx="400" cy="212" r="18" fill="rgba(253,230,138,0.88)"/>
                    <circle cx="394" cy="209" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="406" cy="209" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <path d="M393 218 Q400 225 407 218" stroke="rgba(0,0,0,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="384" y="230" width="32" height="55" rx="12" fill="rgba(96,165,250,0.78)"/>
                    <!-- Aluno 2 — cabeça coral, uniforme teal -->
                    <circle cx="490" cy="214" r="17" fill="rgba(253,186,116,0.88)"/>
                    <circle cx="484" cy="211" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="496" cy="211" r="2.5" fill="rgba(0,0,0,0.35)"/>
                    <path d="M483 220 Q490 227 497 220" stroke="rgba(0,0,0,0.3)" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="475" y="231" width="30" height="54" rx="11" fill="rgba(45,212,191,0.75)"/>
                    <!-- cadernos dos alunos -->
                    <rect x="380" y="270" width="46" height="8" rx="3" fill="rgba(251,191,36,0.7)"/>
                    <rect x="472" y="271" width="42" height="7" rx="3" fill="rgba(248,113,113,0.7)"/>
                    <!-- estrelas -->
                    <circle cx="50"  cy="40"  r="3.5" fill="rgba(255,255,255,0.5)"/>
                    <circle cx="520" cy="32"  r="3"   fill="rgba(255,213,79,0.65)"/>
                    <circle cx="348" cy="45"  r="2.5" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="160" cy="28"  r="2"   fill="rgba(255,213,79,0.5)"/>
                </svg>
                <div class="lp-illus__caption">
                    <span class="lp-illus__stage">Ensino Fundamental I</span>
                    <span class="lp-illus__quote">Construindo novos conhecimentos.</span>
                </div>
            </div>

            {{-- Slide 3: Ensino Fundamental II --}}
            <div class="lp-illus__slide" style="--n:2">
                <svg viewBox="0 0 560 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="480" cy="55"  r="130" fill="rgba(255,255,255,0.04)"/>
                    <circle cx="70"  cy="290" r="85"  fill="rgba(255,255,255,0.03)"/>
                    <line x1="30" y1="285" x2="530" y2="285" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                    <!-- fórmula matemática ao fundo -->
                    <text x="60"  y="100" font-size="22" font-family="monospace" fill="rgba(255,255,255,0.14)" font-weight="700">f(x) = ax² + bx + c</text>
                    <text x="100" y="135" font-size="18" font-family="monospace" fill="rgba(255,255,255,0.1)">∑ = π × r²</text>
                    <!-- Aluno 1 — cabeça laranja, moletom azul-ardósia, segura livro -->
                    <circle cx="160" cy="205" r="20" fill="rgba(253,186,116,0.88)"/>
                    <circle cx="153" cy="201" r="2.8" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="167" cy="201" r="2.8" fill="rgba(0,0,0,0.35)"/>
                    <path d="M152 212 Q160 220 168 212" stroke="rgba(0,0,0,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="143" y="225" width="34" height="60" rx="13" fill="rgba(100,116,139,0.75)"/>
                    <!-- braço segurando livro aberto -->
                    <path d="M143 236 L110 250" stroke="rgba(100,116,139,0.8)" stroke-width="7" stroke-linecap="round"/>
                    <!-- livro aberto -->
                    <path d="M72 238 L72 272 Q90 268 110 272 L110 238 Q90 234 72 238 Z" fill="rgba(96,165,250,0.8)"/>
                    <path d="M110 238 L110 272 Q128 268 148 272 L148 238 Q128 234 110 238 Z" fill="rgba(186,230,253,0.7)"/>
                    <line x1="110" y1="237" x2="110" y2="272" stroke="rgba(255,255,255,0.4)" stroke-width="1.5"/>
                    <!-- Aluno 2 — cabeça verde, camiseta esmeralda, apontando para cima -->
                    <circle cx="400" cy="202" r="20" fill="rgba(110,231,183,0.88)"/>
                    <circle cx="393" cy="198" r="2.8" fill="rgba(0,0,0,0.35)"/>
                    <circle cx="407" cy="198" r="2.8" fill="rgba(0,0,0,0.35)"/>
                    <path d="M392 210 Q400 218 408 210" stroke="rgba(0,0,0,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="383" y="222" width="34" height="63" rx="13" fill="rgba(52,211,153,0.72)"/>
                    <!-- braço apontando para cima / formula -->
                    <path d="M417 230 L440 195" stroke="rgba(52,211,153,0.8)" stroke-width="7" stroke-linecap="round"/>
                    <!-- frasco de laboratório -->
                    <path d="M462 160 L462 210 Q458 230 470 238 Q482 230 478 210 L478 160 Z" fill="rgba(167,139,250,0.65)"/>
                    <rect x="456" y="154" width="28" height="12" rx="3" fill="rgba(224,231,255,0.6)"/>
                    <circle cx="470" cy="225" r="5" fill="rgba(251,191,36,0.75)"/>
                    <!-- compasso -->
                    <line x1="500" y1="220" x2="520" y2="260" stroke="rgba(255,255,255,0.35)" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="500" y1="220" x2="488" y2="264" stroke="rgba(255,255,255,0.35)" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="500" cy="218" r="4" fill="rgba(255,255,255,0.4)"/>
                    <!-- pilha de livros no chão -->
                    <rect x="240" y="258" width="80" height="14" rx="4" fill="rgba(251,191,36,0.78)"/>
                    <rect x="246" y="245" width="68" height="14" rx="4" fill="rgba(248,113,113,0.75)"/>
                    <rect x="252" y="232" width="56" height="14" rx="4" fill="rgba(96,165,250,0.75)"/>
                    <!-- estrelas -->
                    <circle cx="45"  cy="50"  r="3.5" fill="rgba(255,255,255,0.5)"/>
                    <circle cx="525" cy="42"  r="3"   fill="rgba(255,213,79,0.65)"/>
                    <circle cx="300" cy="35"  r="2.5" fill="rgba(255,255,255,0.4)"/>
                </svg>
                <div class="lp-illus__caption">
                    <span class="lp-illus__stage">Ensino Fundamental II</span>
                    <span class="lp-illus__quote">Preparando para novos desafios.</span>
                </div>
            </div>

            {{-- Slide 4: Educação de Jovens e Adultos --}}
            <div class="lp-illus__slide" style="--n:3">
                <svg viewBox="0 0 560 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="490" cy="60"  r="125" fill="rgba(255,255,255,0.04)"/>
                    <circle cx="65"  cy="295" r="85"  fill="rgba(255,255,255,0.03)"/>
                    <line x1="30" y1="285" x2="530" y2="285" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                    <!-- Adulto 1 — cabeça azul-ardósia, blazer azul -->
                    <circle cx="148" cy="192" r="22" fill="rgba(147,197,253,0.88)"/>
                    <circle cx="140" cy="188" r="3"   fill="rgba(0,0,0,0.35)"/>
                    <circle cx="156" cy="188" r="3"   fill="rgba(0,0,0,0.35)"/>
                    <path d="M139 200 Q148 208 157 200" stroke="rgba(0,0,0,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="128" y="214" width="40" height="71" rx="14" fill="rgba(59,130,246,0.72)"/>
                    <!-- braço para a frente (segura livro) -->
                    <path d="M128 226 L95 240" stroke="rgba(59,130,246,0.8)" stroke-width="7" stroke-linecap="round"/>
                    <!-- Adulto 2 — cabeça coral/laranja, blusa teal -->
                    <circle cx="414" cy="190" r="22" fill="rgba(253,186,116,0.88)"/>
                    <circle cx="406" cy="186" r="3"   fill="rgba(0,0,0,0.35)"/>
                    <circle cx="422" cy="186" r="3"   fill="rgba(0,0,0,0.35)"/>
                    <path d="M405 198 Q414 206 423 198" stroke="rgba(0,0,0,0.3)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="394" y="212" width="40" height="73" rx="14" fill="rgba(45,212,191,0.72)"/>
                    <!-- braço para a frente -->
                    <path d="M434 225 L465 240" stroke="rgba(45,212,191,0.8)" stroke-width="7" stroke-linecap="round"/>
                    <!-- diploma / certificado centralizado -->
                    <rect x="226" y="150" width="108" height="80" rx="8" fill="rgba(224,231,255,0.18)" stroke="rgba(255,255,255,0.35)" stroke-width="2"/>
                    <!-- fita do diploma -->
                    <rect x="262" y="188" width="36" height="6" rx="3" fill="rgba(251,191,36,0.75)"/>
                    <line x1="274" y1="155" x2="274" y2="185" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
                    <line x1="286" y1="155" x2="286" y2="185" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
                    <line x1="234" y1="170" x2="326" y2="170" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
                    <line x1="234" y1="182" x2="310" y2="182" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/>
                    <!-- texto no diploma -->
                    <text x="250" y="168" font-size="11" font-family="sans-serif" fill="rgba(255,255,255,0.55)">Certificado</text>
                    <!-- pilha de livros ao centro/chão -->
                    <rect x="228" y="247" width="104" height="14" rx="4" fill="rgba(96,165,250,0.78)"/>
                    <rect x="236" y="234" width="88"  height="14" rx="4" fill="rgba(167,139,250,0.72)"/>
                    <rect x="244" y="221" width="72"  height="14" rx="4" fill="rgba(52,211,153,0.7)"/>
                    <!-- caneta / lápis -->
                    <line x1="470" y1="145" x2="510" y2="220" stroke="rgba(251,191,36,0.6)" stroke-width="8" stroke-linecap="round"/>
                    <line x1="466" y1="138" x2="472" y2="148" stroke="rgba(255,255,255,0.45)" stroke-width="5" stroke-linecap="round"/>
                    <!-- estrelas -->
                    <circle cx="50"  cy="48"  r="3.5" fill="rgba(255,255,255,0.5)"/>
                    <circle cx="520" cy="38"  r="3"   fill="rgba(255,213,79,0.65)"/>
                    <circle cx="300" cy="36"  r="2.5" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="180" cy="52"  r="2"   fill="rgba(255,213,79,0.5)"/>
                    <circle cx="430" cy="45"  r="2"   fill="rgba(255,255,255,0.35)"/>
                </svg>
                <div class="lp-illus__caption">
                    <span class="lp-illus__stage">Educação de Jovens e Adultos</span>
                    <span class="lp-illus__quote">Educação ao longo da vida.</span>
                </div>
            </div>

        </div>
        {{-- fim do slideshow --}}

        {{-- overlay gradiente: garante legibilidade do texto --}}
        <div class="lp-overlay" aria-hidden="true"></div>

        {{-- conteúdo textual fixo sobre o slideshow --}}
        <div class="lp-visual__inner">
            <p class="lp-visual__eyebrow">Sistema de Gestão Educacional</p>
            <h2 class="lp-visual__title">Educação<br>municipal<br>integrada</h2>
            <ul class="lp-stages" role="list">
                <li><span class="lp-stages__dot" aria-hidden="true"></span>Educação Infantil</li>
                <li><span class="lp-stages__dot" aria-hidden="true"></span>Ensino Fundamental I</li>
                <li><span class="lp-stages__dot" aria-hidden="true"></span>Ensino Fundamental II</li>
                <li><span class="lp-stages__dot" aria-hidden="true"></span>Educação de Jovens e Adultos</li>
            </ul>
        </div>

    </aside>

    {{-- ===== PAINEL DO FORMULÁRIO (direito) ===== --}}
    <div id="main" class="lp-form-panel">
        <div class="lp-form-panel__inner">

            <div class="lp-brand">
                <img alt="Logo"
                     class="lp-brand__logo"
                     src="{{ config('legacy.config.ieducar_image') ?? url('intranet/imagens/brasao-republica.png') }}">
                <div>
                    <h1>{{ config('legacy.config.ieducar_entity_name') }}</h1>
                    <span class="lp-brand__product">i-Educar</span>
                </div>
            </div>

            @if (session('status'))
                <p class="success">{{ session('status') }}</p>
            @endif

            @if($errors->count())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <div id="login-form" class="box shadow">
                @yield('content')
            </div>

            <div id="footer">
                <div>{!! config('legacy.config.ieducar_login_footer') !!}</div>
                <div class="footer-social">
                    {!! config('legacy.config.ieducar_external_footer') !!}
                    @if(config('legacy.config.facebook_url') || config('legacy.config.linkedin_url') || config('legacy.config.twitter_url'))
                        <div class="social-icons">
                            <p>Siga-nos nas redes sociais&nbsp;&nbsp;</p>
                            @if(config('legacy.config.facebook_url'))
                                <a target="_blank" href="{{ config('legacy.config.facebook_url')}}" rel="noopener"><img alt="Logomarca do Facebook" src="{{ Asset::get('intranet/imagens/icon-social-facebook.png') }}"></a>
                            @endif
                            @if(config('legacy.config.linkedin_url'))
                                <a target="_blank" href="{{ config('legacy.config.linkedin_url')}}" rel="noopener"><img alt="Logomarca do Linkedin" src="{{ Asset::get('intranet/imagens/icon-social-linkedin.png') }}"></a>
                            @endif
                            @if(config('legacy.config.twitter_url'))
                                <a target="_blank" href="{{ config('legacy.config.twitter_url')}}" rel="noopener"><img alt="Logomarca do Twitter" src="{{ Asset::get('intranet/imagens/icon-social-twitter.png') }}"></a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
