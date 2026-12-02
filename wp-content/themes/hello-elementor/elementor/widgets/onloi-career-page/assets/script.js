(function () {
  function initAccordion(root) {
    if (!root || root.getAttribute("data-ocp-inited") === "1") return;
    root.setAttribute("data-ocp-inited", "1");

    var items = root.querySelectorAll(".ocp-faq__item");
    items.forEach(function (item) {
      var btn = item.querySelector(".ocp-faq__q");
      var ans = item.querySelector(".ocp-faq__a");
      var icon = item.querySelector(".ocp-faq__icon");
      if (!btn || !ans) return;

      btn.addEventListener("click", function () {
        var isOpen = btn.getAttribute("aria-expanded") === "true";

        // tek açık kalsın
        items.forEach(function (it) {
          var b = it.querySelector(".ocp-faq__q");
          var a = it.querySelector(".ocp-faq__a");
          var i = it.querySelector(".ocp-faq__icon");
          if (!b || !a) return;
          b.setAttribute("aria-expanded", "false");
          a.hidden = true;
          if (i) i.textContent = "+";
        });

        btn.setAttribute("aria-expanded", String(!isOpen));
        ans.hidden = isOpen;
        if (icon) icon.textContent = isOpen ? "+" : "–";
      });
    });
  }

  function boot() {
    document.querySelectorAll("[data-ocp-accordion]").forEach(initAccordion);

    // Anchor smooth scroll (opsiyonel)
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
      a.addEventListener("click", function (e) {
        var id = a.getAttribute("href");
        if (!id || id.length < 2) return;
        var el = document.querySelector(id);
        if (!el) return;
        e.preventDefault();
        el.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }

  // Elementor editor live refresh
  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    window.elementorFrontend.hooks.addAction("frontend/element_ready/global", function () {
      boot();
    });
  }
})();
