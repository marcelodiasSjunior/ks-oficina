@extends('layouts.app')

@section('title', 'Land Rover & Jaguar Specialist - KS Oficina | CURITIBA')

@section('description', 'Especialistas em Land Rover e Jaguar em CURITIBA. Manutenção especializada, diagnóstico avançado e peças originais. Atendimento exclusivo para Land Rover e Jaguar.')

@section('keywords', 'Land Rover Specialist, Jaguar Specialist, oficina especializada, manutenção Land Rover Jaguar, CURITIBA, serviço automotivo')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="{{ asset('css/frontend/home.css') }}?v={{ filemtime(public_path('css/frontend/home.css')) }}">
@endsection

@section('content')
@php
$bgImage = asset('background-land-rover.jpg');
@endphp

<!-- Hero Section Premium - Full Screen -->
<div class="hero-premium" style="background-image: url('{{ $bgImage }}');">
    <div class="hero-premium-overlay"></div>
    <div class="hero-content">
        <span class="hero-kicker">OFICINA EXCLUSIVA PARA LAND ROVER & JAGUAR</span>
        <h1>ESPECIALISTAS EM LAND ROVER & JAGUAR</h1>
        <div class="subtitle">TRADIÇÃO FAMILIAR • TECNOLOGIA DE PONTA • ATENDIMENTO EXCLUSIVO</div>
        <p class="hero-highlight-text">Cuidamos do seu veículo com precisão técnica, processos padronizados e transparência em cada etapa. Diagnóstico avançado, peças originais e foco total em confiabilidade.</p>
        <div class="hero-buttons">
            <a href="https://wa.me/5541998955302?text=Olá!%20Gostaria%20de%20agendar%20uma%20revisão%20para%20meu%20veículo" class="btn-whatsapp" target="_blank" aria-label="Agendar revisão via WhatsApp">AGENDAR REVISÃO</a>
            <a href="{{ route('products.index') }}" class="btn-secondary-nav" aria-label="Ver peças disponíveis">VER PEÇAS</a>
        </div>
    </div>
</div>

<!-- Trust Carousel Section -->
<!-- Trust Badges Section - Text Only -->
<!-- TRUST SLIDER PREMIUM -->
<div class="trust-slider-section">

    <div class="trust-slider-container">

        <div class="swiper trustSwiper">

            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="trust-item">
                        <div class="trust-title">PEÇAS ORIGINAIS</div>
                        <div class="trust-subtitle">GARANTIA DE QUALIDADE CERTIFICADA</div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trust-item">
                        <div class="trust-title">ALTAMENTE AVALIADO</div>
                        <div class="trust-subtitle">CONFIANÇA DE CLIENTES SATISFEITOS</div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trust-item">
                        <div class="trust-title">TÉCNICOS ESPECIALISTAS</div>
                        <div class="trust-subtitle">15+ ANOS DE EXPERIÊNCIA</div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="trust-item">
                        <div class="trust-title">GARANTIA</div>
                        <div class="trust-subtitle">EM TODOS OS SERVIÇOS</div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<div class="premium-differentials-section">
    <div class="container">
        <p class="premium-differentials-kicker">DIFERENCIAIS</p>
        <h2 class="premium-differentials-title">POR QUE CLIENTES ESCOLHEM A KS?</h2>
        <p class="premium-differentials-subtitle">Atendimento sob agendamento, controle técnico rigoroso e foco absoluto em qualidade para o seu Land Rover & Jaguar.</p>

        <div class="premium-authority-stats" aria-label="Indicadores de autoridade da KS Oficina">
            <div class="premium-authority-item">
                <strong>15+ Anos</strong>
                <span>Especialização em Land Rover & Jaguar</span>
            </div>
            <div class="premium-authority-item">
                <strong>Clientes Satisfeitos</strong>
                <span>Confiança construída no dia a dia</span>
            </div>
            <div class="premium-authority-item">
                <strong>Diagnóstico Avançado</strong>
                <span>Equipamentos e processos de precisão</span>
            </div>
            <div class="premium-authority-item">
                <strong>Peças OEM</strong>
                <span>Qualidade e confiabilidade garantidas</span>
            </div>
        </div>

        <div class="premium-differentials-grid">
            <article class="premium-differential-card">
                <h3>Atendimento Exclusivo</h3>
                <p>Fluxo organizado por agenda para maior atenção ao seu veículo e previsibilidade no serviço.</p>
            </article>
            <article class="premium-differential-card">
                <h3>Especialização Real</h3>
                <p>Equipe focada em Land Rover e Jaguar, com experiência prática em manutenção e diagnóstico de precisão.</p>
            </article>
            <article class="premium-differential-card">
                <h3>Processo Transparente</h3>
                <p>Explicação técnica clara, proposta objetiva e acompanhamento em todas as etapas do atendimento.</p>
            </article>
        </div>

        <div class="premium-differentials-cta-wrap">
            <a href="https://wa.me/5541998955302?text=Olá!%20Quero%20agendar%20uma%20avaliação%20na%20KS%20Oficina." target="_blank" class="premium-differentials-cta" aria-label="Agendar avaliação via WhatsApp">
                AGENDAR AVALIAÇÃO
            </a>
        </div>
    </div>
</div>

<section class="who-we-are-section" aria-labelledby="who-we-are-title">
    <div class="container who-we-are-container">
        <div class="who-we-are-content">
            <p class="who-we-are-kicker">QUEM SOMOS</p>
            <p class="who-brand-line">KS OFICINA • CURITIBA • ESPECIALISTAS LAND ROVER & JAGUAR</p>
            <h2 id="who-we-are-title" class="who-we-are-title">UMA HISTÓRIA DE ESPECIALIZAÇÃO, CONFIANÇA E RESULTADO</h2>
            <p class="who-we-are-text">A KS Oficina atende Land Rover e Jaguar com foco técnico, diagnóstico preciso e acompanhamento transparente. Nossa equipe combina experiência prática com processos bem definidos para entregar segurança mecânica e previsibilidade em cada atendimento.</p>
            <p class="who-we-are-text">Mais do que executar serviços, trabalhamos para que você entenda cada etapa e tenha total confiança nas decisões de manutenção do seu veículo.</p>
            <a href="https://wa.me/5541998955302?text=Olá!%20Quero%20falar%20com%20a%20KS%20sobre%20manutenção%20do%20meu%20Land%20Rover%20ou%20Jaguar." target="_blank" class="who-we-are-cta" aria-label="Falar com especialista da KS via WhatsApp">
                FALAR COM ESPECIALISTA
            </a>
        </div>
        <div class="who-we-are-highlights" aria-label="Pilares de atendimento da KS Oficina">
            <div class="who-highlight-card">
                <h3>Diagnóstico de Precisão</h3>
                <p>Avaliação técnica com foco na causa raiz para decisões mais assertivas.</p>
            </div>
            <div class="who-highlight-card">
                <h3>Atendimento Transparente</h3>
                <p>Comunicação clara antes, durante e após o serviço.</p>
            </div>
            <div class="who-highlight-card">
                <h3>Especialização em Marca</h3>
                <p>Conhecimento aplicado à realidade de Land Rover e Jaguar.</p>
            </div>
        </div>
    </div>
</section>

<section class="reviews-section" aria-labelledby="reviews-title">
    <div class="container">
        <div class="reviews-frame">
            <div class="reviews-header">
                <p class="reviews-kicker">DEPOIMENTOS</p>
                <p class="reviews-brand-line">REPUTAÇÃO REAL • GOOGLE REVIEWS • CLIENTES KS</p>
                <h2 id="reviews-title" class="reviews-title">VEJA O QUE NOSSOS CLIENTES ESTÃO DIZENDO</h2>
                <p class="reviews-subtitle">Avaliações públicas do Google reforçam nosso compromisso com qualidade técnica e atendimento profissional.</p>
                <div class="reviews-summary" aria-label="Resumo de avaliações do Google da KS Oficina">
                    <div class="reviews-summary-rating">4,8</div>
                    <div class="reviews-summary-meta">
                        <strong>Google Reviews</strong>
                    </div>
                </div>
            </div>

            <div class="reviews-grid">
                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“Oficina nota 1000. Pensei que minha Freelander não tinha mais solução e a equipe da KS solucionou todos os problemas. Super indico.”</p>
                    <div class="review-author">Cesar Mansani</div>
                </article>

                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“A KS é especializada LR de verdade. Prestam um serviço de alta qualidade e um atendimento (pré, durante e pós) espetacular.”</p>
                    <div class="review-author">Marcus V. J. Souza</div>
                </article>

                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“Equipe bem profissional, realmente especializados e além disso são fãs da LR. Honestos, justos e com empatia com o cliente.”</p>
                    <div class="review-author">Vítor PI</div>
                </article>

                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“Atendimento personalizado! Profissionais de extrema confiança, com preço justo.”</p>
                    <div class="review-author">Ricardo Alexandrino</div>
                </article>

                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“Profissionais qualificados, e um atendimento excelente! Recomendo 100%.”</p>
                    <div class="review-author">Rosi Hoshiba</div>
                </article>

                <article class="review-card">
                    <div class="review-meta"><span class="review-stars" aria-hidden="true">★★★★★</span><span class="review-source">Google</span></div>
                    <p class="review-text">“Quero agradecer pelo atendimento e disponibilidade de toda a equipe da KS. Resolveram meu problema de freio e recomendo.”</p>
                    <div class="review-author">Kainan Arantes</div>
                </article>
            </div>

            <div class="reviews-cta-wrap">
                <a href="https://www.google.com/maps/search/?api=1&query=KS+Oficina+Curitiba" target="_blank" rel="noopener noreferrer" class="reviews-cta" aria-label="Abrir ficha da KS Oficina no Google Maps para avaliar">
                    DEIXAR AVALIAÇÃO NO GOOGLE
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section Premium - Full Width -->
<div class="categories-section full-width-section">
    <div class="services-layout">

        <!-- LEFT SIDE IMAGES -->
        <div class="services-images">
            <img src="{{ asset('images/service1.jpeg') }}" class="service-image">
            <img src="{{ asset('images/service2.jpg') }}" class="service-image">
        </div>

        <!-- RIGHT SIDE SERVICES -->
        <div class="services-content">
            <h2 class="services-title">NOSSOS SERVIÇOS</h2>

            <div class="services-list">
                @forelse($services as $service)
                <div class="service-accordion">
                    <button type="button"
                        class="service-row service-accordion-toggle"
                        aria-expanded="false">
                        <span class="service-row-text">{{ mb_strtoupper($service->name, 'UTF-8') }}</span>
                        <span class="accordion-arrow">&#9654;</span>
                    </button>
                    <div class="service-accordion-content" style="display: none;">
                        @if(!empty($service->items) && is_array($service->items))
                        <ul class="service-items-list">
                            @foreach($service->items as $item)
                            <li class="service-item">
                                <span class="service-item-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span class="service-item-text">{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @elseif($service->description)
                        <p class="service-description-text">{{ $service->description }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <div class="service-row">
                    NENHUM SERVIÇO
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- Modal Lead Generation -->
<div id="leadGenModal" class="modal-lead" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-content">
        <button type="button" class="close" id="closeLeadGenBtn" aria-label="Fechar formulário de orçamento">&times;</button>
        <h2 id="modalTitle">Orçamento Grátis</h2>
        <p>Preencha seus dados e enviaremos um orçamento personalizado via WhatsApp em alguns minutos.</p>
        <form id="leadGenForm" novalidate>
            <div class="form-group">
                <label for="name">Nome Completo</label>
                <input type="text" id="name" name="name" required aria-required="true" aria-describedby="nameError">
                <div class="error-message" id="nameError">Por favor, insira seu nome completo</div>
            </div>
            <div class="form-group">
                <label for="phone">WhatsApp para contato</label>
                <input type="tel" id="phone" name="phone" placeholder="(11) 99999-9999" required aria-required="true" aria-describedby="phoneError">
                <div class="error-message" id="phoneError">Por favor, insira um WhatsApp válido</div>
            </div>
            <button type="submit" class="btn-submit">RECEBER ORÇAMENTO</button>
        </form>
    </div>
</div>

<!-- Address Section Premium -->
<div class="address-section">
    <div class="container">
        <div class="address-content">
            <div class="address-info">
                <div class="address-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="#2ecf4f" stroke-width="1.5" fill="#eafaf1" />
                        <path d="M12 6V12L15 15" stroke="#2ecf4f" stroke-width="1.8" stroke-linecap="round" />
                        <circle cx="12" cy="12" r="2" fill="#2ecf4f" />
                    </svg>
                </div>
                <h3 class="address-title">Nossa Localização</h3>
                <p class="address-text">
                    R. Major Vicente de Castro, 2117 - Fanny<br>
                    Curitiba - PR, 81030-020
                </p>
                <div class="address-badges">
                    <span class="address-badge">Atendimento Presencial</span>
                    <span class="address-badge">Estacionamento no Local</span>
                    <span class="address-badge">Estrutura Exclusiva Land Rover & Jaguar</span>
                </div>
                <a href="https://www.google.com/maps?daddr=R.+Major+Vicente+de+Castro,+2117+-+Fanny,+Curitiba+-+PR,+81030-020"
                    class="btn-address"
                    target="_blank"
                    rel="noopener noreferrer">
                    ABRIR NO GOOGLE MAPS
                </a>
            </div>
            <div class="address-map-placeholder">
                <div class="map-overlay">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="#2ecf4f" fill-opacity="0.2" />
                        <circle cx="12" cy="9" r="2.5" fill="#2ecf4f" />
                    </svg>
                    <p>Veja no mapa</p>
                </div>
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='200' viewBox='0 0 400 200'%3E%3Crect width='400' height='200' fill='%23f0f9f0'/%3E%3Ccircle cx='200' cy='100' r='40' fill='%23eafaf1' stroke='%2325D366' stroke-width='2'/%3E%3Cpath d='M200 60L200 140M160 100L240 100' stroke='%2325D366' stroke-width='3'/%3E%3Ctext x='200' y='170' font-family='Arial' font-size='14' fill='%23333' text-anchor='middle'%3ER. Major Vicente de Castro, 2117%3C/text%3E%3C/svg%3E"
                    alt="Mapa de localização KS Oficina"
                    class="map-image">
            </div>
            <div class="workshop-photo-card">
                <img src="{{ asset('images/fachada-oficina.jpeg') }}"
                    alt="Foto da oficina KS Oficina"
                    class="workshop-photo">
                <div class="workshop-photo-caption">Estrutura da oficina</div>
            </div>
        </div>
    </div>
</div>

<a href="https://wa.me/5541998955302?text=Olá!%20Gostaria%20de%20agendar%20um%20atendimento%20na%20KS%20Oficina." target="_blank" rel="noopener noreferrer" class="mobile-sticky-cta" aria-label="Agendar atendimento via WhatsApp">
    AGENDAR NO WHATSAPP
</a>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== TRUST CAROUSEL =====
        const trustSwiperElement = document.querySelector('.trustSwiper');
        if (trustSwiperElement && typeof Swiper !== 'undefined') {
            const trustWrapper = trustSwiperElement.querySelector('.swiper-wrapper');
            let originalSlideCount = trustWrapper ? trustWrapper.children.length : 0;

            if (trustWrapper && originalSlideCount > 0 && originalSlideCount < 8) {
                const originalSlides = Array.from(trustWrapper.children);
                let index = 0;
                while (trustWrapper.children.length < 8) {
                    const clone = originalSlides[index % originalSlides.length].cloneNode(true);
                    clone.setAttribute('aria-hidden', 'true');
                    trustWrapper.appendChild(clone);
                    index++;
                }
                originalSlideCount = trustWrapper.children.length;
            }

            const trustSwiper = new Swiper(trustSwiperElement, {
                slidesPerView: 4,
                spaceBetween: 8,
                centeredSlides: false,
                loop: true,
                loopAdditionalSlides: 4,
                loopedSlides: 4,
                loopPreventsSliding: false,
                speed: 1400,
                allowTouchMove: false,
                watchOverflow: false,
                simulateTouch: false,
                observer: false,
                observeParents: false,
                autoplay: {
                    delay: 450,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: false,
                    waitForTransition: true,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1.2,
                        spaceBetween: 8,
                    },
                    640: {
                        slidesPerView: 2.2,
                        spaceBetween: 8,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 8,
                    },
                    1200: {
                        slidesPerView: 4,
                        spaceBetween: 8,
                    }
                }
            });

            trustSwiper.autoplay.start();

            let lastTranslate = trustSwiper.getTranslate();
            let stagnantChecks = 0;

            const ensureTrustMotion = setInterval(function () {
                if (!trustSwiper || trustSwiper.destroyed || document.hidden) {
                    return;
                }

                const currentTranslate = trustSwiper.getTranslate();
                const moved = Math.abs(currentTranslate - lastTranslate) > 0.5;

                if (!moved) {
                    stagnantChecks += 1;
                } else {
                    stagnantChecks = 0;
                }

                lastTranslate = currentTranslate;

                if (trustSwiper.autoplay && !trustSwiper.autoplay.running) {
                    trustSwiper.autoplay.start();
                }

                if (stagnantChecks >= 2) {
                    trustSwiper.slideNext(600, false);
                    if (trustSwiper.autoplay && !trustSwiper.autoplay.running) {
                        trustSwiper.autoplay.start();
                    }
                    stagnantChecks = 0;
                }
            }, 2000);

            document.addEventListener('visibilitychange', function () {
                if (!document.hidden && trustSwiper && !trustSwiper.destroyed) {
                    trustSwiper.update();
                    if (trustSwiper.autoplay && !trustSwiper.autoplay.running) {
                        trustSwiper.autoplay.start();
                    }
                }
            });

            window.addEventListener('beforeunload', function () {
                clearInterval(ensureTrustMotion);
            });
        }

        // ===== CAROUSEL =====
        if (document.querySelector('.servicesSwiper')) {
            new Swiper('.servicesSwiper', {
                slidesPerView: 1.2,
                spaceBetween: 20,
                centeredSlides: false,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    480: {
                        slidesPerView: 1.5,
                        spaceBetween: 25,
                    },
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 25,
                    },
                }
            });
        }

        // ===== MODAL =====
        const modal = document.getElementById('leadGenModal');
        const openBtn = document.getElementById('openLeadGenBtn');
        const closeBtn = document.getElementById('closeLeadGenBtn');
        const form = document.getElementById('leadGenForm');

        if (openBtn && modal) {
            openBtn.addEventListener('click', function() {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                modal.focus();
            });
        }

        if (closeBtn && modal) {
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
                document.body.style.overflow = '';
                if (openBtn) openBtn.focus();
            });
        }

        if (modal) {
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                    if (openBtn) openBtn.focus();
                }
            });
        }

        // ===== FORM =====
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const nameInput = document.getElementById('name');
                const phoneInput = document.getElementById('phone');
                const nameGroup = nameInput.closest('.form-group');
                const phoneGroup = phoneInput.closest('.form-group');

                nameGroup.classList.remove('error');
                phoneGroup.classList.remove('error');

                let isValid = true;

                if (nameInput.value.trim() === '') {
                    nameGroup.classList.add('error');
                    isValid = false;
                }

                const phoneRegex = /^[\d\s\(\)\-\+]+$/;
                if (phoneInput.value.trim() === '' || !phoneRegex.test(phoneInput.value)) {
                    phoneGroup.classList.add('error');
                    isValid = false;
                }

                if (isValid) {
                    const phone = phoneInput.value.replace(/\D/g, '');
                    const message = `Olá! Meu nome é ${nameInput.value}. Gostaria de receber um orçamento personalizado para meu veículo.`;
                    const waLink = `https://wa.me/5541998955302?text=${encodeURIComponent(message)}`;

                    form.reset();
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                    window.open(waLink, '_blank');
                }
            });
        }

        // ===== ACCORDION =====
        const accordionButtons = document.querySelectorAll('.service-accordion-toggle');

        const setAccordionState = function(button, shouldExpand) {
            if (!button) {
                return;
            }

            const card = button.closest('.service-accordion');
            if (!card) {
                return;
            }

            const content = card.querySelector('.service-accordion-content');
            const arrow = button.querySelector('.accordion-arrow');

            button.setAttribute('aria-expanded', shouldExpand ? 'true' : 'false');

            if (content) {
                content.style.display = shouldExpand ? 'block' : 'none';
            }

            if (arrow) {
                arrow.style.transform = shouldExpand ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        };

        const closeOtherAccordions = function(activeButton) {
            accordionButtons.forEach(function(button) {
                if (button !== activeButton) {
                    setAccordionState(button, false);
                }
            });
        };

        accordionButtons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();

                const expanded = this.getAttribute('aria-expanded') === 'true';

                if (expanded) {
                    setAccordionState(this, false);
                    return;
                }

                closeOtherAccordions(this);
                setAccordionState(this, true);
            });
        });

        // ===== OPEN FIRST ACCORDION =====
        if (window.innerWidth > 768) {
            const firstAccordion = document.querySelector('.service-accordion');
            if (firstAccordion) {
                const btn = firstAccordion.querySelector('.service-accordion-toggle');
                closeOtherAccordions(btn);
                setAccordionState(btn, true);
            }
        }

        // ===== SERVICES CONTENT REVEAL =====
        const servicesContent = document.querySelector('.services-content');
        if (servicesContent) {
            const revealServices = function() {
                servicesContent.classList.add('is-visible');
            };

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function(entries, obs) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            revealServices();
                            obs.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.2,
                    rootMargin: '0px 0px -8% 0px'
                });

                observer.observe(servicesContent);
            } else {
                revealServices();
            }
        }
    });
</script>
@endsection


