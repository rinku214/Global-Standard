jQuery("#js-drawer-icon").on("click", function (e) {
  e.preventDefault();
  jQuery("#js-drawer-icon").toggleClass("is-checked");
  jQuery("#js-drawer-content").toggleClass("is-checked");
});

jQuery(function () {
  const jQuerybutton = jQuery("#js-button-top");
  jQuerybutton.hide();

  jQuery(window).on("scroll", function () {
    if (jQuery(this).scrollTop() > 80) {
      jQuerybutton.fadeIn();
    } else {
      jQuerybutton.fadeOut();
    }
  });
});

jQuery("#js-button-top").on("click", function () {
  jQuery("html, body").stop(true, false).animate({ scrollTop: 0 }, 450);
});

document.addEventListener("DOMContentLoaded", function () {
  const toggles = document.querySelectorAll(".js-qa-toggle");

  toggles.forEach(function (toggle) {
    toggle.addEventListener("click", function () {
      const item = toggle.closest(".service_qa__item");
      item.classList.toggle("is-open");
    });
  });
});

jQuery(window).on("scroll", function ($) {
  if (100 < jQuery(this).scrollTop()) {
    jQuery("#js-button-top").show();
  } else {
    jQuery("#js-button-top").hide();
  }
});

new Swiper(".fv-swiper", {
  loop: true,
  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },
  speed: 800,
  effect: "slide",
});

