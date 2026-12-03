// SPDX-License-Identifier: AGPL-3.0-only
// The Hub's ambient glow (Axcenity-Hub static/js/ambient.js), fitted to the panel:
// one fixed layer behind the viewport rather than one down a long page, so it
// never needs refilling as pages grow, and it survives the panel's SPA
// navigation (Livewire swaps the body, so it's put back after each one).
// Every load rolls a new arrangement; the CSS animates transforms only.
(function () {
  var BAND = 650;
  var COLOURS = ["var(--drop-a)", "var(--drop-b)", "var(--drop-c)"];

  function between(min, max) { return min + Math.random() * (max - min); }
  function whole(min, max) { return Math.round(between(min, max)); }
  function pick(list) { return list[Math.floor(Math.random() * list.length)]; }
  function signed(min, max) { return (Math.random() < 0.5 ? -1 : 1) * between(min, max); }

  function shape() {
    var a = whole(30, 70), b = whole(30, 70), c = whole(30, 70), d = whole(30, 70);
    return a + "% " + (100 - a) + "% " + b + "% " + (100 - b) + "% / " + c + "% " + d + "% " + (100 - d) + "% " + (100 - c) + "%";
  }

  function layer(className) {
    var element = document.createElement("i");
    element.className = className;
    return element;
  }

  function drop(top, width) {
    var size = whole(620, Math.max(720, Math.min(1300, width * 0.8)));
    var from = pick(COLOURS);
    var to = pick(COLOURS.filter(function (colour) { return colour !== from; }));
    var drift = whole(18, 34);
    var squash = between(1.1, 1.24);
    var stretch = between(1.1, 1.22);
    var outer = document.createElement("span");
    outer.className = "ambient-blob";
    var style = outer.style;
    style.setProperty("--top", Math.round(top) + "px");
    style.setProperty("--left", between(-5, 105) + "%");
    style.setProperty("--size", size + "px");
    style.setProperty("--aspect", between(0.7, 1.15).toFixed(2));
    style.setProperty("--shape", shape());
    style.setProperty("--from", from);
    style.setProperty("--to", to);
    style.setProperty("--hx", whole(30, 70) + "%");
    style.setProperty("--hy", whole(25, 60) + "%");
    style.setProperty("--alpha", between(0.45, 0.85).toFixed(2));
    style.setProperty("--blur", whole(30, 52) + "px");
    style.setProperty("--drift", drift + "s");
    style.setProperty("--wobble", between(5, 9).toFixed(1) + "s");
    style.setProperty("--delay", -between(0, drift).toFixed(1) + "s");
    for (var i = 1; i <= 3; i += 1) {
      style.setProperty("--x" + i, Math.round(signed(20, Math.min(110, width * 0.07))) + "px");
      style.setProperty("--y" + i, Math.round(signed(180, 480)) + "px");
    }
    style.setProperty("--tall", stretch.toFixed(3));
    style.setProperty("--thin", (2 - stretch).toFixed(3));
    style.setProperty("--squat", (1 - (stretch - 1) / 2).toFixed(3));
    style.setProperty("--flat", (1 + (stretch - 1) / 2).toFixed(3));
    style.setProperty("--spin", Math.round(signed(10, 40)) + "deg");
    style.setProperty("--wa", squash.toFixed(3));
    style.setProperty("--wb", (2 - squash).toFixed(3));
    style.setProperty("--wc", (1 + (squash - 1) / 2).toFixed(3));
    style.setProperty("--wd", (1 - (squash - 1) / 2).toFixed(3));
    outer.appendChild(layer("ambient-shell"));
    outer.appendChild(layer("ambient-shell"));
    outer.appendChild(layer("ambient-drop"));
    return outer;
  }

  var saved = null; // the same drops across SPA navigation, so they don't jump

  function build() {
    var element = document.createElement("div");
    element.className = "ax-ambient";
    element.setAttribute("aria-hidden", "true");
    var width = window.innerWidth || 1200;
    var height = Math.max(window.innerHeight || 800, BAND);
    // At least three drops, about one per band of the viewport, more on wide screens.
    var count = Math.max(3, Math.round(height / BAND) + (width > 1400 ? 2 : 1));
    for (var i = 0; i < count; i += 1) {
      element.appendChild(drop(between(0, height), width));
    }
    return element;
  }

  function mount() {
    if (!document.body || document.querySelector(".ax-ambient")) return;
    if (!saved) saved = build();
    document.body.insertBefore(saved, document.body.firstChild);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", mount);
  else mount();
  document.addEventListener("livewire:navigated", mount);
})();
