/* ==========================================================================
   ATMA CREATIVE - GSAP & SCROLLTRIGGER MOTION SYSTEM
   60fps GPU-accelerated animations (transform & opacity only), zero CLS,
   viewport once: true (amount ~0.2), and full prefers-reduced-motion support.
   ========================================================================== */

(function () {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function formatCounterValue(val, decimals, prefix, suffix) {
    const num = decimals > 0 ? Number(val).toFixed(decimals) : Math.round(val).toString();
    return `${prefix}${num}${suffix}`;
  }

  // Ensure all count-up elements show their final values immediately when reduced motion is active
  function applyInstantCounters() {
    document.querySelectorAll('[data-count-target]').forEach((el) => {
      const target = parseFloat(el.getAttribute('data-count-target') || '0');
      const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
      const prefix = el.getAttribute('data-count-prefix') || '';
      const suffix = el.getAttribute('data-count-suffix') || '';
      el.textContent = formatCounterValue(target, decimals, prefix, suffix);
    });
  }

  // Helper: Batch staggered fade-up reveal on scroll (equivalent to once: true, amount: 0.2)
  function revealGroup(containerSelector, itemSelector, options = {}) {
    const containers = document.querySelectorAll(containerSelector);
    if (!containers.length) return;

    const {
      y = 28,
      duration = 0.65,
      stagger = 0.1,
      start = 'top 80%'
    } = options;

    containers.forEach((container) => {
      const items = container.querySelectorAll(itemSelector);
      if (!items.length) return;

      gsap.from(items, {
        y,
        opacity: 0,
        duration,
        stagger,
        ease: 'power3.out',
        force3D: true,
        clearProps: 'transform,opacity,willChange',
        scrollTrigger: {
          trigger: container,
          start,
          once: true
        }
      });
    });
  }

  // Helper: Reveal individual elements on scroll
  function revealSingles(selector, options = {}) {
    const elements = document.querySelectorAll(selector);
    if (!elements.length) return;

    const {
      y = 26,
      duration = 0.65,
      start = 'top 80%'
    } = options;

    elements.forEach((el) => {
      gsap.from(el, {
        y,
        opacity: 0,
        duration,
        ease: 'power3.out',
        force3D: true,
        clearProps: 'transform,opacity,willChange',
        scrollTrigger: {
          trigger: el,
          start,
          once: true
        }
      });
    });
  }

  // Public API so dynamic scripts (like portfolio.js filter) can animate rendered cards
  window.AtmaAnimations = {
    animatePortfolioCards: function (isInitial = false) {
      const container = document.getElementById('portfolio-grid-container');
      if (!container) return;
      const cards = container.querySelectorAll('.portfolio-card');
      if (!cards.length || prefersReducedMotion || typeof gsap === 'undefined') return;

      gsap.killTweensOf(cards);

      if (isInitial && typeof ScrollTrigger !== 'undefined') {
        gsap.from(cards, {
          y: 28,
          opacity: 0,
          duration: 0.6,
          stagger: 0.09,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange',
          scrollTrigger: {
            trigger: container,
            start: 'top 82%',
            once: true
          }
        });
      } else {
        gsap.from(cards, {
          y: 20,
          opacity: 0,
          scale: 0.98,
          duration: 0.45,
          stagger: 0.07,
          ease: 'power2.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }
    },

    // Safety helper: ensure a target section (e.g. #layanan) never stays hidden at opacity: 0
    ensureSectionVisible: function (sectionEl) {
      if (!sectionEl || typeof gsap === 'undefined') return;
      if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.getAll().forEach((st) => {
          if (st.trigger && sectionEl.contains(st.trigger)) {
            st.kill(false);
          }
        });
      }
      const revealEls = sectionEl.querySelectorAll(
        '.services-pill-badge, .services-headline, .services-subtext, .services-accent-divider, .srv-card, .srv-checklist-item, .section-header'
      );
      if (revealEls.length) {
        gsap.killTweensOf(revealEls);
        gsap.to(revealEls, {
          opacity: 1,
          y: 0,
          scale: 1,
          scaleX: 1,
          duration: 0.45,
          stagger: 0.03,
          ease: 'power2.out',
          overwrite: 'auto',
          clearProps: 'transform,opacity,willChange'
        });
      }
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    if (prefersReducedMotion || typeof gsap === 'undefined') {
      applyInstantCounters();
      return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    // ----------------------------------------------------------------------
    // 0. UNIVERSAL NAVBAR ENTRANCE ANIMATION (ALL PUBLIC PAGES)
    // ----------------------------------------------------------------------
    const siteHeaderEl = document.querySelector('.site-header');
    if (siteHeaderEl) {
      gsap.context(() => {
        gsap.from(siteHeaderEl, {
          y: -30,
          opacity: 0,
          duration: 0.7,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }, siteHeaderEl);
    }

    // ----------------------------------------------------------------------
    // 1. HERO SECTION: Staggered Fade-Up + Laptop Scale-Up + Pop-In Cards + 3D Parallax
    // ----------------------------------------------------------------------
    const heroSection = document.querySelector('.hero-section');
    if (heroSection) {
      // Left Column Staggered Fade-Up: Badge (0s) -> Headline (0.1s) -> Subheadline (0.2s)
      const heroBadge = heroSection.querySelector('.hero-badge');
      const heroTitle = heroSection.querySelector('.hero-title');
      const heroSubtitle = heroSection.querySelector('.hero-subtitle');

      const leftSequence = [
        { el: heroBadge, delay: 0 },
        { el: heroTitle, delay: 0.1 },
        { el: heroSubtitle, delay: 0.2 }
      ];

      leftSequence.forEach(({ el, delay }) => {
        if (!el) return;
        gsap.from(el, {
          y: 26,
          opacity: 0,
          duration: 0.65,
          delay,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      });

      // Laptop Mockup: Scale-Up (0.95 -> 1.0) & Fade-In (0.7s ease-out)
      const laptopStage = heroSection.querySelector('.laptop-stage');
      if (laptopStage) {
        gsap.from(laptopStage, {
          scale: 0.95,
          opacity: 0,
          duration: 0.7,
          ease: 'power2.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }

      // 4 Floating Icon Cards: Sequential Pop-In Spring after laptop appears
      const floatingSlots = heroSection.querySelectorAll('.floating-card-slot');
      if (floatingSlots.length) {
        gsap.from(floatingSlots, {
          scale: 0.68,
          y: 16,
          opacity: 0,
          duration: 0.6,
          delay: 0.55,
          stagger: 0.1,
          ease: 'back.out(1.75)',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }

      // Subtle 3D Mouse Parallax (opposite cursor movement) on pointer devices
      const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
      const parallaxLaptop = heroSection.querySelector('.hero-parallax-laptop');
      const parallaxCards = heroSection.querySelector('.hero-parallax-cards');

      if (supportsHover && parallaxLaptop && parallaxCards) {
        const laptopX = gsap.quickTo(parallaxLaptop, 'x', { duration: 0.55, ease: 'power3.out' });
        const laptopY = gsap.quickTo(parallaxLaptop, 'y', { duration: 0.55, ease: 'power3.out' });
        const laptopRY = gsap.quickTo(parallaxLaptop, 'rotationY', { duration: 0.6, ease: 'power3.out' });
        const laptopRX = gsap.quickTo(parallaxLaptop, 'rotationX', { duration: 0.6, ease: 'power3.out' });

        const cardsX = gsap.quickTo(parallaxCards, 'x', { duration: 0.5, ease: 'power3.out' });
        const cardsY = gsap.quickTo(parallaxCards, 'y', { duration: 0.5, ease: 'power3.out' });
        const cardsRY = gsap.quickTo(parallaxCards, 'rotationY', { duration: 0.55, ease: 'power3.out' });
        const cardsRX = gsap.quickTo(parallaxCards, 'rotationX', { duration: 0.55, ease: 'power3.out' });

        heroSection.addEventListener('mousemove', (e) => {
          const rect = heroSection.getBoundingClientRect();
          const nx = (e.clientX - rect.left) / rect.width - 0.5;
          const ny = (e.clientY - rect.top) / rect.height - 0.5;

          laptopX(-nx * 16);
          laptopY(-ny * 12);
          laptopRY(-nx * 5);
          laptopRX(ny * 4);

          cardsX(-nx * 28);
          cardsY(-ny * 22);
          cardsRY(-nx * 7);
          cardsRX(ny * 5);
        });

        heroSection.addEventListener('mouseleave', () => {
          laptopX(0); laptopY(0); laptopRY(0); laptopRX(0);
          cardsX(0); cardsY(0); cardsRY(0); cardsRX(0);
        });
      }
    }

    // ----------------------------------------------------------------------
    // 1B. ABOUT US HERO ("TENTANG KAMI" - GSAP CONTEXT TIMELINE & PARALLAX)
    // ----------------------------------------------------------------------
    const aboutHero = document.querySelector('.about-hero');
    if (aboutHero) {
      const aboutCtx = gsap.context(() => {
        const accentPill = aboutHero.querySelector('.about-accent-pill');
        const titleLines = aboutHero.querySelectorAll('.about-title-line');
        const heroDesc = aboutHero.querySelector('.about-hero-desc');
        const heroCta = aboutHero.querySelector('.about-outline-cta');
        const photoWipe = aboutHero.querySelector('.about-photo-wipe');
        const photoImg = aboutHero.querySelector('.about-photo-img');
        const metricsCard = aboutHero.querySelector('.about-metrics-card');
        const metricNums = aboutHero.querySelectorAll('.about-metric-num[data-count-target]');

        const tl = gsap.timeline();

        // Left column stagger: orange bar -> H1 masked reveal -> paragraph & CTA
        if (accentPill) {
          tl.from(accentPill, {
            scaleX: 0,
            transformOrigin: 'left center',
            duration: 0.55,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,willChange'
          }, 0.12);
        }

        if (titleLines.length) {
          tl.from(titleLines, {
            yPercent: 100,
            duration: 0.85,
            stagger: 0.12,
            ease: 'power4.out',
            force3D: true,
            clearProps: 'transform,willChange'
          }, 0.2);
        }

        const descAndCta = [heroDesc, heroCta].filter(Boolean);
        if (descAndCta.length) {
          tl.from(descAndCta, {
            y: 25,
            opacity: 0,
            duration: 0.65,
            stagger: 0.12,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,opacity,willChange'
          }, 0.45);
        }

        // 3. Right slanted photo diagonal wipe + inner image scale 1.08 -> 1
        if (photoWipe) {
          tl.fromTo(
            photoWipe,
            { clipPath: 'inset(0 0 0 100%)' },
            {
              clipPath: 'inset(0 0 0 0%)',
              duration: 1.1,
              ease: 'power3.inOut',
              clearProps: 'clipPath'
            },
            0.22
          );
        }

        if (photoImg) {
          tl.from(photoImg, {
            scale: 1.08,
            duration: 1.1,
            ease: 'power3.inOut',
            force3D: true,
            clearProps: 'transform,willChange'
          }, 0.22);
        }

        // 4. Floating metrics card slides up + count-up numbers
        if (metricsCard) {
          tl.from(metricsCard, {
            y: 40,
            opacity: 0,
            duration: 0.75,
            ease: 'back.out(1.4)',
            force3D: true,
            clearProps: 'transform,opacity,willChange'
          }, '-=0.4');
        }

        metricNums.forEach((el) => {
          const target = parseFloat(el.getAttribute('data-count-target') || '0');
          const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
          const prefix = el.getAttribute('data-count-prefix') || '';
          const suffix = el.getAttribute('data-count-suffix') || '';
          const counter = { value: 0 };

          el.textContent = formatCounterValue(0, decimals, prefix, suffix);
          tl.to(counter, {
            value: target,
            duration: 1.5,
            ease: 'power2.out',
            onUpdate: () => {
              el.textContent = formatCounterValue(counter.value, decimals, prefix, suffix);
            },
            onComplete: () => {
              el.textContent = formatCounterValue(target, decimals, prefix, suffix);
            }
          }, '<');
        });

        // 5. Ambient floating blobs
        aboutHero.querySelectorAll('.about-blob').forEach((blob, idx) => {
          gsap.to(blob, {
            y: '+=12',
            rotation: idx % 2 === 0 ? 2 : -2,
            repeat: -1,
            yoyo: true,
            duration: 5 + idx * 0.5,
            ease: 'sine.inOut',
            force3D: true
          });
        });

        // 6. Desktop 3D Mouse Parallax (photo +-8px, floating metrics card +-15px)
        const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        const photoParallax = aboutHero.querySelector('.about-photo-parallax');
        const metricsParallax = aboutHero.querySelector('.about-metrics-parallax');

        if (supportsHover && photoParallax && metricsParallax) {
          const photoX = gsap.quickTo(photoParallax, 'x', { duration: 0.55, ease: 'power3.out' });
          const photoY = gsap.quickTo(photoParallax, 'y', { duration: 0.55, ease: 'power3.out' });
          const cardX = gsap.quickTo(metricsParallax, 'x', { duration: 0.45, ease: 'power3.out' });
          const cardY = gsap.quickTo(metricsParallax, 'y', { duration: 0.45, ease: 'power3.out' });

          aboutHero.addEventListener('mousemove', (e) => {
            const rect = aboutHero.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / rect.width - 0.5;
            const ny = (e.clientY - rect.top) / rect.height - 0.5;

            photoX(-nx * 16);
            photoY(-ny * 16);
            cardX(-nx * 30);
            cardY(-ny * 30);
          });

          aboutHero.addEventListener('mouseleave', () => {
            photoX(0); photoY(0);
            cardX(0); cardY(0);
          });
        }
      }, document.body);
    }

    // Inner Page Hero Header Entrance (Layanan, Portofolio, Tim, Kontak)
    const pageHero = document.querySelector('.page-hero');
    if (pageHero) {
      const pageHeroTargets = pageHero.querySelectorAll(
        '.section-tag, .section-title, .section-subtitle'
      );
      if (pageHeroTargets.length) {
        gsap.from(pageHeroTargets, {
          y: 22,
          opacity: 0,
          duration: 0.65,
          stagger: 0.1,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }
    }

    // ----------------------------------------------------------------------
    // 2. SCROLL REVEAL (once: true, start: 'top 80%' ~ amount: 0.2)
    // ----------------------------------------------------------------------
    // Section headers (exclude page-hero header already animated above)
    document.querySelectorAll('section:not(.page-hero) .section-header').forEach((header) => {
      gsap.from(header, {
        y: 24,
        opacity: 0,
        duration: 0.65,
        ease: 'power3.out',
        force3D: true,
        clearProps: 'transform,opacity,willChange',
        scrollTrigger: {
          trigger: header,
          start: 'top 80%',
          once: true
        }
      });
    });

    // Redesigned "Layanan Kami" Page Entrance & Choreography
    const layananSection = document.getElementById('layanan');
    const servicesHeader = document.querySelector('.services-header');
    const isDedicatedServicesPage = Boolean(layananSection && layananSection.classList.contains('services-section--page'));

    if (servicesHeader) {
      const srvBadge = servicesHeader.querySelector('.services-pill-badge');
      const srvHeadAndSub = servicesHeader.querySelectorAll('.services-headline, .services-subtext');
      const srvDivider = servicesHeader.querySelector('.services-accent-divider');

      const headerTl = gsap.timeline(
        isDedicatedServicesPage
          ? { delay: 0.08 }
          : {
              scrollTrigger: {
                trigger: servicesHeader,
                start: 'top 92%',
                once: true
              }
            }
      );

      if (srvBadge) {
        headerTl.from(srvBadge, {
          scale: 0.9,
          opacity: 0,
          duration: 0.4,
          ease: 'power2.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        });
      }

      if (srvHeadAndSub.length) {
        headerTl.from(srvHeadAndSub, {
          y: 24,
          opacity: 0,
          duration: 0.65,
          stagger: 0.1,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        }, '-=0.2');
      }

      if (srvDivider) {
        headerTl.from(srvDivider, {
          scaleX: 0,
          transformOrigin: 'center center',
          duration: 0.5,
          ease: 'power3.out',
          force3D: true,
          clearProps: 'transform,willChange'
        }, '-=0.35');
      }
    }

    // Service Cards Staggered Upward Slide (0.15s delay) + Checklist Stagger
    const srvCardsGrid = document.querySelector('.services-section .service-grid');
    const srvCards = document.querySelectorAll('.srv-card');
    if (srvCardsGrid && srvCards.length) {
      const cardsTl = gsap.timeline(
        isDedicatedServicesPage
          ? { delay: 0.2 }
          : {
              scrollTrigger: {
                trigger: srvCardsGrid,
                start: 'top 92%',
                once: true
              }
            }
      );

      cardsTl.from(srvCards, {
        y: 28,
        opacity: 0,
        duration: 0.65,
        stagger: 0.15,
        ease: 'power3.out',
        force3D: true,
        clearProps: 'transform,opacity,willChange'
      });

      const checklistItems = srvCardsGrid.querySelectorAll('.srv-checklist-item');
      if (checklistItems.length) {
        cardsTl.from(checklistItems, {
          y: 10,
          opacity: 0,
          duration: 0.42,
          stagger: 0.06,
          ease: 'power2.out',
          force3D: true,
          clearProps: 'transform,opacity,willChange'
        }, '-=0.35');
      }

      // Mouse-tracking warm peach radial spotlight inside each service card
      if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        srvCards.forEach((card) => {
          card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--spot-x', `${x}px`);
            card.style.setProperty('--spot-y', `${y}px`);
          });
        });
      }
    }

    if (typeof ScrollTrigger !== 'undefined') {
      window.addEventListener('load', () => ScrollTrigger.refresh());
    }

    // Legacy Services cards (for inner pages if present)
    revealGroup('.service-grid', '.service-card', { stagger: 0.14 });
    revealSingles('.service-detail-card', { y: 30, duration: 0.7 });

    // Tech Stack Bento Grid
    revealGroup('.bento-grid', '.bento-card', { stagger: 0.1 });

    // Featured Portfolio / Case Studies (static grid on Home; dynamic grid handled by portfolio.js)
    document.querySelectorAll('.portfolio-grid').forEach((grid) => {
      if (grid.id !== 'portfolio-grid-container') {
        const cards = grid.querySelectorAll('.portfolio-card');
        if (cards.length) {
          gsap.from(cards, {
            y: 28,
            opacity: 0,
            duration: 0.65,
            stagger: 0.12,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,opacity,willChange',
            scrollTrigger: {
              trigger: grid,
              start: 'top 80%',
              once: true
            }
          });
        }
      }
    });

    // Testimonials
    revealGroup('.testimonials-grid', '.testimonial-card', { stagger: 0.12 });

    // Metrics Cards
    revealGroup('.metrics-grid', '.metric-card', { stagger: 0.1 });

    // Team grid
    revealGroup('.team-grid', '.team-card', { stagger: 0.1 });

    // Redesigned "Visi & Misi" Section (tentang.php) ScrollTrigger & Hover Physics
    const vmSection = document.querySelector('.vm-section');
    if (vmSection) {
      gsap.context(() => {
        const vmPill = vmSection.querySelector('.vm-accent-pill');
        const vmHeaderEls = vmSection.querySelectorAll('.vm-eyebrow, .vm-title, .vm-subtitle');
        const vmCards = vmSection.querySelectorAll('.vm-card');
        const vmWipes = vmSection.querySelectorAll('.vm-media-wipe');
        const vmImgs = vmSection.querySelectorAll('.vm-card-img');
        const vmBullets = vmSection.querySelectorAll('.vm-mission-item');

        const vmTl = gsap.timeline({
          scrollTrigger: {
            trigger: vmSection,
            start: 'top 80%',
            once: true
          }
        });

        // 1. Header Scroll Reveal
        if (vmPill) {
          vmTl.from(vmPill, {
            scaleX: 0,
            transformOrigin: 'center center',
            duration: 0.5,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,willChange'
          }, 0);
        }

        if (vmHeaderEls.length) {
          vmTl.from(vmHeaderEls, {
            y: 25,
            opacity: 0,
            duration: 0.7,
            stagger: 0.1,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,opacity,willChange'
          }, 0.1);
        }

        // 2. Cards Stagger & Slanted Photo Reveal
        if (vmCards.length) {
          vmTl.from(vmCards, {
            y: 45,
            opacity: 0,
            duration: 0.85,
            stagger: 0.18,
            ease: 'power3.out',
            force3D: true,
            clearProps: 'transform,opacity,willChange'
          }, 0.25);
        }

        if (vmWipes.length) {
          vmTl.fromTo(
            vmWipes,
            { clipPath: 'inset(0 0 0 100%)' },
            {
              clipPath: 'inset(0 0 0 0%)',
              duration: 1.1,
              stagger: 0.18,
              ease: 'power3.inOut',
              clearProps: 'clipPath'
            },
            0.35
          );
        }

        if (vmImgs.length) {
          vmTl.from(vmImgs, {
            scale: 1.1,
            duration: 1.1,
            stagger: 0.18,
            ease: 'power3.inOut',
            force3D: true,
            clearProps: 'transform,willChange'
          }, 0.35);
        }

        if (vmBullets.length) {
          vmTl.from(vmBullets, {
            x: -15,
            opacity: 0,
            duration: 0.55,
            stagger: 0.1,
            ease: 'power2.out',
            force3D: true,
            clearProps: 'transform,opacity,willChange'
          }, 0.6);
        }

        // 3. Ambient Floating Peach Shapes
        vmSection.querySelectorAll('.vm-blob').forEach((blob, idx) => {
          gsap.to(blob, {
            y: '+=14',
            rotation: idx % 2 === 0 ? 2 : -2,
            repeat: -1,
            yoyo: true,
            duration: 6 + idx * 0.6,
            ease: 'sine.inOut',
            force3D: true
          });
        });

        // 4. Interactive Card Hover (Lift + Photo Zoom + Icon Badge Pop)
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
          vmCards.forEach((card) => {
            const img = card.querySelector('.vm-card-img');
            const badge = card.querySelector('.vm-icon-badge');

            card.addEventListener('mouseenter', () => {
              gsap.to(card, {
                y: -6,
                boxShadow: '0 28px 60px rgba(0, 0, 0, 0.08)',
                duration: 0.35,
                ease: 'power2.out',
                force3D: true,
                overwrite: 'auto'
              });
              if (img) {
                gsap.to(img, {
                  scale: 1.05,
                  duration: 0.45,
                  ease: 'power2.out',
                  force3D: true,
                  overwrite: 'auto'
                });
              }
              if (badge) {
                gsap.to(badge, {
                  scale: 1.08,
                  rotation: -4,
                  duration: 0.4,
                  ease: 'back.out(2)',
                  force3D: true,
                  overwrite: 'auto'
                });
              }
            });

            card.addEventListener('mouseleave', () => {
              gsap.to(card, {
                y: 0,
                boxShadow: '0 20px 50px rgba(0, 0, 0, 0.05)',
                duration: 0.35,
                ease: 'power2.out',
                force3D: true,
                overwrite: 'auto'
              });
              if (img) {
                gsap.to(img, {
                  scale: 1,
                  duration: 0.45,
                  ease: 'power2.out',
                  force3D: true,
                  overwrite: 'auto'
                });
              }
              if (badge) {
                gsap.to(badge, {
                  scale: 1,
                  rotation: 0,
                  duration: 0.35,
                  ease: 'power2.out',
                  force3D: true,
                  overwrite: 'auto'
                });
              }
            });
          });
        }
      }, vmSection);
    }

    // About page: Prinsip Kerja Kami section (.prinsip-section)
    const prinsipSection = document.querySelector('.prinsip-section');
    if (prinsipSection) {
      gsap.context(() => {
        const accentPill = prinsipSection.querySelector('.prinsip-accent-pill');
        const headerTexts = prinsipSection.querySelectorAll(
          '.prinsip-eyebrow, .prinsip-title, .prinsip-subtitle'
        );
        const cards = gsap.utils.toArray(prinsipSection.querySelectorAll('.prinsip-card'));
        const blobs = gsap.utils.toArray(prinsipSection.querySelectorAll('.prinsip-icon-blob'));
        const iconSvgs = gsap.utils.toArray(prinsipSection.querySelectorAll('.prinsip-icon-svg'));
        const bars = gsap.utils.toArray(prinsipSection.querySelectorAll('.prinsip-card-bar'));

        // Keep horizontal centering intact during scaleX tweens
        if (bars.length) {
          gsap.set(bars, { xPercent: -50, scaleX: 0, transformOrigin: 'center center' });
        }

        // Prepare outline SVG stroke draw-in states safely
        const iconStrokes = [];
        iconSvgs.forEach((svg) => {
          const shapes = svg.querySelectorAll('path, circle, line, polygon, polyline');
          shapes.forEach((shape) => {
            if (typeof shape.getTotalLength === 'function') {
              try {
                const len = shape.getTotalLength();
                if (len > 0) {
                  gsap.set(shape, {
                    strokeDasharray: len,
                    strokeDashoffset: len,
                    opacity: 0,
                  });
                  iconStrokes.push(shape);
                }
              } catch (err) {
                gsap.set(shape, { opacity: 0 });
                iconStrokes.push(shape);
              }
            }
          });
        });

        // Header & Card Entrance Timeline (ScrollTrigger)
        const prinsipTl = gsap.timeline({
          scrollTrigger: {
            trigger: prinsipSection,
            start: 'top 80%',
            once: true,
          },
        });

        if (accentPill) {
          prinsipTl.fromTo(
            accentPill,
            { scaleX: 0, transformOrigin: 'center center' },
            { scaleX: 1, duration: 0.5, ease: 'power3.out' }
          );
        }

        if (headerTexts.length) {
          prinsipTl.fromTo(
            headerTexts,
            { y: 25, opacity: 0 },
            {
              y: 0,
              opacity: 1,
              duration: 0.7,
              stagger: 0.1,
              ease: 'power3.out',
              clearProps: 'transform,opacity',
            },
            '-=0.3'
          );
        }

        if (cards.length) {
          prinsipTl.fromTo(
            cards,
            { y: 40, opacity: 0, scale: 0.96 },
            {
              y: 0,
              opacity: 1,
              scale: 1,
              duration: 0.75,
              stagger: 0.12,
              ease: 'power3.out',
              clearProps: 'transform,opacity',
            },
            '-=0.35'
          );
        }

        if (blobs.length) {
          prinsipTl.fromTo(
            blobs,
            { scale: 0.6, opacity: 0 },
            {
              scale: 1,
              opacity: 1,
              duration: 0.55,
              stagger: 0.12,
              ease: 'back.out(1.7)',
              clearProps: 'transform,opacity',
            },
            '<0.2'
          );
        }

        if (iconStrokes.length) {
          prinsipTl.to(
            iconStrokes,
            {
              strokeDashoffset: 0,
              opacity: 1,
              duration: 0.65,
              stagger: 0.03,
              ease: 'power2.out',
              clearProps: 'strokeDasharray,strokeDashoffset,opacity',
            },
            '<0.15'
          );
        }

        // Interactive desktop pointer hover micro-interactions
        const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (canHover) {
          cards.forEach((card) => {
            const bar = card.querySelector('.prinsip-card-bar');
            const blob = card.querySelector('.prinsip-icon-blob');
            const icon = card.querySelector('.prinsip-icon-svg');

            card.addEventListener('mouseenter', () => {
              gsap.to(card, {
                y: -8,
                boxShadow: '0 24px 50px rgba(242, 92, 34, 0.08), 0 12px 24px rgba(26, 32, 44, 0.05)',
                duration: 0.35,
                ease: 'power2.out',
                overwrite: 'auto',
              });
              if (bar) {
                gsap.to(bar, {
                  scaleX: 1,
                  xPercent: -50,
                  duration: 0.35,
                  ease: 'power3.out',
                  overwrite: 'auto',
                });
              }
              if (blob) {
                gsap.to(blob, {
                  rotation: 12,
                  scale: 1.12,
                  duration: 0.4,
                  ease: 'back.out(1.5)',
                  overwrite: 'auto',
                });
              }
              if (icon) {
                gsap.to(icon, {
                  y: -3,
                  scale: 1.06,
                  duration: 0.35,
                  ease: 'back.out(1.7)',
                  overwrite: 'auto',
                });
              }
            });

            card.addEventListener('mouseleave', () => {
              gsap.to(card, {
                y: 0,
                boxShadow: '0 16px 40px rgba(0, 0, 0, 0.04)',
                duration: 0.35,
                ease: 'power2.out',
                overwrite: 'auto',
              });
              if (bar) {
                gsap.to(bar, {
                  scaleX: 0,
                  xPercent: -50,
                  duration: 0.3,
                  ease: 'power2.out',
                  overwrite: 'auto',
                });
              }
              if (blob) {
                gsap.to(blob, {
                  rotation: 0,
                  scale: 1,
                  duration: 0.35,
                  ease: 'power2.out',
                  overwrite: 'auto',
                });
              }
              if (icon) {
                gsap.to(icon, {
                  y: 0,
                  scale: 1,
                  duration: 0.3,
                  ease: 'power2.out',
                  overwrite: 'auto',
                });
              }
            });
          });
        }

        // Subtle ambient floating motion on corner background shapes
        const waveTl = prinsipSection.querySelector('.prinsip-bg-tl');
        const waveBr = prinsipSection.querySelector('.prinsip-bg-br');
        if (waveTl) {
          gsap.to(waveTl, {
            y: '+=12',
            rotation: 2,
            duration: 5.5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
          });
        }
        if (waveBr) {
          gsap.to(waveBr, {
            y: '-=12',
            rotation: -2,
            duration: 6,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
          });
        }
      }, prinsipSection);
    }

    // About page: Values, Story, Stats
    revealGroup('.values-grid', '.value-card', { stagger: 0.1 });
    revealGroup('.vision-mission-grid', '.card', { stagger: 0.14 });
    revealSingles('.about-story', { y: 24 });
    revealSingles('.about-stats-card', { y: 24 });

    // Tim Kami Hero / Landing Section (.team-hero-section)
    const teamHeroSection = document.querySelector('.team-hero-section');
    if (teamHeroSection) {
      gsap.context(() => {
        const title = teamHeroSection.querySelector('.team-hero-title');
        const subtitle = teamHeroSection.querySelector('.team-hero-subtitle');
        const accentLine = teamHeroSection.querySelector('.team-hero-accent-line');
        const grid = teamHeroSection.querySelector('.team-cards-grid');
        const cards = gsap.utils.toArray(teamHeroSection.querySelectorAll('.team-member-card'));
        const bgTl = teamHeroSection.querySelector('.team-bg-tl');
        const bgBr = teamHeroSection.querySelector('.team-bg-br');
        const bottomLine = teamHeroSection.querySelector('.team-bg-bottom-line');

        // 1. Ambient floating motion & subtle scroll parallax on decorative curves
        if (bgTl) {
          gsap.to(bgTl, {
            y: '+=14',
            x: '+=8',
            rotation: 3,
            duration: 6,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
          });
        }
        if (bgBr) {
          gsap.to(bgBr, {
            y: '-=14',
            x: '-=8',
            rotation: -3,
            duration: 6.5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
          });
        }
        if (bottomLine && typeof ScrollTrigger !== 'undefined') {
          gsap.to(bottomLine, {
            y: -26,
            ease: 'none',
            scrollTrigger: {
              trigger: teamHeroSection,
              start: 'top top',
              end: 'bottom top',
              scrub: 1
            }
          });
        }

        // 2. Header Entrance (Title -> Subtitle -> Accent Line width from center)
        const headerTl = gsap.timeline({
          delay: 0.12,
          scrollTrigger: {
            trigger: teamHeroSection,
            start: 'top 88%',
            once: true
          }
        });

        const headerTextEls = [title, subtitle].filter(Boolean);
        if (headerTextEls.length) {
          headerTl.fromTo(
            headerTextEls,
            { y: 30, opacity: 0 },
            {
              y: 0,
              opacity: 1,
              duration: 0.75,
              stagger: 0.12,
              ease: 'power3.out',
              clearProps: 'transform,opacity'
            }
          );
        }

        if (accentLine) {
          headerTl.fromTo(
            accentLine,
            { y: 16, scaleX: 0, opacity: 0, transformOrigin: 'center center' },
            {
              y: 0,
              scaleX: 1,
              opacity: 1,
              duration: 0.65,
              ease: 'power3.out',
              clearProps: 'transform,opacity'
            },
            '-=0.35'
          );
        }

        // 3. Staggered Team Cards + Avatar & Skill Pills Pop-in
        if (cards.length) {
          const cardsTl = gsap.timeline({
            delay: 0.25,
            scrollTrigger: {
              trigger: grid || teamHeroSection,
              start: 'top 88%',
              once: true
            }
          });

          cards.forEach((card, index) => {
            const cardStart = index * 0.15;
            const avatarRing = card.querySelector('.team-avatar-ring');
            const badges = gsap.utils.toArray(card.querySelectorAll('.team-skill-badge'));

            cardsTl.fromTo(
              card,
              { y: 50, opacity: 0 },
              {
                y: 0,
                opacity: 1,
                duration: 0.75,
                ease: 'power3.out',
                clearProps: 'transform,opacity'
              },
              cardStart
            );

            if (avatarRing) {
              cardsTl.fromTo(
                avatarRing,
                { scale: 0.85, opacity: 0 },
                {
                  scale: 1,
                  opacity: 1,
                  duration: 0.55,
                  ease: 'back.out(1.4)',
                  clearProps: 'transform,opacity'
                },
                cardStart + 0.16
              );
            }

            if (badges.length) {
              cardsTl.fromTo(
                badges,
                { scale: 0.85, y: 10, opacity: 0 },
                {
                  scale: 1,
                  y: 0,
                  opacity: 1,
                  duration: 0.45,
                  stagger: 0.06,
                  ease: 'back.out(1.4)',
                  clearProps: 'transform,opacity'
                },
                cardStart + 0.28
              );
            }
          });
        }

        // 4. Interactive Card Hover Micro-interactions (Desktop pointers)
        const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (canHover) {
          cards.forEach((card) => {
            const avatarImg = card.querySelector('.team-avatar-img');
            const badges = card.querySelectorAll('.team-skill-badge');

            card.addEventListener('mouseenter', () => {
              gsap.to(card, {
                y: -10,
                boxShadow: '0 26px 52px rgba(249, 115, 22, 0.12), 0 12px 24px rgba(15, 23, 42, 0.06)',
                duration: 0.35,
                ease: 'power3.out',
                overwrite: 'auto'
              });
              if (avatarImg) {
                gsap.to(avatarImg, {
                  scale: 1.06,
                  duration: 0.4,
                  ease: 'power3.out',
                  overwrite: 'auto'
                });
              }
              if (badges.length) {
                gsap.to(badges, {
                  backgroundColor: '#FDE8D8',
                  color: '#C2410C',
                  borderColor: 'rgba(249, 115, 22, 0.22)',
                  duration: 0.28,
                  stagger: 0.025,
                  ease: 'power2.out',
                  overwrite: 'auto'
                });
              }
            });

            card.addEventListener('mouseleave', () => {
              gsap.to(card, {
                y: 0,
                boxShadow: '0 16px 40px rgba(15, 23, 42, 0.045)',
                duration: 0.35,
                ease: 'power3.out',
                overwrite: 'auto'
              });
              if (avatarImg) {
                gsap.to(avatarImg, {
                  scale: 1,
                  duration: 0.35,
                  ease: 'power3.out',
                  overwrite: 'auto'
                });
              }
              if (badges.length) {
                gsap.to(badges, {
                  backgroundColor: '#F5EFEA',
                  color: '#334155',
                  borderColor: 'rgba(249, 115, 22, 0.06)',
                  duration: 0.28,
                  ease: 'power2.out',
                  overwrite: 'auto'
                });
              }
            });
          });
        }
      }, teamHeroSection);
    }

    // Contact page
    revealSingles('.contact-card-box', { y: 26 });
    revealGroup('.info-cards-list', '.info-card-item', { stagger: 0.1 });
    revealSingles('.map-card-wrap', { y: 24 });

    // ----------------------------------------------------------------------
    // 3. METRICS / STATISTIK COUNT-UP ANIMATION
    // ----------------------------------------------------------------------
    document.querySelectorAll('[data-count-target]').forEach((el) => {
      if (el.closest('.about-hero')) return;
      const target = parseFloat(el.getAttribute('data-count-target') || '0');
      const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
      const prefix = el.getAttribute('data-count-prefix') || '';
      const suffix = el.getAttribute('data-count-suffix') || '';

      const counter = { value: 0 };
      const isInHero = !!el.closest('.hero-section');

      const tweenConfig = {
        value: target,
        duration: isInHero ? 1.6 : 1.8,
        delay: isInHero ? 0.35 : 0,
        ease: 'power2.out',
        onUpdate: () => {
          el.textContent = formatCounterValue(counter.value, decimals, prefix, suffix);
        },
        onComplete: () => {
          el.textContent = formatCounterValue(target, decimals, prefix, suffix);
        }
      };

      if (!isInHero && typeof ScrollTrigger !== 'undefined') {
        tweenConfig.scrollTrigger = {
          trigger: el.closest('.metrics-section, .about-stats-card') || el,
          start: 'top 82%',
          once: true
        };
      }

      // Initialize at 0 before animation starts
      el.textContent = formatCounterValue(0, decimals, prefix, suffix);
      gsap.to(counter, tweenConfig);
    });
  });
})();
