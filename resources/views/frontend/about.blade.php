@extends('layouts.app')

@section('title', 'Sobre Nós - Especialistas em Land Rover & Jaguar | KS Oficina')
@section('description', 'Conheça a KS Oficina, especialistas em manutenção de Land Rover e Jaguar em CURITIBA. Tradição familiar, excelência técnica e atendimento exclusivo para o seu Land Rover & Jaguar.')
@section('keywords', 'Land Rover Specialist, Jaguar Specialist, sobre KS Oficina, manutenção Land Rover Jaguar, oficina CURITIBA')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/frontend/about.css') }}?v={{ filemtime(public_path('css/frontend/about.css')) }}">
@endsection

@section('content')

<div class="about-content">
    <section class="about-intro-media">
        <img src="{{ asset('images/equipe.jpeg') }}" alt="Equipe técnica da KS Oficina em atendimento especializado" class="about-team-photo">
        <div class="about-intro-text">
            <h2>Equipe KS Oficina</h2>
            <p>Especialistas dedicados em Land Rover e Jaguar, unindo experiência técnica, diagnóstico avançado e atendimento exclusivo para entregar segurança e performance em cada serviço.</p>
        </div>
    </section>

    <!-- Nossa História -->
    <section class="about-section">
        <h2>Nossa História</h2>
        <p>
            Fundada com a missão de oferecer excelência técnica exclusiva para proprietários de Land Rover e Jaguar, a KS Oficina se estabeleceu como referência incontestável de especialização em CURITIBA. Nosso foco singular em Land Rover e Jaguar nos permitiu dominar os sistemas avançados, eletrônicos e mecânicos que distinguem estas marcas prestigiosas.
        </p>
        <p>
            Com anos de experiência e uma equipe altamente qualificada, oferecemos serviços de qualidade superior, utilizando peças originais e os melhores equipamentos de diagnóstico do mercado. Nossa equipe de técnicos especializados está treinada e certificada para trabalhar com os sistemas mais modernos destes veículos prestigiosos.
        </p>
    </section>

    <!-- Nossa Filosofia -->
    <section class="about-section">
        <h2>Nossa Filosofia</h2>
        <p>
            Cada manutenção preventiva e corretiva reflete nosso compromisso inabalável com excelência. Utilizamos exclusivamente peças originais e equipamentos de diagnóstico de última geração, cumprindo rigorosamente os padrões dos fabricantes e ultrapassando as expectativas de proprietários que entendem qualidade.
        </p>
        <p>
            Oferecemos atendimento personalizado focado na excelência técnica e na satisfação total do cliente, com comunicação exclusiva sobre diagnósticos avançados, orçamentos detalhados e prazos precisos. Você permanece integralmente informado sobre cada aspecto do seu veículo.
        </p>
    </section>

    <!-- Nossos Valores -->
    <section class="about-section">
        <h2>Nossos Valores</h2>
        <div class="values-grid">
            <article class="value-card">
                <div class="value-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.7 7.7l-6.9 6.9a1 1 0 0 1-1.4 0l-1.6-1.6a1 1 0 0 1 0-1.4l6.9-6.9a6 6 0 0 1 7.7-7.7l-3.8 3.8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Excelência Técnica</h3>
                <p>
                    Peças originais Land Rover e Jaguar, diagnóstico de sistemas complexos e técnicos especializados certificados. Todo serviço cumpre rigorosamente os padrões do fabricante.
                </p>
            </article>
            
            <article class="value-card">
                <div class="value-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.4 8.4 0 0 1-4.9-1.5L3 20l1.5-4.4A8.5 8.5 0 1 1 21 11.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Transparência Total</h3>
                <p>
                    Comunicação exclusiva sobre diagnósticos avançados, orçamentos detalhados e prazos precisos. Você permanece integralmente informado sobre cada aspecto do seu veículo.
                </p>
            </article>
            
            <article class="value-card">
                <div class="value-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                        <polyline points="12 6 12 12 16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Eficiência</h3>
                <p>
                    Atendimento rápido sem comprometer a especialização. Minimizamos tempo em oficina mantendo excelência técnica inalterada e satisfação total do cliente.
                </p>
            </article>
            
            <article class="value-card">
                <div class="value-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="4" width="16" height="16" rx="2" ry="2" stroke="currentColor" stroke-width="2"/>
                        <rect x="9" y="9" width="6" height="6" stroke="currentColor" stroke-width="2"/>
                        <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Tecnologia Avançada</h3>
                <p>
                    Equipamentos diagnósticos de última geração e técnicas atualizadas especializadas na complexidade dos sistemas Land Rover e Jaguar.
                </p>
            </article>
        </div>
    </section>
</div>
@endsection