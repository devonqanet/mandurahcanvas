/* =========================================================
   Mandurah Canvas — Main Script
   ========================================================= */

$(function () {

  var DESKTOP = 992; // the full menu shows from this width up (Bootstrap lg)

  /* ---------- Hero slider ---------- */
  $(".hero-slider").slick({
    fade: true,
    autoplay: true,
    autoplaySpeed: 6000,
    speed: 900,
    dots: true,
    arrows: true,
    pauseOnHover: false,
    cssEase: "ease-in-out"
  });

  /* ---------- Gallery slider (home page) ---------- */
  $(".gallery-slider").slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    arrows: false,
    dots: true,
    centerMode: true,
    centerPadding: "80px",
    responsive: [
      { breakpoint: 1400, settings: { slidesToShow: 3 } },
      { breakpoint: 992, settings: { slidesToShow: 2, centerPadding: "50px" } },
      { breakpoint: 576, settings: { slidesToShow: 1, centerPadding: "40px" } }
    ]
  });

  /* ---------- Service pages: main photo slider + thumbnails ---------- */
  $(".service-slider-main").slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: true,
    arrows: true,
    autoplay: true,
    autoplaySpeed: 4500,
    asNavFor: ".service-slider-thumbs"
  });

  $(".service-slider-thumbs").slick({
    slidesToShow: 5,
    slidesToScroll: 1,
    asNavFor: ".service-slider-main",
    focusOnSelect: true,
    arrows: false,
    responsive: [
      { breakpoint: 576, settings: { slidesToShow: 4 } }
    ]
  });

  /* ---------- Before & after comparison (service pages) ---------- */
  // Slick swiping is off so dragging the comparison handle doesn't change slides
  $(".ba-slider").slick({
    slidesToShow: 2,
    slidesToScroll: 1,
    arrows: true,
    dots: true,
    swipe: false,
    draggable: false,
    touchMove: false,
    responsive: [
      { breakpoint: 992, settings: { slidesToShow: 1 } }
    ]
  });

  $(document).on("input change", ".ba-range", function () {
    this.parentNode.style.setProperty("--pos", this.value + "%");
  });

  /* ---------- Sticky header shadow + back to top ---------- */
  var $sticky = $("#siteHeader");
  var $backToTop = $("#backToTop");

  function onScroll() {
    var y = $(window).scrollTop();
    $sticky.toggleClass("scrolled", y > 60);
    $backToTop.toggleClass("show", y > 500);
  }

  $(window).on("scroll", onScroll);
  onScroll();

  $(".js-top").on("click", function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /* ---------- Mobile off-canvas menu (slides in from the left) ---------- */
  var $body = $("body");
  var $navToggle = $("#navToggle");

  function setNav(open) {
    $body.toggleClass("nav-open", open);
    $navToggle.attr("aria-expanded", open ? "true" : "false");
  }

  $navToggle.on("click", function () { setNav(!$body.hasClass("nav-open")); });
  $("#navClose, #navOverlay").on("click", function () { setNav(false); });
  $(".navbar-collapse a:not([data-bs-toggle])").on("click", function () { setNav(false); });

  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $body.hasClass("nav-open")) setNav(false);
  });

  $(window).on("resize", function () {
    if (window.innerWidth >= DESKTOP && $body.hasClass("nav-open")) setNav(false);
  });

  /* ---------- Scroll reveal ---------- */
  $(".section-title, .feature-box, .service-card, .about-media, .award-card, .contact-box, .post-card, .sidebar-widget, .quote-form, .img-stack, .why-card")
    .addClass("reveal");

  if ("IntersectionObserver" in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    $(".reveal").each(function () { revealObserver.observe(this); });
  } else {
    $(".reveal").addClass("visible");
  }

  /* ---------- Gallery filter (gallery page) ---------- */
  $(".filter-btn").on("click", function () {
    var filter = $(this).data("filter");
    $(".filter-btn").removeClass("active");
    $(this).addClass("active");
    $(".gallery-grid .grid-item").each(function () {
      var show = filter === "all" || $(this).data("category") === filter;
      $(this).toggleClass("is-hidden", !show);
    });
  });

  /* ---------- Lightbox (works for every .gallery-item on the page) ---------- */
  var $lightbox = $("#lightbox");
  var $lbImg = $lightbox.find("img");
  var $lbCaption = $lightbox.find("figcaption");
  var $items = $();
  var current = 0;

  function lightboxItems($clicked) {
    // slick clones slides for infinite looping, so skip the clones; also skip photos hidden by the filter
    return $clicked.closest("[data-gallery]").find(".gallery-item").filter(function () {
      return !$(this).closest(".slick-cloned, .is-hidden").length;
    });
  }

  function showImage(index) {
    current = (index + $items.length) % $items.length;
    var $item = $items.eq(current);
    $lbImg.attr({ src: $item.attr("href"), alt: $item.find("img").attr("alt") });
    $lbCaption.text($item.data("caption") || "");
  }

  $(document).on("click", "[data-gallery] .gallery-item", function (e) {
    e.preventDefault();
    var href = $(this).attr("href");
    $items = lightboxItems($(this));
    showImage($items.index($items.filter('[href="' + href + '"]').first()));
    $lightbox.addClass("open").attr("aria-hidden", "false");
    $(".slick-initialized").slick("slickPause");
  });

  function closeLightbox() {
    $lightbox.removeClass("open").attr("aria-hidden", "true");
    $(".slick-initialized").slick("slickPlay");
  }

  $lightbox.on("click", ".lb-close", closeLightbox);
  $lightbox.on("click", ".lb-prev", function () { showImage(current - 1); });
  $lightbox.on("click", ".lb-next", function () { showImage(current + 1); });
  $lightbox.on("click", function (e) { if (e.target === this) closeLightbox(); });

  $(document).on("keydown", function (e) {
    if (!$lightbox.hasClass("open")) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowLeft") showImage(current - 1);
    if (e.key === "ArrowRight") showImage(current + 1);
  });

  /* ---------- Online quote form ---------- */
  $("#quoteForm").on("submit", function (e) {
    e.preventDefault();
    var form = this;
    var $msg = $("#formMsg");
    var valid = true;

    $(form).find("[required]").each(function () {
      var ok = this.checkValidity() && $.trim(this.value) !== "";
      $(this).toggleClass("is-invalid", !ok);
      if (!ok) valid = false;
    });

    if (!valid) {
      $msg.removeClass("success").addClass("error").text("Please fill in all required fields.");
      return;
    }

    // No server-side handler yet: open the visitor's email app with every field filled in.
    // A browser can't attach files to a mailto link, so ask for the photo to be attached manually.
    var lines = [];
    var hasFile = false;
    $(form).find("input, textarea").each(function () {
      if (!this.name) return;
      if (this.type === "file") {
        hasFile = this.files && this.files.length > 0;
        if (hasFile) lines.push(this.name + ": " + this.files[0].name + " (attached)");
        return;
      }
      lines.push(this.name + ": " + this.value);
    });

    window.location.href = "mailto:47ffd6@inbox.servicem8.com" +
      "?subject=" + encodeURIComponent("Online Quote - " + form.elements["Name"].value) +
      "&body=" + encodeURIComponent(lines.join("\n"));

    $msg.removeClass("error").addClass("success").text(hasFile
      ? "Thanks! Your email app should open – please attach your photo before sending."
      : "Thanks! Your email app should open so you can send your request.");
  });

  $("#quoteForm").on("input change", ".is-invalid", function () {
    $(this).removeClass("is-invalid");
  });

  /* ---------- Footer year ---------- */
  $("#year").text(new Date().getFullYear());
});
