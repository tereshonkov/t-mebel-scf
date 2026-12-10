/**
 * Стрелки слайдера "Полезные статьи": листают на ширину видимой части.
 * Стрелка прячется, когда листать в её сторону некуда (и обе, если статей 3 или меньше).
 */
document.querySelectorAll(".ar-slider").forEach(function (slider) {
  var track = slider.querySelector(".ar-related--slider");
  var prev = slider.querySelector(".ar-slider__arrow--prev");
  var next = slider.querySelector(".ar-slider__arrow--next");
  if (!track || !prev || !next) {
    return;
  }

  function update() {
    var max = track.scrollWidth - track.clientWidth - 2;
    prev.disabled = track.scrollLeft <= 2;
    next.disabled = track.scrollLeft >= max;
  }

  prev.addEventListener("click", function () {
    track.scrollBy({ left: -track.clientWidth });
  });
  next.addEventListener("click", function () {
    track.scrollBy({ left: track.clientWidth });
  });

  track.addEventListener("scroll", update, { passive: true });
  window.addEventListener("resize", update);
  update();
});
