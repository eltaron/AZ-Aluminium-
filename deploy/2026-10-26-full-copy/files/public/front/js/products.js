function filterCatalog(category, btn) {
  document.querySelectorAll(".products-panel").forEach((panel) => {
    panel.classList.remove("active-panel");
  });

  document.querySelectorAll(".switch-btn").forEach((b) => {
    b.classList.remove("active");
  });

  const targetPanel = document.getElementById(category + "-panel");
  targetPanel.classList.add("active-panel");
  btn.classList.add("active");

  const elements = targetPanel.querySelectorAll(".reveal");
  elements.forEach((el) => el.classList.add("active"));
}

function swapImage(element, imgSrc) {
  const mainImg = document.getElementById("mainProductImg");
  mainImg.style.opacity = "0";

  setTimeout(() => {
    mainImg.src = imgSrc;
    mainImg.style.opacity = "1";
  }, 200);

  const thumbs = document.querySelectorAll(".product-thumb");
  thumbs.forEach((t) => t.classList.remove("active"));
  element.classList.add("active");
}

function pickColor(el) {
  const dots = document.querySelectorAll(".color-dot");
  dots.forEach((dot) => dot.classList.remove("selected"));
  el.classList.add("selected");
}

(function () {
  const CLONE_ATTR = "data-carousel-clone";
  const SMOOTH = 520;

  function slideDistance(slider, card) {
    const styles = window.getComputedStyle(slider);
    const gap = parseFloat(styles.columnGap || styles.gap || "0") || 0;
    return card.getBoundingClientRect().width + gap;
  }

  function scrollToOffset(slider, offset, behavior) {
    const isRtl = window.getComputedStyle(slider).direction === "rtl";
    slider.scrollTo({
      left: isRtl ? -offset : offset,
      behavior: behavior || "auto",
    });
  }

  function initCarousel(slider) {
    if (slider.dataset.carouselReady === "1") {
      return window.azCarousel;
    }

    const bar =
      document.getElementById("proj-p-bar") ||
      (slider.closest("section") || document).querySelector("#proj-p-bar");

    slider
      .querySelectorAll("[" + CLONE_ATTR + "]")
      .forEach((node) => node.remove());

    const cards = Array.from(slider.children).filter(
      (node) => !node.hasAttribute(CLONE_ATTR)
    );

    if (cards.length === 0) {
      return null;
    }

    const total = cards.length;
    const autoplay = slider.dataset.autoplay === "true";
    const interval = Math.max(1500, parseInt(slider.dataset.interval, 10) || 4500);
    const reduceMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)"
    ).matches;

    let index = 0;
    let timer = null;
    let lastDirection = "next";

    if (total === 1) {
      slider.classList.add("projects-slider--rotating");
      cards[0].classList.add("project-card-v3--rotating");

      const renderBar = (direction) => {
        if (!bar) return;
        bar.style.transition = "none";
        bar.style.width = "100%";
        void bar.offsetWidth;
        bar.style.transition = `transform ${interval}ms linear`;
        bar.style.transform = direction === "prev" ? "translateX(-100%)" : "translateX(0)";
      };

      const flip = (direction) => {
        lastDirection = direction;
        const card = cards[0];

        card.classList.remove("is-flipping-forward", "is-flipping-back");
        void card.offsetWidth;
        card.classList.add(
          direction === "prev" ? "is-flipping-back" : "is-flipping-forward"
        );

        renderBar(direction);
      };

      const start = () => {
        if (!autoplay || reduceMotion) return;
        stop();
        timer = window.setInterval(() => flip(lastDirection), interval);
      };

      const stop = () => {
        if (timer) {
          window.clearInterval(timer);
          timer = null;
        }
      };

      document
        .querySelectorAll("[data-carousel-next]")
        .forEach((btn) => btn.addEventListener("click", () => flip("next")));
      document
        .querySelectorAll("[data-carousel-prev]")
        .forEach((btn) => btn.addEventListener("click", () => flip("prev")));

      slider.addEventListener("mouseenter", stop);
      slider.addEventListener("mouseleave", start);
      document.addEventListener("visibilitychange", () => {
        document.hidden ? stop() : start();
      });

      renderBar("next");
      flip("next");
      start();

      slider.dataset.carouselReady = "1";

      return {
        next: () => flip("next"),
        prev: () => flip("prev"),
        count: total,
      };
    }

    const headClone = cards[total - 1].cloneNode(true);
    headClone.setAttribute(CLONE_ATTR, "head");
    const tailClone = cards[0].cloneNode(true);
    tailClone.setAttribute(CLONE_ATTR, "tail");
    cards[0].before(headClone);
    cards[total - 1].after(tailClone);

    let jumpTimer = null;

    const step = () => slideDistance(slider, cards[0]);
    const offsetFor = (i) => (i + 1) * step();

    const renderBar = () => {
      if (!bar) return;
      const pct = (index / (total - 1)) * 100;
      bar.style.transition = "width 300ms ease";
      bar.style.width = Math.min(100, Math.max(6, pct)) + "%";
    };

    const goTo = (target, behavior) => {
      index = target;
      scrollToOffset(slider, offsetFor(target), behavior);
      renderBar();
    };

    const settle = (target) => {
      jumpTimer = window.setTimeout(() => {
        goTo(target, "auto");
        jumpTimer = null;
      }, reduceMotion ? 0 : SMOOTH + 40);
    };

    const next = (behavior) => {
      lastDirection = "next";
      if (index === total - 1) {
        settle(0);
        scrollToOffset(slider, offsetFor(total), behavior || "smooth");
        return;
      }
      goTo(index + 1, behavior || "smooth");
    };

    const prev = (behavior) => {
      lastDirection = "prev";
      if (index === 0) {
        // Animate onto the head clone (offset 0) so the wrap reads as a normal
        // backward step, then silently settle onto the last real card.
        index = total - 1;
        renderBar();
        scrollToOffset(slider, 0, behavior || "smooth");
        settle(total - 1);
        return;
      }
      goTo(index - 1, behavior || "smooth");
    };

    const start = () => {
      if (!autoplay || reduceMotion) return;
      stop();
      timer = window.setInterval(() => (lastDirection === "prev" ? prev() : next()), interval);
    };

    const stop = () => {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    document
      .querySelectorAll("[data-carousel-next]")
      .forEach((btn) => btn.addEventListener("click", () => next()));
    document
      .querySelectorAll("[data-carousel-prev]")
      .forEach((btn) => btn.addEventListener("click", () => prev()));

    slider.addEventListener("mouseenter", stop);
    slider.addEventListener("mouseleave", start);
    document.addEventListener("visibilitychange", () => {
      document.hidden ? stop() : start();
    });

    let resizeTimer = null;
    window.addEventListener("resize", () => {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(() => goTo(index, "auto"), 200);
    });

    goTo(0, "auto");
    start();

    slider.dataset.carouselReady = "1";

    return { next, prev, count: total };
  }

  function boot() {
    const slider = document.getElementById("projectsSlider");

    if (!slider) {
      window.azCarousel = null;
      return;
    }

    window.azCarousel = initCarousel(slider);
  }

  function scrollProjects(distance) {
    const slider = document.getElementById("projectsSlider");

    if (!slider) return;

    slider.scrollBy({ left: distance, behavior: "smooth" });
  }

  function slideProjects(direction) {
    if (!window.azCarousel) return;

    if (direction === "next") {
      window.azCarousel.next();
    } else {
      window.azCarousel.prev();
    }
  }

  window.azCarouselScroll = scrollProjects;
  window.azCarouselSlide = slideProjects;

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();