/**
 * PACs de Juiz de Fora - Main JavaScript
 * Versão: 4.6 (Corrige mapa em branco - debug completo)
 */

document.addEventListener('DOMContentLoaded', function() {
    
    console.log('DOM carregado');
    console.log('Leaflet disponível?', typeof L !== 'undefined');
    console.log('Projetos:', window.mapProjects);
    
    /* ==================== ELEMENTOS PRINCIPAIS ==================== */
    const loadingScreen = document.querySelector('.loading-screen');
    const container = document.querySelector('.horizontal-container');
    const sections = document.querySelectorAll('.section');
    const pacsSection = document.querySelector('.pacs-section');
    const pacsCardsContainer = pacsSection ? pacsSection.querySelector('.pacs-cards') : null;
    const newsScroller = document.querySelector('.news-scroll-wrapper');
    const allInfoContents = pacsSection ? pacsSection.querySelectorAll('.info-content') : [];
    const defaultInfo = pacsSection ? pacsSection.querySelector('#default-info') : null;
    const body = document.body;

    /* ==================== FUNÇÃO DE UTILIDADE ==================== */
    function isMobileDevice() {
        return window.innerWidth <= 768;
    }

    /* ==================== MENU HAMBÚRGUER (MOBILE) ==================== */
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mainNav.classList.toggle('active');
        });
        
        const navLinks = document.querySelectorAll('.main-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenuToggle.classList.remove('active');
                mainNav.classList.remove('active');
            });
        });
        
        document.addEventListener('click', (e) => {
            if (!mainNav.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                if (mainNav.classList.contains('active')) {
                    mobileMenuToggle.classList.remove('active');
                    mainNav.classList.remove('active');
                }
            }
        });
    }

    /* ==================== LOADING SCREEN ==================== */
    setTimeout(() => {
        if (loadingScreen) {
            loadingScreen.style.opacity = '0';
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 600);
        }
    }, 2500);

    /* ==================== NAVEGAÇÃO HORIZONTAL ==================== */
    let currentSectionIndex = 0;
    let isAnimating = false;
    let touchStartX = 0;
    let touchStartY = 0;

    const navDots = document.querySelectorAll('.nav-dot');
    const bottomNav = document.querySelector('.bottom-nav');
    const navDotsContainer = document.querySelector('.nav-dots');
    
    function updateBlobPosition(index) {
        const activeDot = navDots[index];
        if (!activeDot || !navDotsContainer) return;
        
        const containerRect = navDotsContainer.getBoundingClientRect();
        const dotRect = activeDot.getBoundingClientRect();
        
        navDotsContainer.style.setProperty('--blob-left', `${dotRect.left - containerRect.left}px`);
        navDotsContainer.style.setProperty('--blob-width', `${dotRect.width}px`);
        navDotsContainer.style.setProperty('--blob-height', `${dotRect.height}px`);
        navDotsContainer.style.setProperty('--blob-top', `${dotRect.top - containerRect.top}px`);
        navDotsContainer.classList.add('has-active');
    }
    
    function updateNavigation(index) {
        if (bottomNav) bottomNav.classList.toggle('visible', index !== 0);
        if (navDotsContainer && index === 0) navDotsContainer.classList.remove('has-active');
        
        body.classList.toggle('map-active', index === 3);

        navDots.forEach((dot, i) => dot.classList.toggle('active', i === index));
        
        if (index > 0) setTimeout(() => updateBlobPosition(index), 50);
        
        // Se navegou para a seção do mapa, força o resize
        if (index === 3 && map) {
            setTimeout(() => {
                map.invalidateSize();
                console.log('Mapa redimensionado');
            }, 100);
        }
    }
    
    function navigateToSection(targetSection) {
        if (isAnimating || targetSection < 0 || targetSection >= sections.length || targetSection === currentSectionIndex || !container) return;

        isAnimating = true;
        currentSectionIndex = targetSection;
        container.style.transform = `translateX(-${currentSectionIndex * 100}vw)`;
        updateNavigation(currentSectionIndex);

        setTimeout(() => { isAnimating = false; }, 1000);
    }

    navDots.forEach(dot => {
        dot.addEventListener('click', () => navigateToSection(parseInt(dot.dataset.section)));
    });

    document.querySelectorAll('.main-nav a[data-section]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            navigateToSection(parseInt(link.dataset.section));
        });
    });
    
    const scrollableAreaSelectors = ['.about-cards', '.pacs-cards', '.news-scroll-wrapper', '.info-content-wrapper', '.stats-grid'];
    
    if (isMobileDevice()) {
        let isTouchingScrollable = false;
        const handleTouchStart = (e) => {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            isTouchingScrollable = scrollableAreaSelectors.some(selector => e.target.closest(selector));
        };
        const handleTouchEnd = (e) => {
            if (isAnimating || isTouchingScrollable) {
                isTouchingScrollable = false;
                return;
            }
            const touchEndX = e.changedTouches[0].clientX;
            const touchEndY = e.changedTouches[0].clientY;
            const deltaX = touchStartX - touchEndX;
            const deltaY = touchStartY - touchEndY;
            const minSwipeDistance = 50;
            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
                navigateToSection(currentSectionIndex + (deltaX > 0 ? 1 : -1));
            }
        };
        if (container) {
            window.addEventListener('touchstart', handleTouchStart, { passive: true });
            window.addEventListener('touchend', handleTouchEnd, { passive: true });
        }
    } else {
        window.addEventListener('wheel', function(e) {
            if (isAnimating) { e.preventDefault(); return; }
            if (currentSectionIndex === 3) return; // Desabilita wheel na seção do mapa

            const isOverScrollable = scrollableAreaSelectors.some(selector => e.target.closest(selector));
            if (isOverScrollable) {
                const el = e.target.closest([...scrollableAreaSelectors].join(','));
                const { scrollTop, scrollHeight, clientHeight } = el;
                if ((e.deltaY > 0 && scrollTop < scrollHeight - clientHeight) || (e.deltaY < 0 && scrollTop > 0)) {
                    return;
                }
            }
            if (currentSectionIndex === 5 && newsScroller?.contains(e.target)) {
                e.preventDefault();
                newsScroller.scrollLeft += e.deltaY;
                return;
            }
            e.preventDefault();
            navigateToSection(currentSectionIndex + (e.deltaY > 0 ? 1 : -1));
        }, { passive: false });
    }

    window.addEventListener('resize', () => {
        if (currentSectionIndex > 0) updateBlobPosition(currentSectionIndex);
        if (map) {
            setTimeout(() => map.invalidateSize(), 100);
        }
    });

    /* ==================== SEÇÃO MACRODRENAGENS: CARDS INTERATIVOS ==================== */
    const macroCards = pacsCardsContainer ? [...pacsCardsContainer.querySelectorAll('.card')] : [];
    function updatePacInfo(pacId) {
        if (!pacId) pacId = 'default';
        const currentInfo = document.getElementById(`${pacId}-info`);
        allInfoContents.forEach(info => info.classList.remove('active'));
        if (currentInfo) {
            currentInfo.classList.add('active');
        } else if (defaultInfo) {
            defaultInfo.classList.add('active');
        }
    }
    if (pacsCardsContainer) {
        if (isMobileDevice()) {
            const pacsObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updatePacInfo(entry.target.dataset.pac);
                    }
                });
            }, { root: pacsCardsContainer, threshold: 0.75 });
            macroCards.forEach(card => pacsObserver.observe(card));
        } else {
            macroCards.forEach(card => {
                card.addEventListener('mouseenter', () => updatePacInfo(card.dataset.pac));
            });
            if (pacsSection) {
                pacsSection.addEventListener('mouseleave', () => updatePacInfo('default'));
            }
        }
    }

    /* ==================== SEÇÃO MAPA DE PROJETOS: LEAFLET ==================== */
    let map = null;
    let markers = [];

    function initLeafletMap() {
        console.log('Iniciando mapa...');
        
        const mapElement = document.getElementById('leaflet-map');
        
        if (!mapElement) {
            console.error('Elemento #leaflet-map não encontrado!');
            return;
        }

        if (typeof L === 'undefined') {
            console.error('Leaflet não carregado!');
            return;
        }

        if (map) {
            console.log('Mapa já inicializado');
            return;
        }

        try {
            console.log('Criando instância do mapa...');
            const center = [-21.7642, -43.3502];
            
            map = L.map('leaflet-map', {
                center: center,
                zoom: 13,
                zoomControl: false,
                attributionControl: true
            });

            console.log('Mapa criado:', map);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            console.log('Tiles adicionados');

            // Força o redesenho do mapa
            setTimeout(() => {
                if (map) {
                    map.invalidateSize();
                    console.log('InvalidateSize executado');
                }
            }, 200);

            const customIcon = L.divIcon({
                className: 'custom-pin',
                html: '<div class="marker-pin"></div>',
                iconSize: [30, 42],
                iconAnchor: [15, 42],
                popupAnchor: [0, -35]
            });

            if (window.mapProjects && Array.isArray(window.mapProjects) && window.mapProjects.length > 0) {
                console.log('Adicionando', window.mapProjects.length, 'marcadores');
                
                window.mapProjects.forEach((project, index) => {
                    if (!project.lat || !project.lng) {
                        console.warn('Projeto sem coordenadas:', project);
                        return;
                    }

                    console.log(`Adicionando marcador ${index + 1}:`, project.nome, [project.lat, project.lng]);

                    const marker = L.marker([project.lat, project.lng], { icon: customIcon }).addTo(map);

                    const itemsList = project.itens_incluidos.map(item => `<li>${item}</li>`).join('');

                    const popupContent = `
                        <div class="project-popup">
                            <h3 class="leaflet-popup-title">${project.nome}</h3>
                            <div class="project-details">
                                <div class="project-detail-item">
                                    <h4>Objetivo</h4>
                                    <p>${project.objetivo}</p>
                                </div>
                                <div class="project-detail-item">
                                    <h4>Itens Incluídos</h4>
                                    <ul>${itemsList}</ul>
                                </div>
                                <div class="project-detail-item">
                                    <h4>Localização</h4>
                                    <p>${project.localizacao}</p>
                                </div>
                                <div class="project-detail-item investment">
                                    <h4>Valor do Investimento</h4>
                                    <p>R$ ${project.valor_investimento}</p>
                                </div>
                            </div>
                        </div>`;

                    marker.bindPopup(popupContent, {
                        autoClose: true,
                        closeOnClick: true,
                        minWidth: 300,
                        maxWidth: 400
                    });

                    markers.push(marker);
                });

                console.log('Marcadores adicionados:', markers.length);

                if (markers.length > 0) {
                    setTimeout(() => {
                        if (map) {
                            const group = L.featureGroup(markers);
                            map.fitBounds(group.getBounds().pad(0.2));
                            console.log('Bounds ajustados');
                        }
                    }, 500);
                }
            } else {
                console.warn('Nenhum projeto encontrado em window.mapProjects');
            }

            console.log('Mapa inicializado com sucesso!');
        } catch (error) {
            console.error('Erro ao inicializar o mapa:', error);
        }
    }

    // Aguarda um pouco mais para garantir que o Leaflet carregou
    setTimeout(() => {
        console.log('Tentando inicializar mapa...');
        initLeafletMap();
    }, 1000);

    /* ==================== SEÇÃO ESTATÍSTICAS: CONTADOR ANIMADO ==================== */
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.counter').forEach(counter => {
                        const target = counter.dataset.target;
                        const endValue = parseInt(target.replace(/\D/g, ''));
                        let current = 0;
                        const increment = Math.max(1, endValue / 100);
                        const updateCounter = () => {
                            if (current < endValue) {
                                current = Math.min(endValue, current + increment);
                                counter.innerText = Math.ceil(current).toLocaleString('pt-BR');
                                requestAnimationFrame(updateCounter);
                            } else {
                                counter.innerText = parseInt(endValue).toLocaleString('pt-BR');
                            }
                        };
                        updateCounter();
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 }).observe(statsSection);
    }
});