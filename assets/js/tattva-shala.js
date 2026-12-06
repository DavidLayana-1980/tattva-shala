/**
 * Tattva Shala — Interacciones y Animaciones (GSAP + ScrollTrigger + Draggable)
 */
(function () {
  "use strict";

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  function initHeader() {
    const header = document.querySelector("[data-site-header]");
    const mobileToggle = document.querySelector("[data-mobile-toggle]");
    const mobileDrawer = document.querySelector("[data-mobile-drawer]");
    const cta = document.querySelector("[data-header-cta]");

    if (!header) return;

    const isTransparentDefault =
      header.getAttribute("data-transparent") === "true";

    function syncHeaderStyle() {
      if (!isTransparentDefault) return;
      const isOpen = mobileDrawer && !mobileDrawer.classList.contains("hidden");
      const scrolled = window.scrollY > 36 || isOpen;

      header.classList.toggle("bg-[#F4F1EA]/95", scrolled);
      header.classList.toggle("backdrop-blur-sm", scrolled);
      header.classList.toggle("border-hairline", scrolled);
      header.classList.toggle("text-[#1C2226]", scrolled);

      header.classList.toggle("bg-transparent", !scrolled);
      header.classList.toggle("border-white/15", !scrolled);
      header.classList.toggle("text-[#F4F1EA]", !scrolled);

      if (cta) {
        cta.classList.toggle("bg-[#1C2226]", scrolled);
        cta.classList.toggle("text-[#F4F1EA]", scrolled);
        cta.classList.toggle("bg-[#F4F1EA]", !scrolled);
        cta.classList.toggle("text-[#1C2226]", !scrolled);
      }
    }

    syncHeaderStyle();
    window.addEventListener("scroll", syncHeaderStyle, { passive: true });

    if (mobileToggle && mobileDrawer) {
      mobileToggle.addEventListener("click", function () {
        const willOpen = mobileDrawer.classList.contains("hidden");
        mobileDrawer.classList.toggle("hidden", !willOpen);
        mobileToggle.setAttribute("aria-expanded", String(willOpen));
        syncHeaderStyle();
      });

      mobileDrawer.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
          mobileDrawer.classList.add("hidden");
          mobileToggle.setAttribute("aria-expanded", "false");
          syncHeaderStyle();
        });
      });
    }
  }

  function initPreloader(onFinish) {
    const overlay = document.querySelector("[data-preloader]");
    if (!overlay) {
      onFinish();
      return;
    }

    // Mostrar una sola vez por sesión para no penalizar navegaciones repetidas.
    if (window.sessionStorage.getItem("tattva_preloader_seen") === "1") {
      overlay.remove();
      onFinish();
      return;
    }

    const finish = function () {
      window.sessionStorage.setItem("tattva_preloader_seen", "1");
      overlay.remove();
      onFinish();
    };

    if (prefersReducedMotion || typeof window.gsap === "undefined") {
      window.setTimeout(finish, 450);
      return;
    }

    const gsap = window.gsap;
    const tl = gsap.timeline({ onComplete: finish });

    tl.to("[data-preloader-devanagari]", {
      opacity: 1,
      y: 0,
      duration: 0.7,
      ease: "power3.out",
    })
      .to(
        "[data-preloader-translit]",
        { opacity: 1, y: 0, duration: 0.65, ease: "power3.out" },
        "-=0.35",
      )
      .to(
        "[data-preloader-rule]",
        { scaleX: 1, duration: 0.6, ease: "power2.inOut" },
        "-=0.3",
      )
      .to(
        "[data-preloader-lineage]",
        { opacity: 1, y: 0, duration: 0.55, ease: "power2.out" },
        "-=0.25",
      )
      .to({}, { duration: 0.65 })
      .to(overlay, { opacity: 0, duration: 0.6, ease: "power2.inOut" });

    const skipBtn = overlay.querySelector("[data-preloader-skip]");
    if (skipBtn) {
      skipBtn.addEventListener("click", function () {
        tl.kill();
        gsap.to(overlay, { opacity: 0, duration: 0.3, onComplete: finish });
      });
    }
  }

  function initHeroAndScrollReveals() {
    if (prefersReducedMotion || typeof window.gsap === "undefined") return;

    const gsap = window.gsap;
    if (window.ScrollTrigger) {
      gsap.registerPlugin(window.ScrollTrigger);
    }

    const heroItems = document.querySelectorAll(".hero-stagger");
    if (heroItems.length) {
      gsap.fromTo(
        heroItems,
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.8, stagger: 0.1, ease: "power3.out" },
      );
    }

    if (window.ScrollTrigger) {
      document.querySelectorAll(".reveal-section").forEach(function (el) {
        gsap.fromTo(
          el,
          { opacity: 0, y: 24 },
          {
            opacity: 1,
            y: 0,
            duration: 0.75,
            ease: "power2.out",
            scrollTrigger: {
              trigger: el,
              start: "top 84%",
              once: true,
            },
          },
        );
      });
    }
  }

  function initPracticeTabs() {
    const container = document.querySelector("[data-practice-tabs]");
    if (!container) return;

    const tabs = container.querySelectorAll("[data-practice-tab]");
    const panels = container.querySelectorAll("[data-practice-panel]");

    tabs.forEach(function (tab) {
      tab.addEventListener("click", function () {
        const target = tab.getAttribute("data-practice-tab");

        tabs.forEach(function (t) {
          const active = t === tab;
          t.setAttribute("aria-selected", String(active));
          t.classList.toggle("border-[#B8865B]", active);
          t.classList.toggle("text-[#1C2226]", active);
          t.classList.toggle("bg-[#F4F1EA]", active);
          t.classList.toggle("border-transparent", !active);
          t.classList.toggle("text-[#526670]", !active);
        });

        panels.forEach(function (panel) {
          const match = panel.getAttribute("data-practice-panel") === target;
          panel.classList.toggle("hidden", !match);
          if (
            match &&
            !prefersReducedMotion &&
            typeof window.gsap !== "undefined"
          ) {
            window.gsap.fromTo(
              panel,
              { opacity: 0, y: 10 },
              { opacity: 1, y: 0, duration: 0.32, ease: "power2.out" },
            );
          }
        });
      });
    });
  }

  function initFivePillarsCarousel() {
    const section = document.querySelector("[data-pillars-carousel]");
    if (
      !section ||
      typeof window.gsap === "undefined" ||
      typeof window.Draggable === "undefined"
    )
      return;

    const gsap = window.gsap;
    gsap.registerPlugin(window.Draggable);

    const viewport = section.querySelector("[data-pillars-viewport]");
    const track = section.querySelector("[data-pillars-track]");
    const cards = section.querySelectorAll("[data-pillar-card]");
    const prevBtn = section.querySelector("[data-pillars-prev]");
    const nextBtn = section.querySelector("[data-pillars-next]");
    const counter = section.querySelector("[data-pillars-counter]");
    const progressTrack = section.querySelector(
      "[data-pillars-progress-track]",
    );
    const progressThumb = section.querySelector(
      "[data-pillars-progress-thumb]",
    );
    const activeLabel = section.querySelector("[data-pillars-active-label]");

    if (!viewport || !track || !cards.length) return;

    const labels = [
      "Abhyāsa",
      "Prāṇāyāma",
      "Viveka",
      "Sthira & Sukha",
      "Yātrā",
    ];
    let activeIndex = 0;
    let maxScroll = Math.max(0, track.scrollWidth - viewport.clientWidth);

    function syncUI(xVal) {
      const clamped = Math.max(-maxScroll, Math.min(0, xVal));
      const ratio = maxScroll > 0 ? Math.abs(clamped) / maxScroll : 0;
      activeIndex = Math.round(ratio * (cards.length - 1));

      if (counter) {
        counter.textContent = "0" + (activeIndex + 1) + " / 0" + cards.length;
      }
      if (activeLabel && labels[activeIndex]) {
        activeLabel.textContent = labels[activeIndex];
      }
      if (progressThumb) {
        progressThumb.style.transform =
          "translateX(" + ratio * (cards.length - 1) * 100 + "%)";
      }
    }

    const dragInstance = window.Draggable.create(track, {
      type: "x",
      edgeResistance: 0.72,
      bounds: { minX: -maxScroll, maxX: 0 },
      allowNativeTouchScrolling: true,
      onDrag: function () {
        syncUI(this.x);
      },
      onRelease: function () {
        syncUI(this.x);
      },
    })[0];

    function goTo(index) {
      const safe = Math.max(0, Math.min(cards.length - 1, index));
      const targetX =
        maxScroll > 0 ? -(safe / (cards.length - 1)) * maxScroll : 0;
      gsap.to(track, {
        x: targetX,
        duration: 0.5,
        ease: "power3.out",
        onUpdate: function () {
          syncUI(Number(gsap.getProperty(track, "x")) || 0);
        },
        onComplete: function () {
          if (dragInstance) dragInstance.update();
          syncUI(targetX);
        },
      });
    }

    if (prevBtn)
      prevBtn.addEventListener("click", function () {
        goTo(activeIndex - 1);
      });
    if (nextBtn)
      nextBtn.addEventListener("click", function () {
        goTo(activeIndex + 1);
      });

    if (progressTrack) {
      progressTrack.addEventListener("click", function (e) {
        const rect = progressTrack.getBoundingClientRect();
        const ratio = Math.max(
          0,
          Math.min(1, (e.clientX - rect.left) / rect.width),
        );
        goTo(Math.round(ratio * (cards.length - 1)));
      });
    }

    window.addEventListener("resize", function () {
      maxScroll = Math.max(0, track.scrollWidth - viewport.clientWidth);
      if (dragInstance) {
        dragInstance.applyBounds({ minX: -maxScroll, maxX: 0 });
      }
      syncUI(Number(gsap.getProperty(track, "x")) || 0);
    });
  }

  function initJournalFilter() {
    const section = document.querySelector("[data-journal-section]");
    if (!section) return;

    const buttons = section.querySelectorAll("[data-journal-filter]");
    const cards = section.querySelectorAll("[data-journal-card]");

    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        const filter = btn.getAttribute("data-journal-filter");

        buttons.forEach(function (b) {
          const active = b === btn;
          b.classList.toggle("bg-[#1C2226]", active);
          b.classList.toggle("text-[#F4F1EA]", active);
          b.classList.toggle("border", !active);
          b.classList.toggle("border-hairline", !active);
          b.classList.toggle("text-[#526670]", !active);
        });

        cards.forEach(function (card) {
          const cats = (card.getAttribute("data-categories") || "").split(" ");
          const visible = filter === "all" || cats.includes(filter);
          card.classList.toggle("hidden", !visible);
        });
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initHeader();
    initPracticeTabs();
    initFivePillarsCarousel();
    initJournalFilter();
    initPreloader(initHeroAndScrollReveals);
  });
})();
