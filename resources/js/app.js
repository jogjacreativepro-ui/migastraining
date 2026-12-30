import { createIcons, House, Menu, X, ArrowRight, ArrowLeft, ArrowUpRight, CheckCircle2, Calendar, Clock, Award, BookOpen, ShieldCheck, Bell, LogOut, User, Users, ClipboardList, CheckSquare, FileText, MapPin, Phone, Mail, ChevronDown, ChevronLeft, ChevronRight, Plus, Pencil, Trash2, QrCode, Download, ExternalLink, Search, PlayCircle, Building2, Layers, SlidersHorizontal, Briefcase, HelpCircle, Lock, Info, Factory, MessageCircle, Copy, Check, Navigation, Map, Settings, Save, RotateCcw, Globe } from 'lucide';

const mountIcons = () => {
    createIcons({
        icons: {
            House,
            Menu,
            X,
            ArrowRight,
            ArrowLeft,
            ArrowUpRight,
            CheckCircle2,
            Calendar,
            Clock,
            Award,
            BookOpen,
            ShieldCheck,
            Bell,
            LogOut,
            User,
            Users,
            ClipboardList,
            CheckSquare,
            FileText,
            MapPin,
            Phone,
            Mail,
            ChevronDown,
            ChevronLeft,
            ChevronRight,
            Plus,
            Pencil,
            Trash2,
            QrCode,
            Download,
            ExternalLink,
            Search,
            PlayCircle,
            Building2,
            Layers,
            SlidersHorizontal,
            Briefcase,
            HelpCircle,
            Lock,
            Info,
            Factory,
            MessageCircle,
            Copy,
            Check,
            Navigation,
            Map,
            Settings,
            Save,
            RotateCcw,
            Globe,
        },
    });
};

const initAppInteractions = () => {
    mountIcons();

    const header = document.querySelector('#site-header');
    const menuButton = document.querySelector('#menu-toggle');
    const mobileMenu = document.querySelector('#mobile-menu');

    if (header) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('hidden') === false;
            menuButton.setAttribute('aria-expanded', String(isOpen));
            menuButton.innerHTML = isOpen
                ? '<i data-lucide="x" class="h-6 w-6"></i>'
                : '<i data-lucide="menu" class="h-6 w-6"></i>';
            mountIcons();
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Mega menu desktop + keyboard navigation
    if (header) {
        const sections = [...header.querySelectorAll('.nav-section')];
        const wide = matchMedia('(min-width: 1024px)');
        let closeTimer;

        const close = (restoreFocus = false) => {
            clearTimeout(closeTimer);
            sections.forEach((section) => {
                const button = section.querySelector('.nav-trigger');
                const panel = section.querySelector('.nav-panel');
                if (restoreFocus && button?.getAttribute('aria-expanded') === 'true') button.focus();
                button?.setAttribute('aria-expanded', 'false');
                if (panel) panel.hidden = true;
            });
            header.classList.remove('nav-open');
        };

        const open = (section) => {
            close();
            section.querySelector('.nav-trigger')?.setAttribute('aria-expanded', 'true');
            const panel = section.querySelector('.nav-panel');
            if (panel) panel.hidden = false;
            header.classList.add('nav-open');
        };

        sections.forEach((section) => {
            const trigger = section.querySelector('.nav-trigger');
            if (!trigger) return;

            section.addEventListener('pointerenter', (event) => {
                clearTimeout(closeTimer);
                if (wide.matches && event.pointerType === 'mouse') open(section);
            });
            section.addEventListener('pointerleave', (event) => {
                if (event.pointerType === 'mouse' && !section.contains(document.activeElement)) {
                    closeTimer = setTimeout(() => close(), 160);
                }
            });
            trigger.addEventListener('click', () => {
                trigger.getAttribute('aria-expanded') === 'true' ? close() : open(section);
            });
            trigger.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    open(section);
                    section.querySelector('.nav-panel a')?.focus();
                }
            });
            section.addEventListener('focusout', (event) => {
                if (!section.contains(event.relatedTarget)) {
                    closeTimer = setTimeout(() => close(), 120);
                }
            });
            section.addEventListener('focusin', () => clearTimeout(closeTimer));
            section.querySelectorAll('.nav-panel a').forEach((link) => {
                link.addEventListener('click', () => close());
            });
        });

        document.addEventListener('pointerdown', (event) => {
            if (!header.contains(event.target)) close();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            close(true);
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                menuButton?.click();
                menuButton?.focus();
            }
        });
        wide.addEventListener('change', () => {
            close();
            mobileMenu?.classList.add('hidden');
            menuButton?.setAttribute('aria-expanded', 'false');
        });

        const mobileGroups = [...header.querySelectorAll('.reliability-mobile-nav details')];
        mobileGroups.forEach((group) => {
            group.addEventListener('toggle', () => {
                if (group.open) {
                    mobileGroups.filter((other) => other !== group).forEach((other) => {
                        other.open = false;
                    });
                }
            });
        });
    }

    // Program Carousel (Seamless Infinite Loop + Automatic Right Scroll)
    document.querySelectorAll('[data-program-carousel]').forEach((carousel) => {
        const stage = carousel.querySelector('[data-program-stage]');
        const originalSlides = Array.from(carousel.querySelectorAll('[data-program-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-program-dot]'));
        const prevBtn = carousel.querySelector('[data-program-prev]');
        const nextBtn = carousel.querySelector('[data-program-next]');
        const status = carousel.querySelector('[data-program-status]');
        const count = originalSlides.length;
        if (!stage || !count) return;

        const isInfinite = count >= 2;
        const autoplayEnabled = isInfinite && carousel.dataset.programAutoplay !== 'false';
        const autoplayInterval = Math.max(1500, Number(carousel.dataset.programAutoplayInterval) || 3500);
        const initialAutoplayDelay = Math.min(1800, autoplayInterval);

        const markClone = (el) => {
            el.setAttribute('aria-hidden', 'true');
            el.dataset.clone = 'true';
            el.querySelectorAll('a, button').forEach((focusable) => focusable.setAttribute('tabindex', '-1'));
            return el;
        };

        if (isInfinite) {
            const beforeFrag = document.createDocumentFragment();
            const afterFrag = document.createDocumentFragment();
            originalSlides.forEach((slide) => {
                beforeFrag.appendChild(markClone(slide.cloneNode(true)));
                afterFrag.appendChild(markClone(slide.cloneNode(true)));
            });
            stage.prepend(beforeFrag);
            stage.append(afterFrag);
        }

        const slides = Array.from(stage.querySelectorAll('[data-program-slide]'));
        const middleOffset = isInfinite ? count : 0;

        const restoredIndex = originalSlides.findIndex(
            (slide) => slide.querySelector('.program-slide-link')?.getAttribute('href') === carousel.dataset.restoreProgram
        );
        const initialRealIndex = restoredIndex >= 0 ? restoredIndex : Math.min(2, count - 1);
        let activeRawIndex = -1;
        let targetRawIndex = middleOffset + initialRealIndex;
        let scrollFrame = 0;
        let scrollAnimFrame = 0;
        let settleTimer = 0;
        let autoplayTimer = 0;
        let autoplayReady = false;
        let hasSteppedOnce = false;
        let isScrolling = false;
        let ignoreScrollUntil = 0;
        let isInView = typeof IntersectionObserver === 'undefined';
        let isPointerDown = false;
        let isTabHidden = document.hidden;

        const toRealIndex = (rawIndex) => ((rawIndex % count) + count) % count;

        const getSetWidth = () => {
            if (!isInfinite || slides.length <= count) return 0;
            return slides[count].offsetLeft - slides[0].offsetLeft;
        };

        const withoutTransitions = (fn) => {
            stage.classList.add('is-repositioning');
            fn();
            void stage.offsetWidth;
            stage.classList.remove('is-repositioning');
        };

        const cancelScrollAnimation = () => {
            if (!scrollAnimFrame) return;
            window.cancelAnimationFrame(scrollAnimFrame);
            scrollAnimFrame = 0;
            stage.style.scrollSnapType = '';
            stage.style.scrollBehavior = '';
            isScrolling = false;
        };

        const jumpSilently = (deltaLeft) => {
            if (!deltaLeft) return;
            ignoreScrollUntil = performance.now() + 180;
            const prevSnap = stage.style.scrollSnapType;
            const prevBehavior = stage.style.scrollBehavior;
            stage.style.scrollSnapType = 'none';
            stage.style.scrollBehavior = 'auto';
            stage.scrollLeft += deltaLeft;
            stage.style.scrollBehavior = prevBehavior;
            stage.style.scrollSnapType = prevSnap;
        };

        const animateScrollTo = (targetLeft, duration = 560, onComplete = null) => {
            cancelScrollAnimation();
            const startLeft = stage.scrollLeft;
            const distance = targetLeft - startLeft;
            if (Math.abs(distance) < 1) {
                onComplete?.();
                return;
            }

            isScrolling = true;
            stage.style.scrollSnapType = 'none';
            stage.style.scrollBehavior = 'auto';
            const startTime = performance.now();

            const tick = (now) => {
                const progress = Math.min(1, (now - startTime) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                stage.scrollLeft = startLeft + distance * eased;

                if (progress < 1) {
                    scrollAnimFrame = window.requestAnimationFrame(tick);
                } else {
                    scrollAnimFrame = 0;
                    ignoreScrollUntil = performance.now() + 180;
                    stage.scrollLeft = targetLeft;
                    stage.style.scrollBehavior = '';
                    stage.style.scrollSnapType = '';
                    isScrolling = false;
                    onComplete?.();
                }
            };

            scrollAnimFrame = window.requestAnimationFrame(tick);
        };

        const updateActive = (rawIndex) => {
            if (rawIndex < 0 || rawIndex >= slides.length || rawIndex === activeRawIndex) return;
            activeRawIndex = rawIndex;
            const realIndex = toRealIndex(rawIndex);

            slides.forEach((slide, slideIndex) => {
                const distance = Math.abs(slideIndex - activeRawIndex);
                slide.classList.toggle('is-active', distance === 0);
                slide.classList.toggle('is-near', distance === 1);
                slide.classList.toggle('is-far', distance > 1);
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === realIndex;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });
            if (prevBtn) prevBtn.disabled = false;
            if (nextBtn) nextBtn.disabled = false;
            if (status) {
                status.textContent = `Program ${realIndex + 1} dari ${count}: ${originalSlides[realIndex].dataset.title}`;
            }
        };

        const findCenteredSlide = () => {
            const center = stage.getBoundingClientRect().left + stage.clientWidth / 2;
            let closestIndex = middleOffset;
            let closestDistance = Infinity;
            slides.forEach((slide, index) => {
                const rect = slide.getBoundingClientRect();
                const distance = Math.abs(rect.left + rect.width / 2 - center);
                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestIndex = index;
                }
            });
            updateActive(closestIndex);
            return closestIndex;
        };

        const normalizeLoop = () => {
            if (!isInfinite) return;
            const centered = findCenteredSlide();
            const setWidth = getSetWidth();
            if (!setWidth) return;

            if (centered < count) {
                withoutTransitions(() => {
                    jumpSilently(setWidth);
                    updateActive(centered + count);
                    targetRawIndex = centered + count;
                });
            } else if (centered >= count * 2) {
                withoutTransitions(() => {
                    jumpSilently(-setWidth);
                    updateActive(centered - count);
                    targetRawIndex = centered - count;
                });
            }
        };

        const centerOnRaw = (rawIndex, smooth = true) => {
            const clamped = Math.max(0, Math.min(slides.length - 1, rawIndex));
            const slide = slides[clamped];
            if (!slide) return;
            targetRawIndex = clamped;
            const stageRect = stage.getBoundingClientRect();
            const slideRect = slide.getBoundingClientRect();
            const offset = slideRect.left + slideRect.width / 2 - (stageRect.left + stage.clientWidth / 2);
            const targetLeft = stage.scrollLeft + offset;
            if (smooth) {
                animateScrollTo(targetLeft, 560, () => {
                    updateActive(clamped);
                    normalizeLoop();
                });
            } else {
                cancelScrollAnimation();
                jumpSilently(offset);
                updateActive(clamped);
            }
        };

        const shouldAutoplay = () => (
            autoplayEnabled &&
            autoplayReady &&
            isInView &&
            !isPointerDown &&
            !isTabHidden
        );

        const stopAutoplay = () => {
            if (autoplayTimer) {
                window.clearTimeout(autoplayTimer);
                autoplayTimer = 0;
            }
        };

        const stepBy = (delta, fromAutoplay = false) => {
            if (status) {
                status.setAttribute('aria-live', fromAutoplay ? 'off' : 'polite');
            }
            if (scrollAnimFrame) {
                centerOnRaw(targetRawIndex + delta, true);
            } else {
                normalizeLoop();
                centerOnRaw(activeRawIndex + delta, true);
            }
        };

        const scheduleAutoplay = (delay = hasSteppedOnce ? autoplayInterval : initialAutoplayDelay) => {
            stopAutoplay();
            if (!shouldAutoplay()) return;
            autoplayTimer = window.setTimeout(() => {
                autoplayTimer = 0;
                if (!shouldAutoplay()) return;
                hasSteppedOnce = true;
                stepBy(1, true);
                scheduleAutoplay(autoplayInterval);
            }, delay);
        };

        // Restore pop-forward hover animation on every visible card (real & cloned)
        slides.forEach((slide, rawIndex) => {
            slide.addEventListener('pointerenter', (event) => {
                if (event.pointerType !== 'mouse' || isScrolling) return;
                updateActive(rawIndex);
            });
        });

        stage.addEventListener('scroll', () => {
            if (!scrollFrame) {
                scrollFrame = window.requestAnimationFrame(() => {
                    scrollFrame = 0;
                    findCenteredSlide();
                });
            }
            if (scrollAnimFrame || performance.now() < ignoreScrollUntil) {
                return;
            }
            isScrolling = true;
            stopAutoplay();
            window.clearTimeout(settleTimer);
            settleTimer = window.setTimeout(() => {
                isScrolling = false;
                normalizeLoop();
                hasSteppedOnce = true;
                scheduleAutoplay(autoplayInterval);
            }, 140);
        }, { passive: true });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                hasSteppedOnce = true;
                if (status) status.setAttribute('aria-live', 'polite');
                const targetReal = Number(dot.dataset.programDot);
                const candidates = isInfinite
                    ? [targetReal, targetReal + count, targetReal + count * 2]
                    : [targetReal];
                const nearest = candidates.reduce((best, cand) =>
                    Math.abs(cand - activeRawIndex) < Math.abs(best - activeRawIndex) ? cand : best
                );
                centerOnRaw(nearest, true);
                scheduleAutoplay(autoplayInterval);
            });
        });

        prevBtn?.addEventListener('click', () => {
            hasSteppedOnce = true;
            stepBy(-1, false);
            scheduleAutoplay(autoplayInterval);
        });
        nextBtn?.addEventListener('click', () => {
            hasSteppedOnce = true;
            stepBy(1, false);
            scheduleAutoplay(autoplayInterval);
        });

        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                hasSteppedOnce = true;
                stepBy(-1, false);
                scheduleAutoplay(autoplayInterval);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                hasSteppedOnce = true;
                stepBy(1, false);
                scheduleAutoplay(autoplayInterval);
            }
        });

        if (autoplayEnabled) {
            stage.addEventListener('pointerdown', () => {
                isPointerDown = true;
                ignoreScrollUntil = 0;
                cancelScrollAnimation();
                stopAutoplay();
            });
            stage.addEventListener('wheel', () => {
                ignoreScrollUntil = 0;
                cancelScrollAnimation();
                stopAutoplay();
            }, { passive: true });
            const releasePointer = () => {
                if (!isPointerDown) return;
                isPointerDown = false;
                scheduleAutoplay(autoplayInterval);
            };
            window.addEventListener('pointerup', releasePointer);
            window.addEventListener('pointercancel', releasePointer);

            document.addEventListener('visibilitychange', () => {
                isTabHidden = document.hidden;
                if (isTabHidden) {
                    stopAutoplay();
                } else {
                    scheduleAutoplay(autoplayInterval);
                }
            });

            if (typeof IntersectionObserver !== 'undefined') {
                const autoplayObserver = new IntersectionObserver((entries) => {
                    const entry = entries[0];
                    isInView = Boolean(entry?.isIntersecting);
                    if (isInView) {
                        scheduleAutoplay();
                    } else {
                        stopAutoplay();
                    }
                }, { threshold: 0.2 });
                autoplayObserver.observe(carousel);
            }
        }

        window.requestAnimationFrame(() => {
            withoutTransitions(() => {
                centerOnRaw(middleOffset + initialRealIndex, false);
            });
            autoplayReady = true;
            scheduleAutoplay();
        });
    });

    // Living Portrait Frameless Auto-Cycle (smooth automatic alternation when visible)
    document.querySelectorAll('[data-living-portrait]').forEach((portrait) => {
        let currentPose = 0;
        let initialTimer = 0;
        let cycleTimer = 0;
        let isInView = false;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        const setPose = (nextPose) => {
            currentPose = nextPose === 1 ? 1 : 0;
            portrait.dataset.pose = String(currentPose);
        };

        const stopCycle = () => {
            if (initialTimer) {
                window.clearTimeout(initialTimer);
                initialTimer = 0;
            }
            if (cycleTimer) {
                window.clearInterval(cycleTimer);
                cycleTimer = 0;
            }
        };

        const startCycle = () => {
            stopCycle();
            if (reducedMotion.matches || !isInView) return;
            // Begin first smooth shift quickly (~1.8s) so motion is felt naturally, then alternate every 3.4s
            initialTimer = window.setTimeout(() => {
                setPose(currentPose === 0 ? 1 : 0);
                cycleTimer = window.setInterval(() => {
                    setPose(currentPose === 0 ? 1 : 0);
                }, 3400);
            }, 1800);
        };

        const visibilityObserver = new IntersectionObserver((entries) => {
            const entry = entries[0];
            isInView = Boolean(entry?.isIntersecting);
            if (isInView) {
                startCycle();
            } else {
                stopCycle();
            }
        }, { threshold: 0.2 });
        visibilityObserver.observe(portrait);

        reducedMotion.addEventListener('change', () => {
            if (reducedMotion.matches) {
                stopCycle();
                setPose(0);
            } else {
                startCycle();
            }
        });
    });

    // Editorial Pathway Switcher (Jalur Belajar) — click, wheel-scroll, stepper & keyboard
    document.querySelectorAll('[data-pathway-switcher]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const panels = [...root.querySelectorAll('[role="tabpanel"]')];
        const tablist = root.querySelector('[role="tablist"]');
        const railWrap = root.querySelector('[data-pathway-rail]');
        const counter = root.querySelector('[data-pathway-counter]');
        const prevBtn = root.querySelector('[data-pathway-prev]');
        const nextBtn = root.querySelector('[data-pathway-next]');
        if (!tabs.length || !panels.length) return;

        let activeIndex = Math.max(0, tabs.findIndex((t) => t.getAttribute('aria-selected') === 'true'));
        let wheelCooldownUntil = 0;

        const activateTab = (index, moveFocus = false) => {
            activeIndex = Math.max(0, Math.min(tabs.length - 1, index));

            tabs.forEach((tab, i) => {
                const isActive = i === activeIndex;
                tab.setAttribute('aria-selected', String(isActive));
                tab.tabIndex = isActive ? 0 : -1;
                if (isActive && moveFocus) {
                    tab.focus();
                }
            });

            panels.forEach((panel, i) => {
                panel.hidden = i !== activeIndex;
            });

            if (railWrap) {
                railWrap.style.setProperty('--pathway-index', String(activeIndex));
            }
            if (counter) {
                counter.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(tabs.length).padStart(2, '0')}`;
            }
            if (prevBtn) {
                prevBtn.disabled = activeIndex === 0;
            }
            if (nextBtn) {
                nextBtn.disabled = activeIndex === tabs.length - 1;
            }
        };

        activateTab(activeIndex, false);

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(index));
            tab.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                    event.preventDefault();
                    activateTab((index + 1) % tabs.length, true);
                } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                    event.preventDefault();
                    activateTab((index - 1 + tabs.length) % tabs.length, true);
                } else if (event.key === 'Home') {
                    event.preventDefault();
                    activateTab(0, true);
                } else if (event.key === 'End') {
                    event.preventDefault();
                    activateTab(tabs.length - 1, true);
                }
            });
        });

        prevBtn?.addEventListener('click', () => activateTab(activeIndex - 1));
        nextBtn?.addEventListener('click', () => activateTab(activeIndex + 1));

        tablist?.addEventListener('wheel', (event) => {
            if (Math.abs(event.deltaY) < 8) return;
            const goingDown = event.deltaY > 0;
            const canStep = goingDown ? activeIndex < tabs.length - 1 : activeIndex > 0;
            if (!canStep) return;

            event.preventDefault();
            const now = Date.now();
            if (now < wheelCooldownUntil) return;
            wheelCooldownUntil = now + 300;
            activateTab(activeIndex + (goingDown ? 1 : -1));
        }, { passive: false });
    });

    // Editorial Article Index Live Preview Sync
    document.querySelectorAll('[data-article-index]').forEach((root) => {
        const triggers = [...root.querySelectorAll('[data-article-trigger]')];
        const frames = [...root.querySelectorAll('[data-article-frame]')];
        const captions = [...root.querySelectorAll('[data-article-caption]')];
        if (!triggers.length || !frames.length) return;

        const setActive = (index) => {
            triggers.forEach((el, i) => {
                el.dataset.active = String(i === index);
            });
            frames.forEach((el, i) => {
                el.dataset.active = String(i === index);
            });
            captions.forEach((el, i) => {
                el.hidden = i !== index;
            });
        };

        triggers.forEach((trigger, index) => {
            trigger.addEventListener('mouseenter', () => setActive(index));
            trigger.addEventListener('focus', () => setActive(index));
        });
    });

    // Learning Approach: Editorial Reveal + Crisp Stat Counter Roll-Up
    document.querySelectorAll('[data-approach-section]').forEach((section) => {
        const counters = [...section.querySelectorAll('[data-approach-count]')];
        let counted = false;

        const runCounters = () => {
            if (counted) return;
            counted = true;
            counters.forEach((el) => {
                const target = Number(el.dataset.approachCount) || 0;
                if (target <= 0) {
                    el.textContent = String(target);
                    return;
                }
                const duration = Math.min(950, 480 + target * 28);
                const startTime = performance.now();
                const step = (now) => {
                    const progress = Math.min(1, (now - startTime) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = String(Math.round(target * eased));
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        el.textContent = String(target);
                    }
                };
                el.textContent = '0';
                window.requestAnimationFrame(step);
            });
        };

        const revealSection = () => {
            section.classList.add('is-visible');
            runCounters();
        };

        if (typeof IntersectionObserver !== 'undefined') {
            const approachObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        revealSection();
                        approachObserver.unobserve(section);
                    }
                });
            }, { threshold: 0.16 });
            approachObserver.observe(section);
        } else {
            revealSection();
        }
    });

    // Instructors Section: Staggered Editorial Reveal
    document.querySelectorAll('[data-instructors-section]').forEach((section) => {
        if (typeof IntersectionObserver !== 'undefined') {
            const instructorsObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        section.classList.add('is-visible');
                        instructorsObserver.unobserve(section);
                    }
                });
            }, { threshold: 0.14 });
            instructorsObserver.observe(section);
        } else {
            section.classList.add('is-visible');
        }
    });

    // Participant Experience Centerpiece: Masked Reveal + Horizontal Expanding Editorial Blades
    document.querySelectorAll('[data-experience-section]').forEach((section) => {
        if (typeof IntersectionObserver !== 'undefined') {
            const expObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        section.classList.add('is-visible');
                        expObserver.unobserve(section);
                    }
                });
            }, { threshold: 0.14 });
            expObserver.observe(section);
        } else {
            section.classList.add('is-visible');
        }

        const deck = section.querySelector('[data-exp-deck]');
        if (!deck) return;
        const blades = [...deck.querySelectorAll('[data-exp-blade]')];
        const triggers = [...deck.querySelectorAll('[data-exp-trigger]')];
        if (!blades.length) return;

        const desktopQuery = window.matchMedia('(min-width: 1024px)');
        let activeIndex = 0;
        let hoverIntentTimer = 0;

        const activateBlade = (nextIndex, moveFocus = false) => {
            const clamped = Math.max(0, Math.min(blades.length - 1, nextIndex));
            if (clamped === activeIndex && !moveFocus) return;
            activeIndex = clamped;

            blades.forEach((blade, idx) => {
                const isActive = idx === activeIndex;
                blade.dataset.active = String(isActive);
                const trigger = triggers[idx];
                if (trigger) {
                    trigger.setAttribute('aria-expanded', String(isActive));
                    if (isActive && moveFocus) trigger.focus();
                }
            });
        };

        blades.forEach((blade, idx) => {
            const trigger = triggers[idx];

            trigger?.addEventListener('click', () => {
                window.clearTimeout(hoverIntentTimer);
                activateBlade(idx);
            });

            blade.addEventListener('pointerenter', (event) => {
                if (event.pointerType !== 'mouse' || !desktopQuery.matches) return;
                if (idx === activeIndex) return;
                window.clearTimeout(hoverIntentTimer);
                hoverIntentTimer = window.setTimeout(() => activateBlade(idx), 65);
            });

            blade.addEventListener('pointerleave', () => {
                window.clearTimeout(hoverIntentTimer);
            });

            trigger?.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                    event.preventDefault();
                    activateBlade((idx + 1) % blades.length, true);
                } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    activateBlade((idx - 1 + blades.length) % blades.length, true);
                } else if (event.key === 'Home') {
                    event.preventDefault();
                    activateBlade(0, true);
                } else if (event.key === 'End') {
                    event.preventDefault();
                    activateBlade(blades.length - 1, true);
                }
            });
        });
    });

    // Contact & Location Hub Reveal
    document.querySelectorAll('[data-contact-section]').forEach((section) => {
        if (typeof IntersectionObserver !== 'undefined') {
            const contactObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        section.classList.add('is-visible');
                        contactObserver.unobserve(section);
                    }
                });
            }, { threshold: 0.12 });
            contactObserver.observe(section);
        } else {
            section.classList.add('is-visible');
        }
    });

    // Reveal on scroll
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));

    // Scrollspy for homepage anchor links
    const spyLinks = [...document.querySelectorAll('#site-header a[href^="#"]')];
    const spySections = [...document.querySelectorAll('main section[id], footer[id]')];
    if (spyLinks.length && spySections.length) {
        const activate = (id) => {
            spyLinks.forEach((link) => {
                const active = link.getAttribute('href') === `#${id}`;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'page');
                else link.removeAttribute('aria-current');
            });
        };
        const spyObserver = new IntersectionObserver((entries) => {
            const visible = entries
                .filter((e) => e.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
            if (visible) activate(visible.target.id);
        }, { rootMargin: '-25% 0px -60% 0px', threshold: [0.05, 0.2, 0.45] });
        spySections.forEach((s) => spyObserver.observe(s));
        activate('home');
    }

    // Consent-gated forms & busy submit states
    document.querySelectorAll('[data-consent-form], [data-consent-gated-form]').forEach((form) => {
        const submitButton = form.querySelector('button[type="submit"], [type="submit"]');
        if (!submitButton) return;
        const sync = () => {
            submitButton.disabled = !form.checkValidity();
        };
        form.addEventListener('input', sync);
        form.addEventListener('change', sync);
        form.addEventListener('submit', (event) => {
            sync();
            if (submitButton.disabled) {
                event.preventDefault();
                form.reportValidity();
            }
        });
        sync();
    });

    document.querySelectorAll('[data-busy-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (!button || !form.checkValidity()) return;
            if (button.name) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = button.name;
                hidden.value = button.value;
                form.append(hidden);
            }
            button.disabled = true;
            button.textContent = 'Memproses…';
            form.setAttribute('aria-busy', 'true');
        });
    });

    // Livewire exam countdown timer helper
    document.querySelectorAll('[data-exam-expiry]').forEach((expiry) => {
        const end = new Date(expiry.dataset.examExpiry).getTime();
        const tick = () => {
            const seconds = Math.max(0, Math.floor((end - Date.now()) / 1000));
            expiry.textContent = seconds
                ? `Sisa waktu ${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
                : 'Waktu habis. Kirim jawaban untuk melihat hasil.';
        };
        tick();
        setInterval(tick, 1000);
    });

    // Interactive Map Mode Switcher (Peta / Satelit) & Smooth Load State
    document.querySelectorAll('[data-interactive-map]').forEach((container) => {
        const iframe = container.querySelector('[data-map-iframe]');
        const buttons = [...container.querySelectorAll('[data-map-mode-btn]')];
        if (!iframe || !buttons.length) return;

        let loadFallback = 0;

        const finishLoading = () => {
            window.clearTimeout(loadFallback);
            container.dataset.mapLoading = 'false';
        };

        iframe.addEventListener('load', finishLoading);

        // Safety fallback in case iframe already loaded before listener bound
        loadFallback = window.setTimeout(finishLoading, 2400);

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.mapModeBtn || 'roadmap';
                const targetSrc = btn.dataset.mapSrc;
                if (!targetSrc || container.dataset.mapMode === mode) return;

                container.dataset.mapMode = mode;
                container.dataset.mapLoading = 'true';

                buttons.forEach((other) => {
                    const isActive = other === btn;
                    other.setAttribute('aria-pressed', String(isActive));
                    other.dataset.active = String(isActive);
                });

                window.clearTimeout(loadFallback);
                loadFallback = window.setTimeout(finishLoading, 3200);
                iframe.src = targetSrc;
            });
        });
    });

    // One-click Copy Address Controls with Accessible Feedback
    document.querySelectorAll('[data-copy-address]').forEach((button) => {
        let resetTimer = 0;
        const label = button.querySelector('[data-copy-label]');
        const defaultText = label?.textContent?.trim() || 'Salin alamat';
        const copiedText = button.dataset.copiedLabel || 'Alamat tersalin';

        const copyText = async (text) => {
            if (navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(text);
                    return true;
                } catch {
                    // Fallback below
                }
            }
            const area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            let ok = false;
            try {
                ok = document.execCommand('copy');
            } catch {
                ok = false;
            }
            document.body.removeChild(area);
            return ok;
        };

        button.addEventListener('click', async () => {
            const text = button.dataset.copyAddress;
            if (!text) return;
            const ok = await copyText(text);
            if (!ok) return;

            button.dataset.copied = 'true';
            if (label) label.textContent = copiedText;
            window.clearTimeout(resetTimer);
            resetTimer = window.setTimeout(() => {
                button.dataset.copied = 'false';
                if (label) label.textContent = defaultText;
            }, 2200);
        });
    });

    // Admin Sidebar Scroll Position Persistence & Active Item Visibility
    document.querySelectorAll('[data-admin-sidebar-nav]').forEach((nav) => {
        const storageKey = 'migas.admin.sidebar.scrollTop';
        let saveFrame = 0;

        const saveScroll = () => {
            try {
                sessionStorage.setItem(storageKey, String(Math.max(0, Math.round(nav.scrollTop))));
            } catch {
                // Ignore storage quota/privacy mode errors
            }
        };

        const ensureActiveVisible = (smooth = false) => {
            const active = nav.querySelector('[aria-current="page"]');
            if (!active) return;
            const navRect = nav.getBoundingClientRect();
            const activeRect = active.getBoundingClientRect();
            if (navRect.height === 0) return;

            const pad = 24;
            if (activeRect.top < navRect.top + pad || activeRect.bottom > navRect.bottom - pad) {
                const target = nav.scrollTop + (activeRect.top - navRect.top) - (nav.clientHeight / 2) + (activeRect.height / 2);
                nav.scrollTo({
                    top: Math.max(0, target),
                    behavior: smooth && !window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'smooth' : 'auto',
                });
                saveScroll();
            }
        };

        nav.addEventListener('scroll', () => {
            if (saveFrame) return;
            saveFrame = window.requestAnimationFrame(() => {
                saveFrame = 0;
                saveScroll();
            });
        }, { passive: true });

        nav.querySelectorAll('a[href]').forEach((link) => {
            link.addEventListener('click', saveScroll);
        });

        document.querySelectorAll('[data-admin-sidebar-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                window.requestAnimationFrame(() => ensureActiveVisible(false));
            });
        });

        window.addEventListener('pagehide', saveScroll);
        ensureActiveVisible(false);
    });
};

document.addEventListener('DOMContentLoaded', initAppInteractions);
document.addEventListener('livewire:navigated', mountIcons);
document.addEventListener('livewire:init', () => {
    if (window.Livewire?.hook) {
        window.Livewire.hook('morph.updated', () => {
            window.requestAnimationFrame(mountIcons);
        });
    }
});
