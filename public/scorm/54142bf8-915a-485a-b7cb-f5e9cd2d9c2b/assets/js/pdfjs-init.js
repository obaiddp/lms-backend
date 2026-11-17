// ===============================
// PDF.js SCORM TRACKER
// Requires: scorm.js  +  pdf.js
//
// HTML data attributes expected on #pdf-canvas:
//   data-file="path/to/file.pdf"
//
// Optional globals (set before this script):
//   REQUIRED_PAGES  {number}  — pages that must be visited for completion
//   VIEW_MODE       {string}  — "paginated" (default) | "sequential"
//   FIT_MODE        {string}  — "width" (default) | "height"
//   PASS_THRESHOLD  {number}  — score threshold for pass (default: 80)
// ===============================

(function () {

  "use strict";

  // ─── GUARD ───────────────────────────────────────────────────────────────

  if (typeof pdfjsLib === "undefined") {
    console.error("pdfjsLib not loaded.");
    return;
  }

  if (typeof SCORM === "undefined") {
    console.error("SCORM wrapper not loaded.");
    return;
  }

  pdfjsLib.GlobalWorkerOptions.workerSrc = "./assets/js/pdf.worker.min.js";

  // ─── RUNTIME STATE ───────────────────────────────────────────────────────

  let pdfDoc = null;
  let currentPage = 1;
  let isRendering = false;
  let pendingPage = null;
  let canvas;
  let ctx;
  let container;
  let pageNumEl;
  let pageCountEl;
  let pdfFile;
  let resizeTimer = null;
  let pageStartTime = null;
  let visitedPages = new Set();
  let pageTimes = {};
  let sequentialObserver = null;
  let isFullscreenTransition = false;

  // CONFIG

  const viewMode = typeof VIEW_MODE !== "undefined" ? VIEW_MODE : "page";

  const fitMode =
    typeof FIT_MODE !== "undefined"
      ? FIT_MODE
      : "width";

  let requiredPages =
    typeof REQUIRED_PAGES !== "undefined"
      ? REQUIRED_PAGES
      : 0;

  // Was an explicit page-completion marker configured for this package?
  // Older packages don't carry this global, so default to true to
  // preserve their existing behavior.
  const hasCompletionMarker =
    typeof HAS_COMPLETION_MARKER !== "undefined"
      ? !!HAS_COMPLETION_MARKER
      : true;

  const passThreshold =
    typeof PASS_THRESHOLD !== "undefined"
      ? PASS_THRESHOLD
      : 80;

  const fullscreenEnabled =
    typeof FULLSCREEN_ENABLED !== "undefined"
      ? Number(FULLSCREEN_ENABLED)
      : 1;

  // =========================================================
  // BOOT
  // =========================================================

  document.addEventListener("DOMContentLoaded", init);

  function init() {

    canvas = document.getElementById("pdf-canvas");

    if (!canvas) {
      console.error("#pdf-canvas not found.");
      return;
    }
    if (fitMode === "height") {
      canvas.style.maxHeight = "100%";
    } else {
      canvas.style.maxHeight = "";
    }
    applyNavigationSettings();
    initFooterNavigation();
    ctx = canvas.getContext("2d");
    container = document.getElementById("pdf-container");
    pageNumEl = document.getElementById("page-num");
    pageCountEl = document.getElementById("page-count");
    pdfFile = canvas.dataset.file;

    if (!pdfFile) {
      console.error("Missing PDF file.");
      return;
    }

    if (viewMode === "sequential") {
      container.classList.add("sequential");
      updateSequentialUI();

    }

    SCORM.init();
    restoreTracking();
    loadPdf();
    bindEvents();
  }
  // LOAD PDF

  function loadPdf() {
    pdfjsLib.getDocument(pdfFile).promise.then(function (doc) {
      pdfDoc = doc;

      if (pageCountEl) {
        updatePageInfo(currentPage, doc.numPages);
      }

      if (
        requiredPages <= 0 ||
        requiredPages > doc.numPages
      ) {
        requiredPages = doc.numPages;
      }

      if (viewMode === "sequential") {
        renderSequential();
      } else {
        renderPage(currentPage);
      }

    })
      .catch(function (err) {
        console.error("PDF load error:", err);
      });
  }

  // SCALE
  function computeScale(page) {

    const viewport =
      page.getViewport({ scale: 1 });

    const header =
      document.getElementById("app-header");

    const headerHeight =
      header ? header.offsetHeight : 0;

    const availableWidth =
      container.clientWidth - 20;

    const availableHeight =
      window.innerHeight - headerHeight - 20;

    // Sequential mode
    if (viewMode === "sequential") {

      const safeWidth =
        Math.min(availableWidth, 1200);

      return safeWidth / viewport.width;
    }

    // PAGINATED FIT HEIGHT
    const widthScale = availableWidth / viewport.width;
    const heightScale = availableHeight / viewport.height;

    if (fitMode === "height") {
      // Fit inside both width and height
      return Math.min(widthScale, heightScale);
    }
    // Fit to width
    return widthScale;
  }

  // PAGINATED RENDER

function renderPage(pageNumber) {

  stopPageTimer(currentPage);

  if (isRendering) {
    pendingPage = pageNumber;
    return;
  }

  isRendering = true;

  pdfDoc.getPage(pageNumber)

    .then(function (page) {

      const scale = computeScale(page);

      // HiDPI / Retina support
      const outputScale =
        (window.devicePixelRatio || 1) * 2;
      const viewport =
        page.getViewport({
          scale: scale
        });

      const scaledViewport =
        page.getViewport({
          scale: scale * outputScale
        });

      // Internal canvas resolution
      canvas.width = scaledViewport.width;
      canvas.height = scaledViewport.height;

      // Visual size
      canvas.style.width = viewport.width + "px";
      canvas.style.height = viewport.height + "px";

      // Reset transforms
      ctx.setTransform(outputScale,0,0,outputScale,0,0);
      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = "high";

      return page.render({
        canvasContext: ctx,
        viewport: viewport
      }).promise;

    })

    .then(function () {

      isRendering = false;
      currentPage = pageNumber;
      if (pageNumEl) {
        updatePageInfo(currentPage,pdfDoc.numPages);
      }

      updateNavButtons();
      startPageTimer(currentPage);
      trackProgress(currentPage);
      if (pendingPage !== null) {
        const nextPage = pendingPage;
        pendingPage = null;
        renderPage(nextPage);
      }
    })
    .catch(function (err) {
      isRendering = false;
      console.error("Render error:",err);
    });
}

  // =========================================================
  // SEQUENTIAL RENDER
  // =========================================================

  function renderSequential() {

    container.innerHTML = "";

    if (sequentialObserver) {
      sequentialObserver.disconnect();
      sequentialObserver = null;
    }

    let pageNumber = 1;

    function renderNext() {

      if (pageNumber > pdfDoc.numPages) {
        observeSequentialPages();

        // restore position
        setTimeout(() => {

          const target = document.querySelector(
            `.pdf-page[data-page="${currentPage}"]`
          );

          if (target) {
            target.scrollIntoView({
              behavior: "auto",
              block: "start"
            });
          }

        }, 100);

        return;
      }

      pdfDoc.getPage(pageNumber)

        .then(page => {

          const scale = computeScale(page);

          const viewport =
            page.getViewport({ scale });

          const wrapper =
            document.createElement("div");

          wrapper.className = "pdf-page";
          wrapper.dataset.page = pageNumber;

          const canvas =
            document.createElement("canvas");

          const ctx =
            canvas.getContext("2d");

          canvas.width = viewport.width;
          canvas.height = viewport.height;

          wrapper.appendChild(canvas);

          container.appendChild(wrapper);

          return page.render({
            canvasContext: ctx,
            viewport
          }).promise;
        })

        .then(() => {

          pageNumber++;

          requestAnimationFrame(renderNext);

        })

        .catch(err => {

          console.error(
            "Sequential render error:",
            err
          );
        });
    }

    renderNext();
  }

  // =========================================================
  // OBSERVER
  // =========================================================

  function observeSequentialPages() {

    const pages =
      document.querySelectorAll(".pdf-page");

    if (!pages.length) {
      return;
    }

    let currentVisiblePage =
      currentPage || 1;

    // track restored page immediately

    if (!visitedPages.has(currentVisiblePage)) {
      trackProgress(currentVisiblePage);
    }

    startPageTimer(currentVisiblePage);

    updatePageInfo(
      currentVisiblePage,
      pdfDoc.numPages
    );

    sequentialObserver =
      new IntersectionObserver(

        function (entries) {

          let bestEntry = null;

          entries.forEach(function (entry) {

            if (!entry.isIntersecting) {
              return;
            }

            // choose most visible page
            if (
              !bestEntry ||
              entry.intersectionRatio >
              bestEntry.intersectionRatio
            ) {
              bestEntry = entry;
            }
          });

          if (!bestEntry) {
            return;
          }

          const page =
            parseInt(
              bestEntry.target.dataset.page,
              10
            );

          if (
            page === currentVisiblePage
          ) {
            return;
          }

          stopPageTimer(
            currentVisiblePage
          );

          startPageTimer(page);

          currentVisiblePage = page;
          currentPage = page;

          updatePageInfo(
            page,
            pdfDoc.numPages
          );

          trackProgress(page);

        },

        {
          root: null,
          threshold: [
            0.25,
            0.5,
            0.75
          ]
        }
      );

    pages.forEach(function (page) {

      sequentialObserver.observe(page);

    });
  }
  // =========================================================
  // TRACKING
  // =========================================================

  function trackProgress(page) {

    visitedPages.add(page);
    updateProgressBar();
    SCORM.setLocation(String(page));

    saveTracking(page);

    const score = Math.min(
      100,
      Math.round(
        (visitedPages.size / requiredPages) * 100
      )
    );

    SCORM.setScore(score);

    if (visitedPages.size >= requiredPages) {
      const hasQuiz =
        typeof window.QUIZ_HAS_QUESTIONS === "boolean"
          ? window.QUIZ_HAS_QUESTIONS
          : !!(
              typeof window.QUIZ_DATA !== "undefined" &&
              window.QUIZ_DATA &&
              Array.isArray(window.QUIZ_DATA.questions) &&
              window.QUIZ_DATA.questions.length > 0
            );

      if (!hasQuiz) {
        // No quiz attached — reaching the required pages IS the whole
        // course, so report completed + passed here as before. `true` is
        // now passed explicitly: SCORM.complete()'s `success` parameter
        // no longer defaults to `true`, since that default previously
        // caused "attempt" mode elsewhere to always report "passed"
        // regardless of the real quiz result (see scorm.js).
        SCORM.complete(true);
      } else if (hasCompletionMarker) {
        // A quiz IS attached, and an explicit page-completion marker WAS
        // configured. The marker should still report "completed" the
        // moment it's reached — same rule as the video player — so the
        // LMS (Moodle included) reflects real progress and shows the
        // in-page "Next"/quiz button right away instead of waiting for
        // the very last page. We pass `null` here so SCORM.complete()
        // only sets completion_status, and deliberately leaves
        // success_status (pass/fail) untouched: that's set for real by
        // quiz.js, using the learner's actual quiz result, once they
        // submit it.
        SCORM.complete(null);
      } else {
        // No marker was configured. Reporting "completed" here — before
        // the learner has even opened the quiz — would let some LMSs
        // treat the course as finished early. Leave the status as
        // "incomplete" and let quiz.js's finalizeScorm() set
        // completion_status and success_status together, from the real
        // quiz result, once submitted.
        console.log("[SCORM] Required pages viewed, no completion marker — waiting for quiz submission");
      }
      maybeOfferQuiz();
    }
  }

  // =========================================================
  // QUIZ HAND-OFF (assets/js/quiz.js, when a quiz was baked in)
  // =========================================================

  let quizOffered = false;

  function maybeOfferQuiz() {
    const hasQuiz =
      typeof window.QUIZ_HAS_QUESTIONS === "boolean"
        ? window.QUIZ_HAS_QUESTIONS
        : !!(
            typeof window.QUIZ_DATA !== "undefined" &&
            window.QUIZ_DATA &&
            Array.isArray(window.QUIZ_DATA.questions) &&
            window.QUIZ_DATA.questions.length > 0
          );

    if (!hasQuiz || quizOffered) return;

    if (typeof window.offerQuiz === "function") {
      quizOffered = true;
      // Just surfaces the small corner button — never blocks the document.
      // SCORM score/pass-fail for the quiz itself is finalized by quiz.js
      // once the learner opens it and submits.
      window.offerQuiz();
    }
  }

  // =========================================================
  // SAVE / RESTORE
  // =========================================================

  function saveTracking(page) {

    SCORM.setSuspendData({
      page,
      visited: Array.from(visitedPages),
      pageTimes
    });
  }

  function restoreTracking() {

    try {

      const data =
        SCORM.getSuspendData();

      if (!data) return;

      if (data.page) {
        currentPage = parseInt(data.page);
      }

      if (data.visited) {
        visitedPages =
          new Set(data.visited);
      }

      if (data.pageTimes) {
        pageTimes = data.pageTimes;
      }
      updateProgressBar();

    } catch (err) {
      console.warn(err);
    }
  }

  // =========================================================
  // TIMER
  // =========================================================

  function startPageTimer() {
    pageStartTime = Date.now();
  }

  function stopPageTimer(page) {

    if (!pageStartTime || !page) {
      return;
    }

    const seconds =
      Math.floor(
        (Date.now() - pageStartTime) / 1000
      );

    pageTimes[page] =
      (pageTimes[page] || 0) + seconds;

    pageStartTime = null;
  }

  // =========================================================
  // NAVIGATION
  // =========================================================

  function updateNavButtons() {

    const atFirst = currentPage <= 1;
    const atLast = currentPage >= pdfDoc.numPages;

    document.querySelectorAll(
      '#btn-prev-top, #btn-prev-bottom'
    ).forEach(function (btn) {
      btn.disabled = atFirst;
    });

    document.querySelectorAll(
      '#btn-next-top, #btn-next-bottom'
    ).forEach(function (btn) {
      btn.disabled = atLast;
    });
  }

  // =========================================================
  // EVENTS
  // =========================================================

  function bindEvents() {

    document
      .querySelectorAll("#btn-prev-top")
      .forEach(function (btn) {

        btn.addEventListener("click", function () {

          if (currentPage > 1) {
            renderPage(currentPage - 1);
          }
        });
      });

    document
      .querySelectorAll("#btn-next-top")
      .forEach(function (btn) {

        btn.addEventListener("click", function () {

          if (
            pdfDoc &&
            currentPage < pdfDoc.numPages
          ) {
            renderPage(currentPage + 1);
          }
        });
      });

    // fullscreen buttons

    document
      .querySelectorAll(
        "#btn-fullpage-top"
      )
      .forEach(function (btn) {

        if (!fullscreenEnabled) {
          btn.style.display = "none";
          return;
        }

        btn.addEventListener(
          "click",
          toggleFullPage
        );
      });

    // fullscreen change

    document.addEventListener(
      "fullscreenchange",
      function () {
        isFullscreenTransition = true;
        const isFullscreen = !!document.fullscreenElement;
        document.querySelectorAll("#btn-fullpage-top")
          .forEach(function (btn) {
            btn.textContent = isFullscreen
              ? BTN_EXIT_FULLSCREEN
              : BTN_FULLSCREEN;
          });

        updateSequentialUI();
        setTimeout(function () {

          if (!pdfDoc) return;

          if (viewMode === "sequential") {

            updateSequentialUI();

            const target = document.querySelector(
              `.pdf-page[data-page="${currentPage}"]`
            );

            if (target) {
              target.scrollIntoView({
                behavior: "auto",
                block: "start"
              });
            }

            isFullscreenTransition = false; // ADD THIS

            return;
          } else {
            renderPage(currentPage);
            isFullscreenTransition = false;
          }

        }, 250);
      });

    // resize

    window.addEventListener(
      "resize",
      function () {
        if (isFullscreenTransition) {
          return;
        }
        if (!pdfDoc) return;

        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {

          if (viewMode === "sequential") {

            const restorePage =
              currentPage || 1;

            renderSequential();

            setTimeout(() => {

              const target =
                document.querySelector(
                  `.pdf-page[data-page="${restorePage}"]`
                );

              if (target) {

                target.scrollIntoView({
                  behavior: "auto",
                  block: "start"
                });
              }

            }, 300);

          } else {

            renderPage(currentPage);
          }

        }, 200);
      });

    // unload

    window.addEventListener(
      "beforeunload",
      function () {

        stopPageTimer(currentPage);

        saveTracking(currentPage);

        SCORM.finish();
      });
  }

  // FULLSCREEN
  function toggleFullPage() {

    if (!fullscreenEnabled) {
      return;
    }

    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen?.();
      document.querySelectorAll(
        "#btn-fullpage-top"
      ).forEach(function (btn) {
        btn.textContent = BTN_EXIT_FULLSCREEN;
      });
    } else {
      document.exitFullscreen?.();
      document.querySelectorAll(
        "#btn-fullpage-top"
      ).forEach(function (btn) {
        btn.textContent = BTN_FULLSCREEN;
      });
    }
  }

  function updateSequentialUI() {
    const isFullscreen = !!document.fullscreenElement;
    const prevBtns = document.querySelectorAll(
      '#btn-prev-top, #btn-prev-bottom'
    );
    const nextBtns = document.querySelectorAll(
      '#btn-next-top, #btn-next-bottom'
    );

    if (viewMode === "sequential") {
      prevBtns.forEach(btn => {
        btn.style.display = "none";
      });
      nextBtns.forEach(btn => {
        btn.style.display = "none";
      });
    } else {
      applyNavigationSettings();
    }
  }
  function applyNavigationSettings() {

    const settings = NAVIGATION_SETTINGS || {};
    const position = settings.position || 'both';

    const headerSettings = settings.header || {};
    const footerSettings = settings.footer || {};

    const header = document.getElementById('app-header');
    const footer = document.getElementById('app-footer');
    const main = document.getElementById('app-main');

    // =====================================
    // SHOW / HIDE HEADER & FOOTER
    // =====================================

    let headerHeight = 0;
    let footerHeight = 0;

    if (position === 'header' || position === 'both') {

      if (header) {
        header.style.display = 'flex';
        headerHeight = header.offsetHeight || 64;
      }

    } else {

      if (header) {
        header.style.display = 'none';
      }

    }

    if (position === 'footer' || position === 'both') {

      if (footer) {
        footer.style.display = 'flex';
        footerHeight = footer.offsetHeight || 64;
      }

    } else {

      if (footer) {
        footer.style.display = 'none';
      }

    }

    // =====================================
    // MAIN CONTENT HEIGHT
    // =====================================

    if (main) {

      main.style.marginTop = headerHeight + 'px';
      main.style.marginBottom = footerHeight + 'px';

      main.style.height = `calc(100vh - ${headerHeight + footerHeight}px)`;

    }

    // =====================================
    // HEADER CONTROLS
    // =====================================
    const courseTitle = document.getElementById('course-title');
    const btnPrevTop = document.getElementById('btn-prev-top');
    const pageInfoTop = document.getElementById('page-info');
    const btnNextTop = document.getElementById('btn-next-top');
    const btnFullscreenTop = document.getElementById('btn-fullpage-top');

    if (courseTitle) {
      courseTitle.style.display =
        Number(headerSettings.show_course_title) === 1
          ? ''
          : 'none';
    }

    if (btnPrevTop) {
      btnPrevTop.style.display =
        Number(headerSettings.prev) === 1
          ? ''
          : 'none';
    }

    if (pageInfoTop) {
      pageInfoTop.style.display =
        Number(headerSettings.pageinfo) === 1
          ? 'flex'
          : 'none';
    }

    if (btnNextTop) {
      btnNextTop.style.display =
        Number(headerSettings.next) === 1
          ? ''
          : 'none';
    }

    if (btnFullscreenTop) {
      btnFullscreenTop.style.display =
        Number(headerSettings.fullscreen) === 1 &&
          Number(FULLSCREEN_ENABLED) === 1
          ? ''
          : 'none';
    }

    // =====================================
    // FOOTER CONTROLS
    // =====================================

    const btnPrevBottom = document.getElementById('btn-prev-bottom');
    const pageInfoBottom = document.getElementById('page-info-footer');
    const btnNextBottom = document.getElementById('btn-next-bottom');
    const progressWrapper = document.getElementById('progress-wrapper');

    if (btnPrevBottom) {
      btnPrevBottom.style.display =
        Number(footerSettings.prev) === 1
          ? '' : 'none';
    }

    if (pageInfoBottom) {
      pageInfoBottom.style.display =
        Number(footerSettings.pageinfo) === 1
          ? 'flex' : 'none';
    }

    if (btnNextBottom) {
      btnNextBottom.style.display =
        Number(footerSettings.next) === 1
          ? '' : 'none';
    }
    if (progressWrapper) {
      progressWrapper.style.display =
        Number(footerSettings.progressBar) === 1
          ? '' : 'none';
    }

  }
  function initFooterNavigation() {

    document.getElementById('btn-prev-bottom')?.addEventListener('click', function () {
      if (currentPage > 1) {
        renderPage(currentPage - 1);
      }
    });

    document.getElementById('btn-next-bottom')?.addEventListener('click', function () {
      if (pdfDoc && currentPage < pdfDoc.numPages) {
        renderPage(currentPage + 1);
      }
    });
  }
  function updateProgressBar() {
    const totalPages = pdfDoc ? pdfDoc.numPages : 0;
    const progress = Math.min(
        100,
        Math.round(
            (visitedPages.size / totalPages) * 100
        )
    );

    const bar = document.getElementById('progress-bar');
    const text = document.getElementById('progress-text');

    if (bar) {
      bar.style.width = progress + '%';
    }

    if (text) {
      text.textContent = progress + '%';
    }
  }
  function updatePageInfo(currentPage, totalPages) {
    document.getElementById('page-num').textContent = currentPage;
    document.getElementById('page-count').textContent = totalPages;
    document.getElementById('page-num-footer').textContent = currentPage;
    document.getElementById('page-count-footer').textContent = totalPages;
    updateProgressBar();
  }

}());