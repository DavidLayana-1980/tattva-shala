/**
 * Tattva Shala — Interacciones, Accesibilidad y Animaciones (GSAP + ScrollTrigger + Draggable)
 */
(function () {
  "use strict";

  const ENTRY_STORAGE_KEY = "tattva_entry_seen";

  const prefersReducedMotion =
    typeof window.matchMedia === "function" &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function safeStorageGet(key) {
    try {
      return window.sessionStorage.getItem(key);
    } catch (e) {
      return null;
    }
  }

  function safeStorageSet(key, val) {
    try {
      window.sessionStorage.setItem(key, val);
      return true;
    } catch (e) {
      return false;
    }
  }

  function isSessionStorageAvailable() {
    try {
      const testKey = "__tattva_storage_test__";
      window.sessionStorage.setItem(testKey, "1");
      window.sessionStorage.removeItem(testKey);
      return true;
    } catch (e) {
      return false;
    }
  }

  function initHeader() {
    const header = document.querySelector("[data-site-header]");
    const mobileToggle = document.querySelector("[data-mobile-toggle]");
    const mobileDrawer = document.querySelector("[data-mobile-drawer]");
    const cta = document.querySelector("[data-header-cta]");

    if (!header) return;

    const isTransparentDefault =
      header.getAttribute("data-transparent") === "true";

    function isDrawerOpen() {
      return Boolean(mobileDrawer && !mobileDrawer.classList.contains("hidden"));
    }

    function syncHeaderStyle() {
      if (!isTransparentDefault) return;
      const scrolled = window.scrollY > 36 || isDrawerOpen();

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

    function closeDrawer(restoreFocus) {
      if (!mobileDrawer || !mobileToggle || !isDrawerOpen()) return;
      mobileDrawer.classList.add("hidden");
      mobileToggle.setAttribute("aria-expanded", "false");
      document.body.classList.remove("overflow-hidden");
      syncHeaderStyle();
      if (restoreFocus) {
        mobileToggle.focus();
      }
    }

    function openDrawer() {
      if (!mobileDrawer || !mobileToggle) return;
      mobileDrawer.classList.remove("hidden");
      mobileToggle.setAttribute("aria-expanded", "true");
      document.body.classList.add("overflow-hidden");
      syncHeaderStyle();
      const firstLink = mobileDrawer.querySelector("a, button");
      if (firstLink) {
        firstLink.focus();
      }
    }

    syncHeaderStyle();
    window.addEventListener("scroll", syncHeaderStyle, { passive: true });

    if (mobileToggle && mobileDrawer) {
      mobileToggle.addEventListener("click", function () {
        if (isDrawerOpen()) {
          closeDrawer(false);
        } else {
          openDrawer();
        }
      });

      mobileDrawer.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
          closeDrawer(false);
        });
      });

      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && isDrawerOpen()) {
          e.preventDefault();
          closeDrawer(true);
        }
      });

      document.addEventListener("click", function (e) {
        if (isDrawerOpen() && !header.contains(e.target)) {
          closeDrawer(false);
        }
      });

      window.addEventListener("resize", function () {
        if (window.innerWidth >= 1024 && isDrawerOpen()) {
          closeDrawer(false);
        }
      });
    }
  }

  /**
   * Pantalla de entrada instantánea (sin bloqueo ni cuenta regresiva fija).
   * - Si sessionStorage no está disponible o ya se vio en esta sesión, nunca aparece.
   * - La portada se carga en segundo plano; pulsar «Entrar» o Escape la cierra de inmediato.
   */
  function initEntryScreen() {
    const overlay = document.querySelector("[data-entry-screen]");
    if (!overlay) return;

    if (!isSessionStorageAvailable() || safeStorageGet(ENTRY_STORAGE_KEY) === "1") {
      overlay.remove();
      document.body.classList.remove("overflow-hidden");
      return;
    }

    const enterBtn = overlay.querySelector("[data-entry-enter]");
    let closed = false;

    overlay.setAttribute("data-js-ready", "1");
    overlay.classList.remove("hidden");
    overlay.removeAttribute("aria-hidden");
    document.body.classList.add("overflow-hidden");

    if (!prefersReducedMotion && typeof window.gsap !== "undefined") {
      const gsap = window.gsap;
      gsap.fromTo(
        overlay.querySelectorAll("[data-entry-reveal]"),
        { opacity: 0, y: 12 },
        {
          opacity: 1,
          y: 0,
          duration: 0.55,
          stagger: 0.08,
          ease: "power2.out",
          clearProps: "transform",
        },
      );
      const rule = overlay.querySelector("[data-entry-rule]");
      if (rule) {
        gsap.fromTo(
          rule,
          { scaleX: 0 },
          { scaleX: 1, duration: 0.5, delay: 0.15, ease: "power2.out" },
        );
      }
    }

    if (enterBtn) {
      enterBtn.focus({ preventScroll: true });
    }

    function dismissEntry() {
      if (closed) return;
      closed = true;
      safeStorageSet(ENTRY_STORAGE_KEY, "1");
      document.body.classList.remove("overflow-hidden");
      document.removeEventListener("keydown", onKeydown);

      const finish = function () {
        overlay.remove();
        const main = document.getElementById("primary");
        if (main) {
          main.setAttribute("tabindex", "-1");
          main.focus({ preventScroll: true });
        }
      };

      if (prefersReducedMotion) {
        finish();
        return;
      }

      overlay.classList.add("is-leaving");
      window.setTimeout(finish, 230);
    }

    function onKeydown(e) {
      if (e.key === "Escape") {
        e.preventDefault();
        dismissEntry();
      } else if (e.key === "Tab" && enterBtn) {
        // Mantener foco dentro del diálogo de entrada mientras está visible.
        e.preventDefault();
        enterBtn.focus();
      }
    }

    if (enterBtn) {
      enterBtn.addEventListener("click", dismissEntry);
    }
    document.addEventListener("keydown", onKeydown);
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
        { opacity: 0, y: 18 },
        { opacity: 1, y: 0, duration: 0.75, stagger: 0.08, ease: "power3.out" },
      );
    }

    if (window.ScrollTrigger) {
      document.querySelectorAll(".reveal-section").forEach(function (el) {
        gsap.fromTo(
          el,
          { opacity: 0, y: 20 },
          {
            opacity: 1,
            y: 0,
            duration: 0.65,
            ease: "power2.out",
            scrollTrigger: {
              trigger: el,
              start: "top 86%",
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

    const tabs = Array.from(container.querySelectorAll("[data-practice-tab]"));
    const panels = Array.from(
      container.querySelectorAll("[data-practice-panel]"),
    );

    if (!tabs.length) return;

    function activateTab(tab, shouldFocus) {
      const target = tab.getAttribute("data-practice-tab");

      tabs.forEach(function (t) {
        const active = t === tab;
        t.setAttribute("aria-selected", String(active));
        t.setAttribute("tabindex", active ? "0" : "-1");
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
            { opacity: 1, y: 0, duration: 0.3, ease: "power2.out" },
          );
        }
      });

      if (shouldFocus) {
        tab.focus();
      }
    }

    tabs.forEach(function (tab, index) {
      tab.addEventListener("click", function () {
        activateTab(tab, false);
      });

      tab.addEventListener("keydown", function (e) {
        let nextIndex = null;
        if (e.key === "ArrowRight") {
          nextIndex = (index + 1) % tabs.length;
        } else if (e.key === "ArrowLeft") {
          nextIndex = (index - 1 + tabs.length) % tabs.length;
        } else if (e.key === "Home") {
          nextIndex = 0;
        } else if (e.key === "End") {
          nextIndex = tabs.length - 1;
        }

        if (nextIndex !== null) {
          e.preventDefault();
          activateTab(tabs[nextIndex], true);
        }
      });
    });
  }

  function initFivePillarsCarousel() {
    const section = document.querySelector("[data-pillars-carousel]");
    if (!section) return;

    const viewport = section.querySelector("[data-pillars-viewport]");
    const track = section.querySelector("[data-pillars-track]");
    const cards = Array.from(section.querySelectorAll("[data-pillar-card]"));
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

    const labels = cards.map(function (card, idx) {
      return (
        card.getAttribute("data-pillar-title") || "Pilar " + String(idx + 1)
      );
    });

    const hasGsap = typeof window.gsap !== "undefined";
    const hasDraggable = hasGsap && typeof window.Draggable !== "undefined";
    if (hasDraggable) {
      window.gsap.registerPlugin(window.Draggable);
    }

    let activeIndex = 0;
    let currentX = 0;
    let maxScroll = 0;
    let dragInstance = null;

    function computeMaxScroll() {
      const cs = window.getComputedStyle(viewport);
      const padLeft = parseFloat(cs.paddingLeft) || 0;
      const padRight = parseFloat(cs.paddingRight) || 0;
      const visibleInnerWidth = Math.max(
        0,
        viewport.clientWidth - padLeft - padRight,
      );
      // Permite desplazar hasta ver completa la última tarjeta con aire lateral.
      maxScroll = Math.max(0, Math.ceil(track.scrollWidth - visibleInnerWidth));
    }

    function syncUI(xVal) {
      currentX = Math.max(-maxScroll, Math.min(0, xVal));
      const ratio = maxScroll > 0 ? Math.abs(currentX) / maxScroll : 0;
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
      if (progressTrack) {
        progressTrack.setAttribute("aria-valuenow", String(activeIndex + 1));
        progressTrack.setAttribute(
          "aria-valuetext",
          "Pilar " +
            String(activeIndex + 1) +
            " de " +
            String(cards.length) +
            ": " +
            (labels[activeIndex] || ""),
        );
      }
      if (prevBtn) {
        prevBtn.disabled = activeIndex <= 0;
        prevBtn.classList.toggle("opacity-40", activeIndex <= 0);
      }
      if (nextBtn) {
        nextBtn.disabled = activeIndex >= cards.length - 1;
        nextBtn.classList.toggle("opacity-40", activeIndex >= cards.length - 1);
      }
    }

    computeMaxScroll();

    if (hasDraggable) {
      dragInstance = window.Draggable.create(track, {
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
    }

    function goTo(index) {
      computeMaxScroll();
      const safe = Math.max(0, Math.min(cards.length - 1, index));
      const targetX =
        maxScroll > 0 ? -(safe / (cards.length - 1)) * maxScroll : 0;

      if (hasGsap && !prefersReducedMotion) {
        window.gsap.to(track, {
          x: targetX,
          duration: 0.45,
          ease: "power3.out",
          onUpdate: function () {
            syncUI(Number(window.gsap.getProperty(track, "x")) || 0);
          },
          onComplete: function () {
            if (dragInstance) {
              dragInstance.applyBounds({ minX: -maxScroll, maxX: 0 });
              dragInstance.update();
            }
            syncUI(targetX);
          },
        });
      } else {
        track.style.transform = "translate3d(" + targetX + "px, 0, 0)";
        if (dragInstance) {
          dragInstance.applyBounds({ minX: -maxScroll, maxX: 0 });
          dragInstance.update();
        }
        syncUI(targetX);
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function () {
        goTo(activeIndex - 1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener("click", function () {
        goTo(activeIndex + 1);
      });
    }

    if (progressTrack) {
      progressTrack.addEventListener("click", function (e) {
        const rect = progressTrack.getBoundingClientRect();
        const ratio = Math.max(
          0,
          Math.min(1, (e.clientX - rect.left) / rect.width),
        );
        goTo(Math.round(ratio * (cards.length - 1)));
      });

      progressTrack.addEventListener("keydown", function (e) {
        if (e.key === "ArrowRight") {
          e.preventDefault();
          goTo(activeIndex + 1);
        } else if (e.key === "ArrowLeft") {
          e.preventDefault();
          goTo(activeIndex - 1);
        } else if (e.key === "Home") {
          e.preventDefault();
          goTo(0);
        } else if (e.key === "End") {
          e.preventDefault();
          goTo(cards.length - 1);
        }
      });
    }

    function handleRecalc() {
      computeMaxScroll();
      const clampedX = Math.max(-maxScroll, Math.min(0, currentX));
      if (hasGsap) {
        window.gsap.set(track, { x: clampedX });
      } else {
        track.style.transform = "translate3d(" + clampedX + "px, 0, 0)";
      }
      if (dragInstance) {
        dragInstance.applyBounds({ minX: -maxScroll, maxX: 0 });
        dragInstance.update();
      }
      syncUI(clampedX);
    }

    syncUI(0);
    window.addEventListener("resize", handleRecalc);
    window.addEventListener("load", handleRecalc);
  }

  function initJournalFilter() {
    const sections = document.querySelectorAll("[data-journal-section]");
    if (!sections.length) return;

    sections.forEach(function (section) {
      const buttons = section.querySelectorAll("[data-journal-filter]");
      const cards = section.querySelectorAll("[data-journal-card]");
      const emptyMsg = section.querySelector("[data-journal-empty]");

      buttons.forEach(function (btn) {
        btn.addEventListener("click", function () {
          const filter = btn.getAttribute("data-journal-filter");
          let visibleCount = 0;

          buttons.forEach(function (b) {
            const active = b === btn;
            b.setAttribute("aria-pressed", String(active));
            b.classList.toggle("bg-[#1C2226]", active);
            b.classList.toggle("text-[#F4F1EA]", active);
            b.classList.toggle("border", !active);
            b.classList.toggle("border-hairline", !active);
            b.classList.toggle("text-[#526670]", !active);
          });

          cards.forEach(function (card) {
            const cats = (card.getAttribute("data-categories") || "")
              .trim()
              .split(/\s+/);
            const visible = filter === "all" || cats.includes(filter);
            card.classList.toggle("hidden", !visible);
            if (visible) visibleCount++;
          });

          if (emptyMsg) {
            emptyMsg.classList.toggle("hidden", visibleCount > 0);
          }
        });
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initHeader();
    initEntryScreen();
    initPracticeTabs();
    initFivePillarsCarousel();
    initJournalFilter();
    initHeroAndScrollReveals();
  });
})();