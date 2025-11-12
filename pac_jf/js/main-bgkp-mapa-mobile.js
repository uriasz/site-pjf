/**
 * PACs de Juiz de Fora - Main JavaScript
 * Versão: 3.3 (Adiciona Título na Seção PACs Mobile)
 */

document.addEventListener('DOMContentLoaded', function() {
    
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

    /* ==================== CRIAÇÃO DE ELEMENTOS DINÂMICOS ==================== */
    function createMobilePacsHeader() {
        if (isMobileDevice() && pacsSection) {
            const pacsContainer = pacsSection.querySelector('.pacs-container');
            if (pacsContainer && !pacsContainer.querySelector('.pacs-header-mobile')) {
                const header = document.createElement('div');
                header.className = 'pacs-header-mobile';
                header.innerHTML = `<h2>Descubra as <span>Unidades</span></h2>`;
                pacsContainer.prepend(header);
            }
        }
    }
    createMobilePacsHeader(); // Executa na inicialização

    /* ==================== MENU HAMBRGUER (MOBILE) ==================== */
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
            if (isAnimating || isTouchingScrollable || e.target.closest('.pac-list')) {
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
            const isOverScrollable = scrollableAreaSelectors.some(selector => e.target.closest(selector)) || e.target.closest('.pac-list-scroll');
            if (isOverScrollable) {
                const el = e.target.closest([...scrollableAreaSelectors, '.pac-list-scroll'].join(','));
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
        createMobilePacsHeader();
    });

    /* ==================== SEÇÃO PACs: CARDS INTERATIVOS ==================== */
    const pacsCards = pacsCardsContainer ? [...pacsCardsContainer.querySelectorAll('.card')] : [];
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
            pacsCards.forEach(card => pacsObserver.observe(card));
        } else {
            pacsCards.forEach(card => {
                card.addEventListener('mouseenter', () => updatePacInfo(card.dataset.pac));
            });
            if (pacsSection) {
                pacsSection.addEventListener('mouseleave', () => updatePacInfo('default'));
            }
        }
    }

    /* ==================== SEÇÃO MAPA: LEAFLET INTERATIVO E GAVETA MOBILE ==================== */
    const locationCards = document.querySelectorAll('.pac-location-card');
    const pacListDrawer = document.querySelector('.pac-list');
    let map;
    let markers = [];

    function initLeafletMap() {
        if (typeof L === 'undefined' || !document.getElementById('leaflet-map') || !window.pacsLocations || window.pacsLocations.length === 0) return;
        const center = [-21.7642, -43.3502];
        map = L.map('leaflet-map').setView(center, 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ' OpenStreetMap contributors', maxZoom: 19
        }).addTo(map);
        const customIcon = L.divIcon({
            className: 'custom-pin', html: '<div class="marker-pin"></div>',
            iconSize: [30, 42], iconAnchor: [15, 42], popupAnchor: [0, -35]
        });
        window.pacsLocations.forEach((pac) => {
            const marker = L.marker([pac.lat, pac.lng], { icon: customIcon }).addTo(map);
            const popupContent = `
                <div class="leaflet-popup-content-wrapper">
                    <h3 class="leaflet-popup-title">${pac.nome}</h3>
                    <p class="leaflet-popup-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>${pac.endereco}</p>
                    <p class="leaflet-popup-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/></svg>${pac.horario}</p>
                    <p class="leaflet-popup-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>${pac.contato}</p>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${pac.lat},${pac.lng}" target="_blank" class="leaflet-popup-button"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/></svg>Como Chegar</a>
                </div>`;
            marker.bindPopup(popupContent, { autoClose: true, closeOnClick: true });
            marker.on('click', () => {
                locationCards.forEach(card => {
                    card.classList.toggle('active', card.dataset.pacId === pac.id);
                    if (card.dataset.pacId === pac.id) {
                        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
            marker.pacId = pac.id;
            markers.push(marker);
        });
        setTimeout(() => map.fitBounds(L.featureGroup(markers).getBounds().pad(0.1)), 100);
    }
    setTimeout(initLeafletMap, 500);

    locationCards.forEach((card) => {
        card.addEventListener('click', function() {
            const pacId = this.dataset.pacId;
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            locationCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const marker = markers.find(m => m.pacId === pacId);
            if (marker) {
                map.setView([lat, lng], 16, { animate: true, duration: 1 });
                setTimeout(() => marker.openPopup(), 500);
                if (isMobileDevice() && pacListDrawer) {
                    pacListDrawer.classList.remove('is-open');
                }
            }
        });
    });

    document.getElementById('recenter-map')?.addEventListener('click', () => {
        if (map && markers.length > 0) {
            map.fitBounds(L.featureGroup(markers).getBounds().pad(0.1), { animate: true, duration: 1 });
            locationCards.forEach(c => c.classList.remove('active'));
        }
    });

    if (isMobileDevice() && pacListDrawer) {
        const listHeader = pacListDrawer.querySelector('.pac-list-header');
        let startY, currentY, isDragging = false;

        const onTouchStart = (e) => {
            startY = e.touches[0].clientY;
            isDragging = true;
            pacListDrawer.style.transition = 'none';
        };

        const onTouchMove = (e) => {
            if (!isDragging) return;
            currentY = e.touches[0].clientY;
            const deltaY = currentY - startY;

            if (!pacListDrawer.classList.contains('is-open')) {
                const initialOffset = pacListDrawer.offsetHeight - 150;
                const newY = initialOffset + deltaY;
                pacListDrawer.style.transform = `translateY(${Math.max(0, newY)}px)`;
            } else {
                const openPosition = pacListDrawer.offsetTop;
                const newY = openPosition + deltaY;
                if (newY > openPosition) {
                    pacListDrawer.style.transform = `translateY(${deltaY}px)`;
                }
            }
        };

        const onTouchEnd = () => {
            if (!isDragging) return;
            isDragging = false;
            pacListDrawer.style.transition = '';
            pacListDrawer.style.transform = '';

            const deltaY = currentY - startY;
            
            if (pacListDrawer.classList.contains('is-open')) {
                if (deltaY > 80) pacListDrawer.classList.remove('is-open');
            } else {
                if (deltaY < -80) pacListDrawer.classList.add('is-open');
            }
        };
        
        listHeader.addEventListener('click', () => pacListDrawer.classList.toggle('is-open'));
        listHeader.addEventListener('touchstart', onTouchStart, { passive: true });
        listHeader.addEventListener('touchmove', onTouchMove, { passive: true });
        listHeader.addEventListener('touchend', onTouchEnd, { passive: true });
    }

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
                        const increment = endValue / 100;
                        const updateCounter = () => {
                            if (current < endValue) {
                                current += increment;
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

    /* ==================== CARDS DE NOTÍCIAS: COMPORTAMENTO NO MOBILE ==================== */
    const newsCards = document.querySelectorAll('.news-card');
    newsCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (isMobileDevice() && !card.classList.contains('overlay-visible')) {
                e.preventDefault();
                newsCards.forEach(c => c.classList.remove('overlay-visible'));
                card.classList.add('overlay-visible');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (isMobileDevice() && !e.target.closest('.news-card')) {
            newsCards.forEach(card => card.classList.remove('overlay-visible'));
        }
    });
});