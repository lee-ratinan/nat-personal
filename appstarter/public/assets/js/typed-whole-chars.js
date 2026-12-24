// Typed.js moves one UTF-16 unit at a time, but a Shavian letter (or an emoji) is two units,
// so it would draw half a letter as "?". Step over both halves together. Load right after typed.umd.js.
(() => {
    const {keepTyping, backspace} = Typed.prototype;
    const splitsPair = (text, pos) => /[\uD800-\uDBFF]/.test(text.charAt(pos - 1)) && /[\uDC00-\uDFFF]/.test(text.charAt(pos));

    Typed.prototype.keepTyping = function (text, pos, step) {
        keepTyping.call(this, text, pos, splitsPair(text, pos + step) ? step + 1 : step);
    };
    Typed.prototype.backspace = function (text, pos) {
        backspace.call(this, text, splitsPair(text, pos) ? pos - 1 : pos);
    };
})();