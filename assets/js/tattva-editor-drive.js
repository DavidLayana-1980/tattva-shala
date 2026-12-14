/**
 * Tattva Shala — Asistente del Editor de WordPress (Gutenberg + Clásico)
 * 1. Convierte automáticamente enlaces de Google Drive pegados en párrafos o bloques de imagen en Gutenberg.
 * 2. Muestra vista previa en vivo de la Portada HD con detección de orientación y aviso si Drive es privado.
 * 3. Actualiza contadores SEO en tiempo real en el meta box de Bitácora.
 */
(function () {
  "use strict";

  function extractDriveId(url) {
    const raw = String(url || "").trim().replace(/&amp;/g, "&");
    let m = raw.match(/lh3\.googleusercontent\.com\/d\/([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    m = raw.match(/\/(?:u\/\d+\/)?file\/d\/([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    m = raw.match(/[?&]id=([a-zA-Z0-9_-]{10,})/i);
    if (m) return m[1];
    return "";
  }

  function isDriveUrl(url) {
    return /^https?:\/\/(?:drive\.google\.com|drive\.usercontent\.google\.com|docs\.google\.com\/uc|lh3\.googleusercontent\.com\/d\/)/i.test(
      String(url || "").trim(),
    );
  }

  function normalizeDriveImage(url) {
    const raw = String(url || "").trim().replace(/&amp;/g, "&");
    if (!/^https?:\/\//i.test(raw)) return { primary: "", fallback: "", isDrive: false };
    if (isDriveUrl(raw)) {
      const id = extractDriveId(raw);
      if (id) {
        return {
          primary: "https://lh3.googleusercontent.com/d/" + encodeURIComponent(id) + "=w2400",
          fallback: "https://drive.google.com/thumbnail?id=" + encodeURIComponent(id) + "&sz=w2000",
          isDrive: true,
        };
      }
    }
    const gh = raw.match(/^https:\/\/github\.com\/([^/]+)\/([^/]+)\/blob\/([^/]+)\/(.+)$/);
    if (gh) {
      return {
        primary: "https://cdn.jsdelivr.net/gh/" + gh[1] + "/" + gh[2] + "@" + gh[3] + "/" + gh[4],
        fallback: "",
        isDrive: false,
      };
    }
    return { primary: raw, fallback: "", isDrive: false };
  }

  function stripHtml(html) {
    const div = document.createElement("div");
    div.innerHTML = String(html || "");
    return (div.textContent || div.innerText || "").trim();
  }

  function initMetaboxHelpers() {
    const coverInput = document.getElementById("tattva_external_cover_url");
    const previewBox = document.getElementById("tattva-cover-preview-box");
    const previewImg = document.getElementById("tattva-cover-preview-img");
    const previewMeta = document.getElementById("tattva-cover-preview-meta");
    const previewError = document.getElementById("tattva-cover-preview-error");

    if (coverInput && previewBox && previewImg) {
      let timer = null;

      function testCoverUrl(rawVal) {
        const val = String(rawVal || "").trim();
        if (!val) {
          previewBox.style.display = "none";
          return;
        }
        const urls = normalizeDriveImage(val);
        if (!urls.primary) {
          previewBox.style.display = "block";
          previewImg.style.display = "none";
          if (previewMeta) previewMeta.textContent = "";
          if (previewError) {
            previewError.style.display = "block";
            previewError.textContent = "El enlace no parece una URL válida (debe empezar con https://).";
          }
          return;
        }

        previewBox.style.display = "block";
        previewImg.style.display = "block";
        if (previewError) previewError.style.display = "none";
        if (previewMeta) previewMeta.textContent = "Comprobando enlace y proporción...";
        previewImg.dataset.triedFallback = "0";

        previewImg.onload = function () {
          const isPortrait = previewImg.naturalHeight > previewImg.naturalWidth * 1.02;
          const orient = isPortrait ? "Vertical (se mostrará completa sin recortes)" : "Horizontal";
          if (previewMeta) {
            previewMeta.textContent =
              "Imagen verificada · " +
              orient +
              " (" +
              previewImg.naturalWidth +
              " × " +
              previewImg.naturalHeight +
              " px)";
          }
          if (previewError) previewError.style.display = "none";
        };

        previewImg.onerror = function () {
          if (urls.fallback && previewImg.dataset.triedFallback !== "1") {
            previewImg.dataset.triedFallback = "1";
            previewImg.src = urls.fallback;
            return;
          }
          previewImg.style.display = "none";
          if (previewMeta) previewMeta.textContent = "";
          if (previewError) {
            previewError.style.display = "block";
            previewError.textContent = urls.isDrive
              ? "No se pudo cargar la foto desde Google Drive. Comprueba que el archivo esté compartido como «Cualquier persona con el enlace»."
              : "No se pudo cargar la imagen desde esta URL. Revisa que el enlace sea público y apunte directamente a la imagen.";
          }
        };

        previewImg.src = urls.primary;
      }

      if (coverInput.value.trim()) {
        testCoverUrl(coverInput.value);
      }

      coverInput.addEventListener("input", function () {
        window.clearTimeout(timer);
        timer = window.setTimeout(function () {
          testCoverUrl(coverInput.value);
        }, 350);
      });
    }

    function bindCounter(inputId, countId, maxRecommended) {
      const input = document.getElementById(inputId);
      const countEl = document.getElementById(countId);
      if (!input || !countEl) return;
      function sync() {
        const len = input.value.length;
        countEl.textContent = String(len);
        countEl.style.color = len > maxRecommended ? "#b32d2e" : "";
        countEl.style.fontWeight = len > maxRecommended ? "600" : "";
      }
      input.addEventListener("input", sync);
      sync();
    }

    bindCounter("tattva_seo_title", "tattva-seo-title-count", 60);
    bindCounter("tattva_seo_description", "tattva-seo-desc-count", 155);
  }

  /**
   * En Gutenberg: convierte automáticamente un párrafo con un enlace de Google Drive
   * (o "URL | Pie de foto") en un bloque core/image con la URL directa HD y alt descriptivo.
   */
  function initGutenbergDriveAutoConvert() {
    if (
      typeof window.wp === "undefined" ||
      !window.wp.data ||
      !window.wp.blocks ||
      typeof window.wp.data.subscribe !== "function"
    ) {
      return;
    }

    const handled = new Set();
    let converting = false;

    window.wp.data.subscribe(function () {
      if (converting) return;

      const blockEditor = window.wp.data.select("core/block-editor");
      const editor = window.wp.data.select("core/editor");
      if (!blockEditor || typeof blockEditor.getBlocks !== "function") return;

      const blocks = blockEditor.getBlocks();
      if (!Array.isArray(blocks) || !blocks.length) return;

      const postTitle =
        editor && typeof editor.getEditedPostAttribute === "function"
          ? String(editor.getEditedPostAttribute("title") || "").trim()
          : "";

      blocks.forEach(function (block) {
        if (!block || !block.clientId) return;

        // 1) Bloque de imagen al que se le pegó un enlace compartido de Google Drive sin normalizar.
        if (block.name === "core/image" && block.attributes && block.attributes.url) {
          const rawImgUrl = String(block.attributes.url);
          if (isDriveUrl(rawImgUrl) && rawImgUrl.indexOf("lh3.googleusercontent.com/d/") === -1) {
            const norm = normalizeDriveImage(rawImgUrl);
            if (norm.primary) {
              converting = true;
              try {
                const currentAlt = String(block.attributes.alt || "").trim();
                const currentCap = stripHtml(block.attributes.caption || "");
                const smartAlt = currentAlt || currentCap || postTitle || "Fotografía editorial — Tattva Shala";
                window.wp.data.dispatch("core/block-editor").updateBlockAttributes(block.clientId, {
                  url: norm.primary,
                  alt: smartAlt,
                });
              } finally {
                converting = false;
              }
            }
          }
          return;
        }

        // 2) Bloque de párrafo donde se pegó un enlace de Google Drive (solo o con "| Pie de foto").
        if (block.name === "core/paragraph" && block.attributes && block.attributes.content) {
          const contentHtml = String(block.attributes.content);
          const key = block.clientId + "::" + contentHtml;
          if (handled.has(key)) return;

          let candidateUrl = "";
          let caption = "";

          const anchorMatch = contentHtml.match(
            /^\s*<a\b[^>]*href=["'](https?:\/\/[^"']+)["'][^>]*>(.*?)<\/a>(?:\s*\|\s*([^<]+))?\s*$/i,
          );
          if (anchorMatch) {
            candidateUrl = anchorMatch[1];
            const linkText = stripHtml(anchorMatch[2]);
            const pipeCap = anchorMatch[3] ? anchorMatch[3].trim() : "";
            caption = pipeCap || (linkText && !/^https?:\/\//i.test(linkText) ? linkText : "");
          } else {
            const plain = stripHtml(contentHtml);
            const plainMatch = plain.match(/^(https?:\/\/[^\s]+)(?:\s*\|\s*(.+))?$/i);
            if (plainMatch) {
              candidateUrl = plainMatch[1];
              caption = plainMatch[2] ? plainMatch[2].trim() : "";
            }
          }

          if (!candidateUrl || !isDriveUrl(candidateUrl) || /\.pdf(\?.*)?$/i.test(candidateUrl)) {
            return;
          }

          const norm = normalizeDriveImage(candidateUrl);
          if (!norm.primary) return;

          handled.add(key);
          converting = true;
          try {
            const altText = caption || postTitle || "Fotografía editorial — Tattva Shala";
            const imgBlock = window.wp.blocks.createBlock("core/image", {
              url: norm.primary,
              alt: altText,
              caption: caption,
            });
            window.wp.data.dispatch("core/block-editor").replaceBlock(block.clientId, imgBlock);
          } finally {
            converting = false;
          }
        }
      });
    });
  }

  /**
   * Detecta automáticamente la proporción real de cada imagen dentro del editor
   * (Gutenberg con o sin iframe editor-canvas) y aplica las mismas clases
   * editoriales del sitio publicado: horizontal 100%, cuadrada 680px,
   * vertical 600px y vertical alta 9:16 500px.
   */
  const EDITOR_ORIENT_CLASSES = [
    "tattva-orient-landscape",
    "tattva-orient-square",
    "tattva-orient-portrait",
    "tattva-orient-portrait-tall",
    "tattva-orient-small",
  ];

  function classifyEditorOrientation(width, height) {
    if (!width || !height) return "tattva-orient-landscape";
    const ratio = width / height;
    if (width < 420 && height < 420) return "tattva-orient-small";
    if (ratio >= 1.05) return "tattva-orient-landscape";
    if (ratio >= 0.92) return "tattva-orient-square";
    if (ratio >= 0.62) return "tattva-orient-portrait";
    return "tattva-orient-portrait-tall";
  }

  function applyEditorOrientationClass(el, orientClass) {
    if (!el || !el.classList) return;
    if (el.classList.contains(orientClass)) return;
    EDITOR_ORIENT_CLASSES.forEach(function (cls) {
      el.classList.remove(cls);
    });
    el.classList.add(orientClass);
  }

  function syncEditorImageOrientation(img) {
    if (!img || !img.naturalWidth || !img.naturalHeight) return;
    const orientClass = classifyEditorOrientation(img.naturalWidth, img.naturalHeight);
    applyEditorOrientationClass(img, orientClass);

    const figure = img.closest("figure, .wp-block-image");
    if (figure) {
      applyEditorOrientationClass(figure, orientClass);
    }
  }

  function scanEditorDocumentImages(doc) {
    if (!doc || typeof doc.querySelectorAll !== "function") return;
    const imgs = doc.querySelectorAll(".editor-styles-wrapper .wp-block-image img, .editor-styles-wrapper figure img");
    imgs.forEach(function (img) {
      if (img.dataset.tattvaEditorOrientBound !== "1") {
        img.dataset.tattvaEditorOrientBound = "1";
        img.addEventListener("load", function () {
          syncEditorImageOrientation(img);
        });
      }
      if (img.complete && img.naturalWidth > 0) {
        syncEditorImageOrientation(img);
      }
    });
  }

  function initEditorCanvasOrientationSync() {
    const observedDocs = new WeakSet();

    function watchDoc(doc) {
      if (!doc || !doc.body || observedDocs.has(doc)) return;
      observedDocs.add(doc);
      scanEditorDocumentImages(doc);

      if (typeof MutationObserver !== "undefined") {
        const observer = new MutationObserver(function () {
          scanEditorDocumentImages(doc);
        });
        observer.observe(doc.body, {
          childList: true,
          subtree: true,
          attributes: true,
          attributeFilter: ["src"],
        });
      }
    }

    function attachAllCanvases() {
      watchDoc(document);
      const canvasIframe = document.querySelector('iframe[name="editor-canvas"]');
      if (canvasIframe) {
        if (canvasIframe.dataset.tattvaCanvasHooked !== "1") {
          canvasIframe.dataset.tattvaCanvasHooked = "1";
          canvasIframe.addEventListener("load", function () {
            try {
              if (canvasIframe.contentDocument) {
                watchDoc(canvasIframe.contentDocument);
              }
            } catch (e) {
              // Ignorar si el iframe aún no es accesible.
            }
          });
        }
        try {
          if (canvasIframe.contentDocument && canvasIframe.contentDocument.body) {
            watchDoc(canvasIframe.contentDocument);
          }
        } catch (e) {
          // Ignorar acceso cruzado.
        }
      }
    }

    attachAllCanvases();

    if (typeof MutationObserver !== "undefined" && document.body) {
      const rootObserver = new MutationObserver(attachAllCanvases);
      rootObserver.observe(document.body, { childList: true, subtree: true });
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    initMetaboxHelpers();
    initGutenbergDriveAutoConvert();
    initEditorCanvasOrientationSync();
  });
})();