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

  /**
   * Imágenes editoriales (portada, cuerpo y tarjetas):
   * - Detecta orientación vertical automáticamente para mostrar la foto íntegra sin recortes.
   * - Reintenta rutas alternativas de Google Drive ante fallos y muestra un aviso claro si los permisos bloquean la carga.
   */
  function extractGdriveIdFromUrl(url) {
    const raw = String(url || "").trim();
    let m = raw.match(/lh3\.googleusercontent\.com\/d\/([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    m = raw.match(/\/(?:u\/\d+\/)?file\/d\/([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    m = raw.match(/[?&]id=([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    return "";
  }

  const ORIENTATION_CLASSES = [
    "tattva-orient-landscape",
    "tattva-orient-square",
    "tattva-orient-portrait",
    "tattva-orient-portrait-tall",
    "tattva-orient-small",
  ];

  function classifyImageOrientation(width, height) {
    if (!width || !height) return "tattva-orient-landscape";
    const ratio = width / height;
    if (width < 420 && height < 420) return "tattva-orient-small";
    if (ratio >= 1.05) return "tattva-orient-landscape";
    if (ratio >= 0.92) return "tattva-orient-square";
    if (ratio >= 0.62) return "tattva-orient-portrait";
    return "tattva-orient-portrait-tall";
  }

  function setOrientationClass(el, orientClass) {
    if (!el) return;
    ORIENTATION_CLASSES.forEach(function (cls) {
      el.classList.remove(cls);
    });
    el.classList.add(orientClass);
  }

  function applyOrientationState(img) {
    if (!img || !img.naturalWidth || !img.naturalHeight) return;
    const orientClass = classifyImageOrientation(
      img.naturalWidth,
      img.naturalHeight,
    );
    const isPortrait = img.naturalHeight > img.naturalWidth * 1.02;

    setOrientationClass(img, orientClass);
    img.classList.toggle("is-portrait", isPortrait);

    const coverFrame = img.closest(".tattva-cover-frame");
    if (coverFrame) {
      setOrientationClass(coverFrame, orientClass);
      coverFrame.classList.toggle("is-portrait", isPortrait);
    }

    const mediaFrame = img.closest(".tattva-editorial-media-frame");
    if (mediaFrame) {
      setOrientationClass(mediaFrame, orientClass);
      mediaFrame.classList.toggle("is-portrait", isPortrait);
    }

    const cardWrap = img.closest(".tattva-card-media-wrap");
    if (cardWrap) {
      cardWrap.classList.toggle("is-portrait", isPortrait);
    }

    const figure = img.closest("figure");
    if (figure) {
      setOrientationClass(figure, orientClass);
      figure.classList.toggle("is-portrait", isPortrait);
    }
  }

  function showMediaErrorNotice(img) {
    if (!img || img.dataset.tattvaErrorShown === "1") return;
    img.dataset.tattvaErrorShown = "1";
    img.style.display = "none";

    const host =
      img.closest(".tattva-cover-frame") ||
      img.closest(".tattva-editorial-media-frame") ||
      img.closest(".tattva-card-media-wrap") ||
      img.parentElement;

    if (!host || host.querySelector(".tattva-media-error-notice")) return;

    const isCard = Boolean(img.closest(".tattva-card-media-wrap"));
    const notice = document.createElement("div");
    notice.className = "tattva-media-error-notice";
    notice.setAttribute("role", "status");

    if (isCard) {
      notice.innerHTML =
        "<strong>Imagen temporalmente no disponible</strong><span>Verifica los permisos del enlace externo si eres el editor.</span>";
    } else {
      notice.innerHTML =
        "<strong>No se pudo cargar esta fotografía externa</strong><span>Si el enlace proviene de Google Drive, comprueba que el archivo esté compartido como «Cualquier persona con el enlace».</span>";
    }
    host.appendChild(notice);
  }

  function bindEditorialImages(root) {
    const scope = root || document;
    const imgs = scope.querySelectorAll(
      "[data-tattva-editorial-img], [data-tattva-card-img], .tattva-prose img",
    );

    imgs.forEach(function (img) {
      if (img.dataset.tattvaBound === "1") return;
      img.dataset.tattvaBound = "1";

      const handleError = function () {
        const step = Number(img.dataset.tattvaFallbackStep || "0");
        const primaryFallback = img.getAttribute("data-tattva-drive-fallback") || "";
        const gdriveId =
          extractGdriveIdFromUrl(img.currentSrc || img.src) ||
          extractGdriveIdFromUrl(primaryFallback);

        if (step === 0 && primaryFallback && img.src !== primaryFallback) {
          img.dataset.tattvaFallbackStep = "1";
          img.src = primaryFallback;
          return;
        }
        if (step <= 1 && gdriveId) {
          const secondary =
            "https://drive.google.com/uc?export=view&id=" +
            encodeURIComponent(gdriveId);
          if (img.src !== secondary) {
            img.dataset.tattvaFallbackStep = "2";
            img.src = secondary;
            return;
          }
        }
        showMediaErrorNotice(img);
      };

      img.addEventListener("load", function () {
        applyOrientationState(img);
      });
      img.addEventListener("error", handleError);

      if (img.complete) {
        if (img.naturalWidth > 0) {
          applyOrientationState(img);
        } else {
          handleError();
        }
      }
    });
  }

  window.tattvaBindEditorialImages = bindEditorialImages;

  /**
   * Barra de progreso de lectura ultrasutil (2px) en artículos individuales.
   */
  function initReadingProgress() {
    const bar = document.querySelector("[data-reading-progress-bar]");
    const content = document.querySelector("[data-reading-content]");
    if (!bar || !content) return;

    const header = document.getElementById("site-header");
    const wrapper = bar.parentElement;
    let ticking = false;

    function syncTop() {
      if (!wrapper || !header) return;
      const rect = header.getBoundingClientRect();
      wrapper.style.top = Math.max(0, Math.round(rect.bottom)) + "px";
    }

    function updateProgress() {
      ticking = false;
      const rect = content.getBoundingClientRect();
      const scrollTop = window.scrollY || window.pageYOffset || 0;
      const start = Math.max(0, rect.top + scrollTop - 160);
      const end = Math.max(
        start + 1,
        rect.bottom + scrollTop - window.innerHeight * 0.72,
      );
      const ratio = Math.max(0, Math.min(1, (scrollTop - start) / (end - start)));
      bar.style.width = (ratio * 100).toFixed(2) + "%";
    }

    function onScroll() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateProgress);
      }
    }

    syncTop();
    updateProgress();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", function () {
      syncTop();
      updateProgress();
    });
  }

  /**
   * Botón discreto «Copiar enlace» en artículos de la Bitácora.
   */
  function initArticleShare() {
    const copyBtns = document.querySelectorAll("[data-copy-article-url]");
    if (!copyBtns.length) return;

    copyBtns.forEach(function (btn) {
      const originalLabel = btn.textContent.trim();
      let resetTimer = null;

      function confirmCopied() {
        btn.textContent = "Enlace copiado ✓";
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(function () {
          btn.textContent = originalLabel;
        }, 2200);
      }

      btn.addEventListener("click", function () {
        const url = btn.getAttribute("data-copy-article-url") || window.location.href;
        if (navigator.clipboard && typeof navigator.clipboard.writeText === "function") {
          navigator.clipboard
            .writeText(url)
            .then(confirmCopied)
            .catch(function () {
              fallbackCopy(url, confirmCopied);
            });
        } else {
          fallbackCopy(url, confirmCopied);
        }
      });
    });

    function fallbackCopy(text, onSuccess) {
      try {
        const ta = document.createElement("textarea");
        ta.value = text;
        ta.setAttribute("readonly", "");
        ta.style.position = "fixed";
        ta.style.opacity = "0";
        document.body.appendChild(ta);
        ta.select();
        document.execCommand("copy");
        document.body.removeChild(ta);
        onSuccess();
      } catch (e) {
        // Silencioso si el navegador bloquea el portapapeles.
      }
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    initHeader();
    initEntryScreen();
    initPracticeTabs();
    initFivePillarsCarousel();
    initJournalFilter();
    bindEditorialImages(document);
    initReadingProgress();
    initArticleShare();
    initHeroAndScrollReveals();
  });
})();