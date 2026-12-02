(function ($) {
    "use strict";

    var $body = $("body");

    // COLOR MODE
    $("#themeToggle").on("click", function () {
        $body.toggleClass("dark-mode");
        try {
            localStorage.setItem("theme", $body.hasClass("dark-mode") ? "dark" : "light");
        } catch (e) {}
    });

    // NAVBAR: border on scroll
    var $nav = $("#siteNav");
    var onScroll = function () {
        $nav.toggleClass("is-scrolled", window.scrollY > 8);
    };
    $(window).on("scroll", onScroll);
    onScroll();

    // NAVBAR: mobile menu
    var $links = $("#navLinks");
    var $toggle = $("#navToggle");
    $toggle.on("click", function () {
        var open = $links.toggleClass("is-open").hasClass("is-open");
        $toggle.attr("aria-expanded", open);
        $toggle.find("i").attr("class", open ? "uil uil-times" : "uil uil-bars");
    });
    $links.on("click", "a", function () {
        $links.removeClass("is-open");
        $toggle.attr("aria-expanded", false).find("i").attr("class", "uil uil-bars");
    });

    // NAVBAR: highlight the section in view
    var sections = document.querySelectorAll("section[id]");
    if ("IntersectionObserver" in window && sections.length) {
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    $links.find("a").removeClass("active");
                    $links.find('a[href="#' + entry.target.id + '"]').addClass("active");
                }
            });
        }, { rootMargin: "-45% 0px -50% 0px" });
        sections.forEach(function (s) { spy.observe(s); });
    }

    // REVEAL ON SCROLL
    var revealEls = document.querySelectorAll(".reveal");
    if ("IntersectionObserver" in window) {
        var reveal = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    reveal.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(function (el) { reveal.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add("is-visible"); });
    }
})(jQuery);
