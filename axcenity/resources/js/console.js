// SPDX-License-Identifier: AGPL-3.0-only
// The server console in the Hub's type: JetBrains Mono (unless the user picked
// another console font in their profile), a roomier line height, and a clear
// background so the glass panel behind it shows through.
//
// Pelican's console page builds its xterm.js Terminal inline from
// window.Xterm (set by its console bundle), with fixed options. Rather than
// copy that whole page, this wraps the Terminal class as the bundle publishes
// it and adjusts only those three options; everything else is untouched.
(function () {
  var LINE_HEIGHT = 1.4;
  var FONT = '"JetBrains Mono", monospace';

  function wrap(xterm) {
    if (!xterm || !xterm.Terminal || xterm.Terminal.axWrapped) return xterm;
    var Base = xterm.Terminal;
    var Wrapped = class extends Base {
      constructor(options) {
        var o = Object.assign({}, options || {});
        o.lineHeight = LINE_HEIGHT;
        // The profile's default is "monospace"; a font the user chose is kept.
        if (!o.fontFamily || /^\s*monospace\s*,/.test(o.fontFamily) || o.fontFamily.trim() === "monospace") o.fontFamily = FONT;
        o.theme = Object.assign({}, o.theme || {}, { background: "rgba(0, 0, 0, 0)" });
        o.allowTransparency = true;
        super(o);
      }
    };
    Wrapped.axWrapped = true;
    return Object.assign({}, xterm, { Terminal: Wrapped });
  }

  var current = window.Xterm ? wrap(window.Xterm) : undefined;
  try {
    Object.defineProperty(window, "Xterm", {
      configurable: true,
      get: function () { return current; },
      set: function (value) { current = wrap(value); },
    });
  } catch (error) {
    // If the property can't be trapped, the console keeps Pelican's own options.
  }

  // The console measures its cells when it opens, so have the font ready first.
  if (document.fonts && document.fonts.load) document.fonts.load('13px "JetBrains Mono"');
})();
