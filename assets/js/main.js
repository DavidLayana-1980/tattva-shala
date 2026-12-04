document.addEventListener('DOMContentLoaded', () => {
    // 1. Menú móvil editorial (Botón circular arena + cajón a pantalla completa)
    const menuToggle = document.querySelector('#mobile-menu-toggle');
    const menuDrawer = document.querySelector('#mobile-menu-drawer');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');

    if (menuToggle && menuDrawer) {
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('is-active');
            menuDrawer.classList.toggle('is-open');
            document.body.style.overflow = menuDrawer.classList.contains('is-open') ? 'hidden' : '';
        });

        mobileLinks.forEach((link) => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('is-active');
                menuDrawer.classList.remove('is-open');
                document.body.style.overflow = '';
            });
        });
    }

    // 2. Telón: se retira tras 350ms para que el hero pinte antes de animar
    setTimeout(() => {
        document.body.classList.add('hy-site-ready');
    }, 350);

    // 3. Split por carácter de los titulares monumentales
    document.querySelectorAll('.hy-reveal-item .hy-word-line').forEach((word) => {
        const text = word.textContent.trim();
        word.setAttribute('aria-label', text);
        word.textContent = '';
        [...text].forEach((char, i) => {
            const span = document.createElement('span');
            span.className = 'hy-char';
            span.setAttribute('aria-hidden', 'true');
            span.style.setProperty('--i', i);
            span.textContent = char;
            word.appendChild(span);
        });
    });

    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger, Draggable);
    }

    // 4. Smooth Scroll (Lenis) sincronizado con el ticker de GSAP
    if (typeof Lenis !== 'undefined' && typeof gsap !== 'undefined') {
        const lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true
        });

        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);

        document.querySelectorAll('a[href*="#"]').forEach((link) => {
            const url = new URL(link.href);
            const id = url.hash.slice(1);
            if (url.pathname !== window.location.pathname || !id) return;
            const target = document.getElementById(id);
            if (!target) return;
            link.addEventListener('click', (e) => {
                e.preventDefault();
                lenis.scrollTo(target, { offset: -100 });
            });
        });
    }

    // 5. Animaciones GSAP + Carrusel Arrastrable
    if (typeof gsap !== 'undefined') {
        const heroChars = document.querySelectorAll('.hy-reveal-item .hy-char');
        gsap.set(heroChars, {
            autoAlpha: 1,
            y: 100,
            rotateX: -75,
            rotateY: 15,
            transformPerspective: 1000
        });
        gsap.to(heroChars, {
            opacity: 1,
            y: 0,
            x: 0,
            rotation: 0,
            rotationX: 0,
            rotationY: 0,
            skewX: 0,
            skewY: 0,
            duration: 1.4,
            ease: 'power3.out',
            stagger: 0.035,
            clearProps: 'transform'
        });

        gsap.fromTo('.hy-photo-enter',
            { y: 160, rotation: -12, opacity: 0 },
            { y: 0, rotation: 0, opacity: 1, duration: 1.4, ease: 'power3.out', delay: 0.2 }
        );

        gsap.utils.toArray('.reveal-up').forEach((elem) => {
            gsap.fromTo(elem,
                { y: 60, rotation: 3, opacity: 0 },
                {
                    y: 0,
                    rotation: 0,
                    opacity: 1,
                    duration: 0.9,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: elem,
                        start: 'top 86%',
                        once: true
                    }
                }
            );
        });

        gsap.utils.toArray('.reveal-stagger').forEach((group) => {
            gsap.from(group.children, {
                y: 60,
                rotation: 3,
                opacity: 0,
                duration: 0.9,
                ease: 'power3.out',
                stagger: 0.12,
                scrollTrigger: {
                    trigger: group,
                    start: 'top 85%',
                    once: true
                }
            });
        });

        gsap.from('.shala-class-row', {
            y: 60,
            rotation: 3,
            opacity: 0,
            duration: 0.9,
            ease: 'power3.out',
            stagger: 0.12,
            scrollTrigger: {
                trigger: '.shala-class-row',
                start: 'top 85%',
                once: true
            }
        });

        const sliderWrapper = document.querySelector('#pillars-wrapper');
        const sliderTrack = document.querySelector('#pillars-track');
        const dragCursor = document.querySelector('#drag-cursor');

        if (sliderWrapper && sliderTrack) {
            const updateBounds = () => ({
                minX: Math.min(0, sliderWrapper.offsetWidth - sliderTrack.scrollWidth - 112),
                maxX: 0
            });

            const desktop = window.matchMedia('(min-width: 768px)');
            let draggable = null;

            const enableDrag = () => {
                if (draggable) return;
                draggable = Draggable.create(sliderTrack, {
                    type: 'x',
                    bounds: updateBounds(),
                    edgeResistance: 0.75,
                    dragResistance: 0.1,
                    cursor: 'grab',
                    activeCursor: 'grabbing',
                    onDrag() {
                        const tilt = gsap.utils.clamp(-5, 5, this.getVelocity('x') * -0.008);
                        gsap.to('.pillar-card', { rotation: tilt, duration: 0.35, ease: 'power3.out', overwrite: 'auto' });
                    },
                    onRelease() {
                        gsap.to('.pillar-card', { rotation: 0, duration: 0.9, ease: 'elastic.out(1, 0.45)' });
                    }
                })[0];
            };

            const disableDrag = () => {
                if (!draggable) return;
                draggable.kill();
                draggable = null;
                gsap.set(sliderTrack, { x: 0 });
            };

            const syncDrag = () => (desktop.matches ? enableDrag() : disableDrag());

            syncDrag();
            desktop.addEventListener('change', syncDrag);

            window.addEventListener('resize', () => {
                if (draggable) draggable.applyBounds(updateBounds());
            });

            if (dragCursor) {
                gsap.set(dragCursor, { scale: 0.5 });

                sliderWrapper.addEventListener('mouseenter', () => {
                    gsap.to(dragCursor, { opacity: 1, scale: 1, duration: 0.25 });
                });
                sliderWrapper.addEventListener('mouseleave', () => {
                    gsap.to(dragCursor, { opacity: 0, scale: 0.5, duration: 0.25 });
                });
                sliderWrapper.addEventListener('mousemove', (e) => {
                    gsap.to(dragCursor, {
                        x: e.clientX,
                        y: e.clientY,
                        duration: 0.15,
                        ease: 'power2.out'
                    });
                });
            }
        }
    }
});
