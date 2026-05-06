/**
 * ======================================================================
 * JQUERY THROTTLE AND DEBOUNCE
 * ======================================================================
 * Throttle function to prevent excess calls
 *
 * GitHub: https://github.com/mekwall/jquery-throttle
 * ======================================================================
 *
 * Throttle(), Debounce()
 *
 * @param callback      - The callback function to execute
 * @param timeout       - The callback time interval (milliseconds)
 * @param delayed
 * @param trailing      - Run callback function on event (e.g. resize) completion
 * @returns {Function}  - Return callback function
 *
 * ======================================================================
 */
(function(window) {
    var $ = window.jQuery || window.me || (window.me = {}),
        throttle = function(fn, timeout, callback, delayed, trailing, debounce) {
            timeout || (timeout = 100);
            var timer = false,
                lastCall = false,
                hasCallback = (typeof callback === "function"),
                startTimer = function(wrapper, args) {
                    timer = setTimeout(function(){
                        timer = false;
                        if (delayed || trailing) {
                            fn.apply(wrapper, args);
                            if (trailing) { lastCall = +new Date(); }
                        }
                        if (hasCallback) { callback.apply(wrapper, args); }
                    }, timeout);
                },
                wrapper = function(){
                    if (timer && !debounce) { return; }
                    if (!timer && !delayed) {
                        if (!trailing || (+new Date()-lastCall) > timeout) {
                            fn.apply(this, arguments);
                            if (trailing) { lastCall = +new Date(); }
                        }
                    }
                    if (debounce || !trailing) { clearTimeout(timer); }
                    startTimer(this, arguments);
                }
            if ($.guid) { wrapper.guid = fn.guid = fn.guid || $.guid++; }
            return wrapper;
        };

    $.throttle = throttle;

    $.debounce = function(fn, timeout, callback, delayed, trailing) {
        return throttle(fn, timeout, callback, delayed, trailing, true);
    };
})(this);