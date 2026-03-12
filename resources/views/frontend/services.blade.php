@extends('layouts.app')

@section('title', 'Serviços Especializados - Land Rover & Jaguar | KS Oficina')
@section('description', 'Serviços especializados em Land Rover e Jaguar em CURITIBA. Manutenção completa, diagnóstico avançado, peças originais e atendimento exclusivo para o seu Land Rover & Jaguar.')
@section('keywords', 'serviços Land Rover, serviços Jaguar, manutenção Land Rover Jaguar, diagnóstico automotivo, CURITIBA')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/frontend/services.css') }}?v={{ filemtime(public_path('css/frontend/services.css')) }}">
@endsection

@section('content')
<div class="page-header">
    <div class="container">
        <p>Manutenção preventiva especializada, diagnóstico eletrônico avançado e reparo de precisão para Land Rover e Jaguar. Técnicas dominadas, equipamentos de última geração e técnicos especializados certificados dedicados exclusivamente ao melhor desempenho de seu veículo.</p>
    </div>
</div>

<div class="container">
    @if($services->count() > 0)
        <div class="services-grid">
            @foreach($services as $service)
                <article class="service-card service-card-trigger"
                         data-service-id="{{ $service->id }}"
                         tabindex="0"
                         role="button"
                         aria-label="Ver detalhes de {{ $service->name }}">
                    <div class="service-header">
                        <div class="service-icon" aria-hidden="true">
                            <x-icons.service-icon :icon="$service->icon ?? 'default'" />
                        </div>
                        <h3>{{ $service->name }}</h3>
                    </div>
                    
                    @if($service->description)
                        <p class="service-description">{{ $service->description }}</p>
                    @else
                        <p class="service-description">Clique para visualizar os detalhes deste serviço.</p>
                    @endif

                    <span class="service-card-hint">VER DETALHES</span>

                    <script type="application/json" id="service-data-{{ $service->id }}">
                        {!! json_encode([
                            'name' => $service->name,
                            'description' => $service->description,
                            'image' => $service->image_url,
                            'items' => $service->items ?? [],
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
                    </script>
                </article>
            @endforeach
        </div>

        <div id="serviceDetailModal" class="service-detail-modal" role="dialog" aria-modal="true" aria-labelledby="serviceDetailTitle" style="display: none;">
            <div class="service-detail-dialog">
                <button type="button" class="service-detail-close" id="closeServiceDetailModal" aria-label="Fechar detalhes">&times;</button>
                <div class="service-detail-media" id="serviceDetailMedia">
                    <img id="serviceDetailImage" src="" alt="" class="service-detail-image">
                    <div id="serviceDetailPlaceholder" class="service-detail-placeholder" aria-hidden="true">Imagem indisponível</div>
                </div>
                <h3 id="serviceDetailTitle" class="service-detail-title"></h3>
                <p id="serviceDetailDescription" class="service-detail-description"></p>
                <ul id="serviceDetailItems" class="service-detail-items"></ul>
            </div>
        </div>
    @else
        <div class="empty-state">
            <h2>Nenhum serviço disponível</h2>
            <p>Em breve estaremos atualizando nossa lista de serviços. Entre em contato para mais informações.</p>
            <a href="https://wa.me/5541998955302" class="btn-whatsapp" style="display: inline-block; padding: 14px 40px;">
                FALAR CONOSCO
            </a>
        </div>
    @endif

    <div class="cta-section">
        <span class="cta-kicker">ATENDIMENTO EXCLUSIVO LAND ROVER & JAGUAR</span>
        <h2>PRECISA DE UM SERVIÇO ESPECIALIZADO?</h2>
        <p>Conecte-se com nossos técnicos para diagnóstico e manutenção sob medida para Land Rover e Jaguar, com padrão exclusivo de atendimento e execução.</p>
        <a href="https://wa.me/5541998955302?text=Olá! Gostaria de agendar um serviço especializado para meu Land Rover ou Jaguar." 
           class="btn-whatsapp" 
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Falar com especialista no WhatsApp">
            SOLICITAR ATENDIMENTO VIA WHATSAPP
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('serviceDetailModal');
        const closeBtn = document.getElementById('closeServiceDetailModal');
        const title = document.getElementById('serviceDetailTitle');
        const description = document.getElementById('serviceDetailDescription');
        const image = document.getElementById('serviceDetailImage');
        const media = document.getElementById('serviceDetailMedia');
        const placeholder = document.getElementById('serviceDetailPlaceholder');
        const itemsList = document.getElementById('serviceDetailItems');

        if (!modal) {
            return;
        }

        const openModal = function(serviceData) {
            title.textContent = serviceData.name || '';
            description.textContent = serviceData.description || 'Detalhes completos deste serviço especializado.';

            itemsList.innerHTML = '';
            if (Array.isArray(serviceData.items)) {
                serviceData.items.forEach(function(item) {
                    const li = document.createElement('li');
                    li.className = 'service-detail-item';
                    li.innerHTML = '<span class="service-detail-item-icon" aria-hidden="true">✓</span><span>' + item + '</span>';
                    itemsList.appendChild(li);
                });
            }

            if (serviceData.image) {
                image.src = serviceData.image;
                image.alt = serviceData.name || 'Imagem do serviço';
                image.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            } else {
                image.src = '';
                image.alt = '';
                image.style.display = 'none';
                if (placeholder) {
                    placeholder.style.display = 'flex';
                }
            }

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };

        const closeModal = function() {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        };

        document.querySelectorAll('.service-card-trigger').forEach(function(card) {
            const serviceId = card.getAttribute('data-service-id');
            const dataEl = document.getElementById('service-data-' + serviceId);

            if (!dataEl) {
                return;
            }

            const serviceData = JSON.parse(dataEl.textContent.trim());

            card.addEventListener('click', function() {
                openModal(serviceData);
            });

            card.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openModal(serviceData);
                }
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modal.style.display === 'flex') {
                closeModal();
            }
        });
    });
</script>
@endsection