// ===============================
// UNIVERSAL SCORM WRAPPER (1.2 + 2004)
// ===============================

var SCORM = (function () {

    "use strict";

    var _api        = null;
    var _version    = null;   // "1.2" | "2004"
    var _connected  = false;
    var _startTime  = null;
    var _heartbeat  = null;

    // ─── API DISCOVERY ───────────────────────────────────────────────────────

    function _findAPI(win) {
        var depth = 0;
        while (win && depth < 10) {
            if (win.API_1484_11) { _version = "2004"; return win.API_1484_11; }
            if (win.API)         { _version = "1.2";  return win.API; }
            if (win.parent && win.parent !== win) {
                win = win.parent;
            } else {
                break;
            }
            depth++;
        }
        return null;
    }

    function _getAPI() {
        if (_api) return _api;
        _api = _findAPI(window);
        if (!_api && window.opener) {
            try { _api = _findAPI(window.opener); } catch (e) {}
        }
        return _api;
    }

    // ─── LOW-LEVEL CALLS ─────────────────────────────────────────────────────

    function _call(fn2004, fn12, arg) {
        var api = _getAPI();
        if (!api) return null;
        return _version === "2004" ? api[fn2004](arg) : api[fn12](arg);
    }

    function _getValue(key) {
        if (!_connected) return null;
        var api = _getAPI();
        if (!api) return null;
        return _version === "2004"
            ? api.GetValue(key)
            : api.LMSGetValue(key);
    }

    function _setValue(key, val) {
        if (!_connected) return;
        var api = _getAPI();
        if (!api) return;
        _version === "2004"
            ? api.SetValue(key, val)
            : api.LMSSetValue(key, val);
    }

    function _commit() {
        if (!_connected) return;
        _call("Commit", "LMSCommit", "");
    }

    // ─── TIME ────────────────────────────────────────────────────────────────

    function _formatTime(ms) {
        var total = Math.floor(ms / 1000);
        var h = Math.floor(total / 3600);
        var m = Math.floor((total % 3600) / 60);
        var s = total % 60;

        if (_version === "2004") {
            return "PT" +
                (h > 0 ? h + "H" : "") +
                (m > 0 ? m + "M" : "") +
                s + "S";
        }
        return (
            String(h).padStart(2, "0") + ":" +
            String(m).padStart(2, "0") + ":" +
            String(s).padStart(2, "0")
        );
    }

    function _updateTime() {
        if (!_connected || !_startTime) return;
        var timeStr = _formatTime(Date.now() - _startTime);
        if (_version === "2004") {
            _setValue("cmi.session_time", timeStr);
        } else {
            _setValue("cmi.core.session_time", timeStr);
        }
        _commit();
    }

    // ─── PUBLIC API ──────────────────────────────────────────────────────────

    function init() {
        var api = _getAPI();
        if (!api) {
            console.warn("SCORM: API not found.");
            return false;
        }

        var result = _version === "2004"
            ? api.Initialize("")
            : api.LMSInitialize("");

        if (result !== "true" && result !== true) {
            console.warn("SCORM: Initialization failed.");
            return false;
        }

        _connected = true;
        _startTime = Date.now();

        // Heartbeat every 10 s
        _heartbeat = setInterval(_updateTime, 10000);

        // Tell LMS we will suspend on exit (2004)
        if (_version === "2004") {
            api.SetValue("cmi.exit", "suspend");
        }

        // Ensure lesson has a valid status
        var status = getStatus();
        var needsInit = !status ||
            status === "" ||
            status === "not attempted" ||
            status === "unknown";

        if (needsInit) {
            setStatus("incomplete");
            _commit();
        }

        return true;
    }

    function get(key) {
        return _getValue(key);
    }

    function set(key, val) {
        _setValue(key, val);
    }

    function commit() {
        _commit();
    }

    // ─── STATUS ──────────────────────────────────────────────────────────────

    function getStatus() {
        return _version === "2004"
            ? _getValue("cmi.completion_status")
            : _getValue("cmi.core.lesson_status");
    }

    function setStatus(val) {
        if (_version === "2004") {
            _setValue("cmi.completion_status", val);
        } else {
            _setValue("cmi.core.lesson_status", val);
        }
    }

    // ─── SCORE ───────────────────────────────────────────────────────────────

    function setScore(raw) {
        raw = Math.max(0, Math.min(100, Math.round(raw)));

        if (_version === "2004") {
            _setValue("cmi.score.raw",    raw);
            _setValue("cmi.score.min",    "0");
            _setValue("cmi.score.max",    "100");
            _setValue("cmi.score.scaled", (raw / 100).toFixed(4));
            // NOTE: success_status (pass/fail) is intentionally NOT set here.
            // Setting it from a hardcoded threshold caused the LMS to record
            // "passed" using an 80% cutoff regardless of the course's actual
            // configured passing score. Pass/fail must only ever be set by
            // complete(success), using the real evaluation (e.g. the quiz's
            // own configured passing percentage).
        } else {
            _setValue("cmi.core.score.raw", raw);
            _setValue("cmi.core.score.min", "0");
            _setValue("cmi.core.score.max", "100");
        }
        _commit();
    }

    // ─── SUSPEND DATA ────────────────────────────────────────────────────────

    function getSuspendData() {
        var raw = _getValue("cmi.suspend_data");
        if (!raw || raw === "") return {};
        try { return JSON.parse(raw); } catch (e) { return {}; }
    }

    function setSuspendData(obj) {
        try {
            _setValue("cmi.suspend_data", JSON.stringify(obj));
            _commit();
        } catch (e) {
            console.warn("SCORM: setSuspendData failed", e);
        }
    }

    // ─── LOCATION ────────────────────────────────────────────────────────────

    function getLocation() {
        return _version === "2004"
            ? _getValue("cmi.location")
            : _getValue("cmi.core.lesson_location");
    }

    function setLocation(val) {
        if (_version === "2004") {
            _setValue("cmi.location", String(val));
        } else {
            _setValue("cmi.core.lesson_location", String(val));
        }
    }

    // ─── QUIZ ATTEMPT ────────────────────────────────────────────────────────
    // Marks course completion at quiz opening without assigning pass/fail.
    function markAttempted() {
        if (!_connected) return;

        if (_version === "2004") {
            _setValue("cmi.completion_status", "completed");
        } else {
            var current = _getValue("cmi.core.lesson_status");
            if (current !== "passed" && current !== "failed") {
                _setValue("cmi.core.lesson_status", "completed");
            }
        }

        _commit();
    }

    // ─── COMPLETE ────────────────────────────────────────────────────────────

    // NOTE: `success` intentionally has NO default value here. A default
    // of `true` would silently turn `complete(undefined, ...)` (used by
    // "attempt"/marker completion — "report completed, no pass/fail yet")
    // into `complete(true, ...)`, because JS applies parameter defaults
    // whenever the argument is `undefined`, not only when it's omitted.
    // That previously caused "attempt" mode to always report "passed"
    // regardless of the real quiz result. Callers that want the legacy
    // "completed + passed" behavior must now pass `true` explicitly.
    function complete(success, preserveCompletion = false) {
        if (!_connected) return;

        // SCORM 2004 keeps completion and success as separate dimensions.
        if (_version === "2004") {
            if (!preserveCompletion) {
                _setValue("cmi.completion_status", "completed");
            }
            if (success === true) {
                _setValue("cmi.success_status", "passed");
            } else if (success === false) {
                _setValue("cmi.success_status", "failed");
            }
            _setValue("cmi.exit", "normal");
        }
        // SCORM 1.2 has ONE status field, so a real result (passed/failed)
        // must always be written here regardless of preserveCompletion —
        // that flag only ever means "a completion marker already reported
        // 'completed', don't resend the same value again"; it must never
        // suppress the actual graded result, or the LMS would be left
        // sitting on "completed" forever with no pass/fail ever recorded.
        else if (success === true) {
            _setValue("cmi.core.lesson_status", "passed");
        } else if (success === false) {
            _setValue("cmi.core.lesson_status", "failed");
        } else if (!preserveCompletion) {
            _setValue("cmi.core.lesson_status", "completed");
        }

        _commit();
    }

    // ─── FINISH ──────────────────────────────────────────────────────────────

    function finish() {
        if (!_connected) return;

        clearInterval(_heartbeat);
        _updateTime();
        _commit();

        if (_version === "2004") {
            _getAPI().Terminate("");
        } else {
            _getAPI().LMSFinish("");
        }

        _connected = false;
    }

    // ─── EXPORTS ─────────────────────────────────────────────────────────────

    return {
        init           : init,
        get            : get,
        set            : set,
        commit         : commit,
        getStatus      : getStatus,
        setStatus      : setStatus,
        setScore       : setScore,
        getSuspendData : getSuspendData,
        setSuspendData : setSuspendData,
        getLocation    : getLocation,
        setLocation    : setLocation,
        markAttempted  : markAttempted,
        complete       : complete,
        finish         : finish
    };

}());