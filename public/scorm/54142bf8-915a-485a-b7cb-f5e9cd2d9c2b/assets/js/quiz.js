/**
 * quiz.js — end-of-document knowledge check (pdf/ppt template)
 * =========================================================================
 * Reads window.QUIZ_DATA (injected by index.html). If it's absent/empty,
 * this script does nothing and the course behaves exactly as before.
 *
 * pdfjs-init.js calls window.showQuiz() once the required number of pages
 * have been visited — never before that threshold is reached. This then
 * shows a "Content Complete" screen with a Next button; only after the
 * learner clicks Next does the actual quiz appear.
 *
 * This is a real assessment, not a self-check: the learner answers each
 * question and navigates through the quiz freely, but never sees whether
 * an individual answer was right or wrong.
 *   - Questions are shown QUIZ_QUESTIONS_PER_PAGE at a time.
 *   - If QUIZ_RANDOM_SHUFFLE is true, question order is randomized once
 *     per attempt.
 *   - Previous/Next just navigate between pages — no grading happens
 *     until the learner submits on the final page.
 *   - Submitting scores every question at once and shows only the final
 *     pass/fail result (with score % and a feedback message) — never
 *     which individual options were correct or incorrect.
 *   - The quiz is a single attempt: once submitted, the result screen is
 *     final and there is no "Retake Quiz" option.
 *
 * On finishing the quiz it calls the SCORM wrapper already defined in
 * assets/js/scorm.js (SCORM.setScore, SCORM.complete, SCORM.commit) to
 * finalize completion using the learner's quiz score.
 */
(function () {
    "use strict";

    // QUIZ_DATA ships base64-encoded (window.QUIZ_DATA_B64) so the question
    // bank/options aren't sitting in the page as plain, pretty-printable
    // JSON. This is obfuscation, not real security — anyone can atob() it
    // in devtools — it just avoids the plaintext being trivially readable.
    // Falls back to window.QUIZ_DATA for older-generated packages.
    function decodeQuizData() {
        if (typeof window.QUIZ_DATA_B64 === "string" && window.QUIZ_DATA_B64) {
            try {
                var binary = atob(window.QUIZ_DATA_B64);
                var percentEncoded = "";
                for (var i = 0; i < binary.length; i++) {
                    var code = binary.charCodeAt(i).toString(16);
                    percentEncoded += "%" + (code.length < 2 ? "0" + code : code);
                }
                return JSON.parse(decodeURIComponent(percentEncoded));
            } catch (e) {
                return null;
            }
        }
        return window.QUIZ_DATA || null;
    }

    function sha256Hex(input) {
    function rightRotate(value, amount) {
        return (value >>> amount) | (value << (32 - amount));
    }

    // Convert JavaScript string to UTF-8 bytes.
    function utf8Bytes(str) {
        var bytes = [];

        for (var n = 0; n < str.length; n++) {
            var code = str.charCodeAt(n);

            if (code < 0x80) {
                bytes.push(code);

            } else if (code < 0x800) {
                bytes.push(0xc0 | (code >> 6));
                bytes.push(0x80 | (code & 0x3f));

            } else if (code >= 0xd800 && code <= 0xdbff) {
                // UTF-16 surrogate pair -> Unicode code point
                var next = str.charCodeAt(++n);

                if (next >= 0xdc00 && next <= 0xdfff) {
                    var codePoint =
                        0x10000 +
                        ((code - 0xd800) << 10) +
                        (next - 0xdc00);

                    bytes.push(0xf0 | (codePoint >> 18));
                    bytes.push(0x80 | ((codePoint >> 12) & 0x3f));
                    bytes.push(0x80 | ((codePoint >> 6) & 0x3f));
                    bytes.push(0x80 | (codePoint & 0x3f));
                } else {
                    // Invalid/unpaired surrogate
                    n--;
                    bytes.push(0xef, 0xbf, 0xbd);
                }

            } else if (code >= 0xdc00 && code <= 0xdfff) {
                // Invalid/unpaired low surrogate
                bytes.push(0xef, 0xbf, 0xbd);

            } else {
                bytes.push(0xe0 | (code >> 12));
                bytes.push(0x80 | ((code >> 6) & 0x3f));
                bytes.push(0x80 | (code & 0x3f));
            }
        }

        return bytes;
    }

    // -----------------------------------------------------------------
    // Original SHA-256 initialization
    // -----------------------------------------------------------------
    var mathPow = Math.pow;
    var maxWord = mathPow(2, 32);
    var i, j;
    var result = "";

    var hash = sha256Hex.h = sha256Hex.h || [];
    var k = sha256Hex.k = sha256Hex.k || [];
    var primeCounter = k.length;

    // Generate SHA-256 constants
    var isComposite = {};

    for (var candidate = 2; primeCounter < 64; candidate++) {
        if (!isComposite[candidate]) {
            for (i = 0; i < 313; i += candidate) {
                isComposite[i] = candidate;
            }

            hash[primeCounter] =
                (mathPow(candidate, 0.5) * maxWord) | 0;

            k[primeCounter++] =
                (mathPow(candidate, 1 / 3) * maxWord) | 0;
        }
    }

    hash = hash.slice(0, 8);

    // -----------------------------------------------------------------
    // UTF-8 input
    // -----------------------------------------------------------------
    var bytes = utf8Bytes(String(input));
    var bitLength = bytes.length * 8;
    var words = [];

    // SHA-256 padding
    bytes.push(0x80);

    while (bytes.length % 64 !== 56) {
        bytes.push(0x00);
    }

    // Convert UTF-8 bytes into 32-bit words
    for (i = 0; i < bytes.length; i++) {
        j = bytes[i];

        words[i >> 2] |=
            j << ((3 - i) % 4) * 8;
    }

    // Append 64-bit message length
    words[words.length] =
        ((bitLength / maxWord) | 0);

    words[words.length] =
        bitLength;

    // -----------------------------------------------------------------
    // SHA-256 compression
    // -----------------------------------------------------------------
    for (j = 0; j < words.length;) {
        var w = words.slice(j, j += 16);
        var oldHash = hash;

        hash = hash.slice(0, 8);

        for (i = 0; i < 64; i++) {
            var w15 = w[i - 15];
            var w2 = w[i - 2];

            var a = hash[0];
            var e = hash[4];

            var temp1 =
                hash[7]
                + (
                    rightRotate(e, 6)
                    ^ rightRotate(e, 11)
                    ^ rightRotate(e, 25)
                )
                + (
                    (e & hash[5])
                    ^ ((~e) & hash[6])
                )
                + k[i]
                + (
                    w[i] = (i < 16)
                        ? w[i]
                        : (
                            w[i - 16]
                            + (
                                rightRotate(w15, 7)
                                ^ rightRotate(w15, 18)
                                ^ (w15 >>> 3)
                            )
                            + w[i - 7]
                            + (
                                rightRotate(w2, 17)
                                ^ rightRotate(w2, 19)
                                ^ (w2 >>> 10)
                            )
                        ) | 0
                );

            var temp2 =
                (
                    rightRotate(a, 2)
                    ^ rightRotate(a, 13)
                    ^ rightRotate(a, 22)
                )
                + (
                    (a & hash[1])
                    ^ (a & hash[2])
                    ^ (hash[1] & hash[2])
                );

            hash = [
                (temp1 + temp2) | 0
            ].concat(hash);

            hash[4] =
                (hash[4] + temp1) | 0;
        }

        for (i = 0; i < 8; i++) {
            hash[i] =
                (hash[i] + oldHash[i]) | 0;
        }
    }

    // -----------------------------------------------------------------
    // Convert hash to hexadecimal
    // -----------------------------------------------------------------
    for (i = 0; i < 8; i++) {
        for (j = 3; j + 1; j--) {
            var b =
                (hash[i] >> (j * 8)) & 255;

            result +=
                ((b < 16) ? "0" : "")
                + b.toString(16);
        }
    }

    return result;
}


    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    function init() {
        var data = decodeQuizData();

        if (!data || !Array.isArray(data.questions) || !data.questions.length) {
            return; // no quiz for this course — nothing to do
        }

        var overlay = document.getElementById("quiz-overlay");
        if (!overlay) return;

        var quizSalt = typeof window.QUIZ_SALT === "string" ? window.QUIZ_SALT : "";
        var showAnswers = window.QUIZ_SHOW_ANSWERS === true;

        var passPercentage = Number(window.QUIZ_PASS_PERCENTAGE);
        if (!isFinite(passPercentage) || passPercentage <= 0) {
            passPercentage = 70;
        }

        var questions = data.questions;
        var totalQuestions = questions.length;

        var shuffle = window.QUIZ_RANDOM_SHUFFLE === true;
        var perPageRaw = parseInt(window.QUIZ_QUESTIONS_PER_PAGE, 10);
        var perPage = isFinite(perPageRaw) && perPageRaw > 0 ? perPageRaw : 1;
        perPage = Math.max(1, Math.min(perPage, totalQuestions));

        /* ====================================================================
           PLAYBACK STATE (reset on init)
        ==================================================================== */
        var questionOrder, totalPages, page, maxVisitedPage;
        var answers, advanceBtnRef;

        function resetState() {
            questionOrder = shuffle ? shuffledIndexes(totalQuestions) : sequentialIndexes(totalQuestions);
            totalPages = Math.ceil(totalQuestions / perPage);
            page = 0;
            maxVisitedPage = 0;
            answers = {};      // absolute question position -> selected option indexes
        }
        resetState();

        function sequentialIndexes(n) {
            var order = [];
            for (var i = 0; i < n; i++) order.push(i);
            return order;
        }

        function shuffledIndexes(n) {
            var order = sequentialIndexes(n);
            for (var i = order.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var tmp = order[i];
                order[i] = order[j];
                order[j] = tmp;
            }
            return order;
        }

        function questionAt(pos) {
            return questions[questionOrder[pos]];
        }

        function pageBounds(pageIndex) {
            var start = pageIndex * perPage;
            var end = Math.min(start + perPage, totalQuestions);
            return { start: start, end: end };
        }

        function isPageAnswered(pageIndex) {
            var bounds = pageBounds(pageIndex);
            for (var pos = bounds.start; pos < bounds.end; pos++) {
                if (!(answers[pos] || []).length) return false;
            }
            return true;
        }

        var quizShown = false;

        /* ====================================================================
           CORNER BUTTON — offered once the required pages have been
           visited. Does NOT hide the document or block navigation; the
           learner can keep reading and take the quiz whenever they click it.
        ==================================================================== */
        window.offerQuiz = function () {
            if (document.getElementById("quiz-corner-btn")) return; // already offered

            var btn = document.createElement("button");
            btn.type = "button";
            btn.id = "quiz-corner-btn";
            btn.className = "quiz-corner-btn";
            btn.innerHTML =
                '<span>Next</span>' +
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" ' +
                'stroke-linecap="round" stroke-linejoin="round">' +
                '<line x1="5" y1="12" x2="19" y2="12"></line>' +
                '<polyline points="12 5 19 12 12 19"></polyline>' +
                '</svg>';

            btn.addEventListener("click", function () {
                btn.remove();
                window.showQuiz();
            });

            document.body.appendChild(btn);
        };

        /* ====================================================================
           Opens the quiz itself, in the normal flow of the current page
           (not a viewport-fixed overlay) — see quiz.css for why.
        ==================================================================== */
        function markCompletionOnQuizAttempt() {
            // Completion is intentionally NOT sent when the quiz is opened.
            // It is sent only after the learner submits the quiz when the
            // frontend selected quiz_completion_trigger="attempt".
        }

        window.showQuiz = function () {
            markCompletionOnQuizAttempt();
            if (quizShown) return; // only ever show once per session
            quizShown = true;

            var cornerBtn = document.getElementById("quiz-corner-btn");
            if (cornerBtn) cornerBtn.remove();

            var mainEl = document.getElementById("app-main");
            if (mainEl) {
                mainEl.style.display = "none";
            }
            var headerEl = document.getElementById("app-header");
            if (headerEl) headerEl.style.display = "none";
            var footerEl = document.getElementById("app-footer");
            if (footerEl) footerEl.style.display = "none";

            overlay.style.display = "flex";
            renderPage(); // straight into the quiz — no "Video Complete" screen
        };

        /* ====================================================================
           SCREEN TRANSITIONS
        ==================================================================== */
        function swapScreen(renderFn) {
            var current = overlay.firstElementChild;
            if (current) {
                current.classList.add("qz-anim-out");
                setTimeout(renderFn, 150);
            } else {
                renderFn();
            }
        }

        /* ====================================================================
           SCREEN — Quiz page (QUIZ_QUESTIONS_PER_PAGE questions at a time)
        ==================================================================== */
        function renderPage() {
            var bounds = pageBounds(page);

            var html = '<div class="quiz-box qz-anim-pop">';
            html += '<div class="quiz-page-header">' +
                '<span class="quiz-page-label">Page ' + (page + 1) + ' of ' + totalPages + '</span>' +
                '<span class="quiz-page-label">Questions ' + (bounds.start + 1) + '\u2013' + bounds.end + ' of ' + totalQuestions + '</span>' +
                '</div>';

            var progressPct = totalPages ? Math.round(((page + 1) / totalPages) * 100) : 0;
            html += '<div class="quiz-progress-track"><div class="quiz-progress-fill" style="width:' + progressPct + '%"></div></div>';

            html += '<div class="quiz-page-questions">';
            for (var pos = bounds.start; pos < bounds.end; pos++) {
                html += renderQuestionBlockHtml(pos);
            }
            html += '</div>';

            html += renderPagePillsHtml();

            html += '<div class="quiz-page-actions">';
            html += '<div class="quiz-page-actions-left">';
            if (page > 0) {
                html += '<button type="button" id="quiz-prev-btn" class="quiz-btn-outline">' +
                    '<svg class="quiz-btn-arrow quiz-btn-arrow-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>' +
                    ' Previous</button>';
            }
            html += '</div>';
            html += '<div class="quiz-page-actions-right">';
            if (page === totalPages - 1) {
                html += '<button type="button" id="quiz-submit-btn" class="quiz-submit-btn quiz-submit-btn-inline"' +
                    (isPageAnswered(page) ? '' : ' disabled') + '>Submit Quiz</button>';
            } else {
                html += '<button type="button" id="quiz-next-page-btn" class="quiz-submit-btn quiz-submit-btn-inline"' +
                    (isPageAnswered(page) ? '' : ' disabled') + '>Next Page</button>';
            }
            html += '</div>';
            html += '</div>'; // .quiz-page-actions

            html += '</div>'; // .quiz-box

            overlay.innerHTML = html;
            bindPageEvents();
        }

        function bindPageEvents() {
            var inputs = overlay.querySelectorAll('input[type="radio"], input[type="checkbox"]');
            for (var i = 0; i < inputs.length; i++) {
                inputs[i].addEventListener("change", onOptionChange);
            }

            var prevBtn = document.getElementById("quiz-prev-btn");
            if (prevBtn) {
                prevBtn.addEventListener("click", function () { page -= 1; renderPage(); });
            }

            advanceBtnRef = document.getElementById("quiz-next-page-btn");
            if (advanceBtnRef) {
                advanceBtnRef.addEventListener("click", function () {
                    page += 1;
                    maxVisitedPage = Math.max(maxVisitedPage, page);
                    renderPage();
                });
            }

            var submitBtn = document.getElementById("quiz-submit-btn");
            if (submitBtn) {
                advanceBtnRef = submitBtn;
                submitBtn.addEventListener("click", onFinish);
            }

            var pills = overlay.querySelectorAll(".quiz-page-pill[data-reachable='1']");
            for (var p = 0; p < pills.length; p++) {
                pills[p].addEventListener("click", function (evt) {
                    var target = parseInt(evt.currentTarget.getAttribute("data-page"), 10);
                    if (target === page) return;
                    page = target;
                    renderPage();
                });
            }
        }

        function renderQuestionBlockHtml(pos) {
            var q = questionAt(pos);
            var selected = answers[pos] || [];
            var isMulti = q.type === "multi";

            var html = '<div class="quiz-question" data-qindex="' + pos + '" data-qtype="' + (isMulti ? "multi" : "single") + '">';
            html += '<div class="quiz-question-meta">' +
                '<span class="quiz-question-number">Question ' + (pos + 1) + '</span>' +
                '<span class="quiz-question-hint">' + (isMulti ? "Select all that apply" : "Select one answer") + '</span>' +
                '</div>';
            html += '<p class="quiz-question-text">' + escapeHtml(q.question) + '</p>';

            html += '<div class="quiz-options">';
            (q.options || []).forEach(function (opt, oi) {
                var inputId = 'q' + pos + '_opt' + oi;
                var inputType = isMulti ? "checkbox" : "radio";
                var isSelected = selected.indexOf(oi) !== -1;

                html += '<label class="quiz-option' + (isMulti ? ' quiz-option-checkbox' : '') + (isSelected ? ' is-selected' : '') + '" for="' + inputId + '">' +
                    '<input type="' + inputType + '" id="' + inputId + '" name="quiz-q' + pos + (isMulti ? '-' + oi : '') + '" value="' + oi + '" class="quiz-option-input"' +
                    (isSelected ? ' checked' : '') + '>' +
                    '<span class="quiz-option-indicator"></span>' +
                    '<span class="quiz-option-text">' + escapeHtml(opt) + '</span>' +
                    '</label>';
            });
            html += '</div>'; // .quiz-options

            html += '</div>'; // .quiz-question
            return html;
        }

        function renderPagePillsHtml() {
            var html = '<div class="quiz-page-pills">';
            for (var p = 0; p < totalPages; p++) {
                var isCurrent = p === page;
                var isAnswered = isPageAnswered(p);
                var isReachable = p <= maxVisitedPage;

                var cls = "quiz-page-pill";
                if (isCurrent) cls += " quiz-page-pill-current";
                else if (isAnswered) cls += " quiz-page-pill-answered";
                if (!isReachable) cls += " quiz-page-pill-locked";

                html += '<span class="' + cls + '" data-page="' + p + '" data-reachable="' + (isReachable && !isCurrent ? "1" : "0") + '">' + (p + 1) + '</span>';
            }
            html += '</div>';
            return html;
        }

        function onOptionChange(evt) {
            var questionEl = evt.target.closest(".quiz-question");
            var pos = parseInt(questionEl.getAttribute("data-qindex"), 10);
            var qType = questionEl.getAttribute("data-qtype");
            var oi = parseInt(evt.target.value, 10);

            if (qType === "multi") {
                var selected = Array.isArray(answers[pos]) ? answers[pos].slice() : [];
                var idx = selected.indexOf(oi);
                if (evt.target.checked) {
                    if (idx === -1) selected.push(oi);
                } else if (idx !== -1) {
                    selected.splice(idx, 1);
                }
                answers[pos] = selected.length ? selected : null;
                evt.target.closest(".quiz-option").classList.toggle("is-selected", evt.target.checked);
            } else {
                answers[pos] = [oi];
                var group = questionEl.querySelectorAll(".quiz-option");
                for (var i = 0; i < group.length; i++) {
                    group[i].classList.remove("is-selected");
                }
                evt.target.closest(".quiz-option").classList.add("is-selected");
            }

            if (advanceBtnRef) advanceBtnRef.disabled = !isPageAnswered(page);
        }

        function onFinish() {
            var correctCount = 0;
            for (var pos = 0; pos < totalQuestions; pos++) {
                if (isQuestionCorrect(questionAt(pos), answers[pos] || [], questionOrder[pos])) {
                    correctCount += 1;
                }
            }

            var scoreFraction = correctCount / totalQuestions;
            var scorePercent = Math.round(scoreFraction * 100);
            var passed = scorePercent >= passPercentage;

            finalizeScorm(scoreFraction, passed);
            swapScreen(function () {
                renderResult(scorePercent, correctCount, passed);
            });
        }

        function hashCandidate(q_index, q_text, indexes) {
            var sorted = indexes.slice().sort(function (a, b) { return a - b; });
            return sha256Hex(quizSalt + ":" + q_index + ":" + (q_text || "") + ":" + sorted.join(","));
        }

        // The correct answer is never present in the shipped quiz data —
        // only a salted hash (correct_hash). Grading (isQuestionCorrect)
        // never needs to know the answer itself: it just hashes the
        // learner's selection and compares. The post-submit review screen
        // DOES need to know which option(s) were correct, so — only after
        // the learner has already submitted — resolveCorrectIndexes()
        // hashes every candidate option (every subset, for multi-select)
        // and keeps whichever one matches correct_hash. This never runs
        // before submission and the result is cached per question.
        var correctIndexCache = {};

        function resolveCorrectIndexes(q, q_index) {
            if (correctIndexCache[q_index]) return correctIndexCache[q_index];

            if (!q.correct_hash) {
                var legacy = getCorrectIndexes(q);
                correctIndexCache[q_index] = legacy;
                return legacy;
            }

            var n = (q.options || []).length;
            var found = [];
            if (n > 0 && n <= 20) {
                if (q.type === "multi") {
                    for (var mask = 1; mask < (1 << n) && !found.length; mask++) {
                        var candidate = [];
                        for (var bit = 0; bit < n; bit++) {
                            if (mask & (1 << bit)) candidate.push(bit);
                        }
                        if (hashCandidate(q_index, q.question, candidate) === q.correct_hash) {
                            found = candidate;
                        }
                    }
                } else {
                    for (var oi = 0; oi < n && !found.length; oi++) {
                        if (hashCandidate(q_index, q.question, [oi]) === q.correct_hash) {
                            found = [oi];
                        }
                    }
                }
            }

            correctIndexCache[q_index] = found;
            return found;
        }

        function getCorrectIndexes(q) {
            if (Array.isArray(q.correct)) return q.correct;
            if (typeof q.correct_index === "number") return [q.correct_index];
            return [];
        }

        function isQuestionCorrect(q, answer, q_index) {
            var selected = (Array.isArray(answer) ? answer : []).slice().sort(function (a, b) { return a - b; });
            if (!selected.length) return false;

            if (q.correct_hash) {
                return hashCandidate(q_index, q.question, selected) === q.correct_hash;
            }

            var correctSet = getCorrectIndexes(q).slice().sort(function (a, b) { return a - b; });
            return (
                correctSet.length > 0 &&
                selected.length === correctSet.length &&
                selected.every(function (val, idx) { return val === correctSet[idx]; })
            );
        }

        /* ====================================================================
           SCREEN 3 — Result
        ==================================================================== */
        function renderResult(scorePercent, correctCount, passed) {
            var iconSvg = passed
                ? '<svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                : '<svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

            var defaultPassMessage = "Great job! Your completion has been recorded.";
            var defaultFailMessage = "Your score has been recorded.";
            var resultMessage = passed
                ? (typeof window.QUIZ_PASS_MESSAGE === "string" && window.QUIZ_PASS_MESSAGE.trim() ? window.QUIZ_PASS_MESSAGE : defaultPassMessage)
                : (typeof window.QUIZ_FAIL_MESSAGE === "string" && window.QUIZ_FAIL_MESSAGE.trim() ? window.QUIZ_FAIL_MESSAGE : defaultFailMessage);

            var html = '<div class="quiz-box quiz-result-box qz-anim-pop">' +
                '<div class="quiz-result-icon-wrap ' + (passed ? "is-pass" : "is-fail") + '">' + iconSvg + '</div>' +
                '<h2 class="quiz-title">' + (passed ? "You Passed!" : "You Did Not Pass") + '</h2>' +
                '<p class="quiz-score-detail">Score: ' + correctCount + '/' + totalQuestions + ' (' + scorePercent + '%) \u2014 Passing score: ' + passPercentage + '%</p>' +
                '<p class="quiz-result-note">' + escapeHtml(resultMessage) + '</p>' +
                '</div>';

            if (showAnswers) {
                html += renderReviewHtml();
            }

            overlay.innerHTML = html;
        }

        /* ====================================================================
           ANSWER REVIEW — only rendered when QUIZ_SHOW_ANSWERS is true. The
           correct option(s) are resolved from correct_hash right here, in
           the browser, after the learner has already submitted — they are
           never shipped in plain form anywhere in the package.
        ==================================================================== */
        function renderReviewHtml() {
            var html = '<div class="quiz-box quiz-review qz-anim-pop">';
            html += '<h3 class="quiz-review-title">Correct Answers</h3>';

            for (var pos = 0; pos < totalQuestions; pos++) {
                var q = questionAt(pos);
                var correctSet = resolveCorrectIndexes(q, questionOrder[pos]).slice().sort(function (a, b) { return a - b; });
                if (!correctSet.length) continue; // nothing to reveal for this question

                var selected = answers[pos] || [];
                var wasCorrect = isQuestionCorrect(q, selected, questionOrder[pos]);

                html += '<div class="quiz-review-question">';
                html += '<p class="quiz-review-question-text">Question ' + (pos + 1) + '. ' + escapeHtml(q.question) + '</p>';
                html += '<div class="quiz-review-options">';

                (q.options || []).forEach(function (opt, oi) {
                    var isCorrectOpt = correctSet.indexOf(oi) !== -1;
                    var isSelectedOpt = selected.indexOf(oi) !== -1;
                    var cls = "quiz-review-option";
                    var icon = '<span class="quiz-review-option-icon"></span>';

                    if (isCorrectOpt) {
                        cls += " is-correct";
                        icon = '<span class="quiz-review-option-icon"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></span>';
                    } else if (isSelectedOpt) {
                        cls += " is-incorrect";
                        icon = '<span class="quiz-review-option-icon"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></span>';
                    }

                    html += '<div class="' + cls + '">' + icon + '<span class="quiz-review-option-text">' + escapeHtml(opt) + '</span></div>';
                });

                html += '</div>'; // .quiz-review-options

                if (!wasCorrect) {
                    html += '<p class="quiz-review-note">Not quite \u2014 the correct answer' +
                        (correctSet.length > 1 ? "s are" : " is") + ' highlighted above.</p>';
                }

                html += '</div>'; // .quiz-review-question
            }

            html += '</div>'; // .quiz-review
            return html;
        }

        function finalizeScorm(scoreFraction, passed) {
            if (typeof SCORM === "undefined") return;

            var scorePercent = Math.round(scoreFraction * 100);
            var cfg = (typeof getQuizCompletionConfig === "function") ? getQuizCompletionConfig() : {
                trigger: (typeof window.QUIZ_COMPLETION_TRIGGER === "string" && window.QUIZ_COMPLETION_TRIGGER) || "result",
                markerEnabled: !!(typeof window.HAS_COMPLETION_MARKER !== "undefined" && window.HAS_COMPLETION_MARKER)
            };

            SCORM.setScore(scorePercent);

            // Marker and "attempt" modes both mean: report completion only,
            // never passed/failed. A completion marker already sent
            // "completed" earlier, so leave status alone here entirely —
            // sending it again would be redundant, and in SCORM 1.2 there's
            // only one status field, so never overwrite it with a result
            // the configuration says shouldn't be reported at all.
            if (cfg.markerEnabled) {
                // no-op: status already reported by the completion marker.
            } else if (cfg.trigger === "attempt") {
                SCORM.complete(undefined, false);
            } else {
                // result = the quiz result controls the completion/result.
                SCORM.complete(passed, false);
            }

            SCORM.commit();
            window.complete = true;
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;");
        }
    }
}());