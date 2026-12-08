/* Shared site behaviour: dark mode, nav background on scroll, back-to-top button.
   Loaded in <head> so the saved theme is applied before the page paints. */
(function () {
  var root = document.documentElement;
  var STORAGE_KEY = "outfit-theme";

  function savedTheme() {
    try { return localStorage.getItem(STORAGE_KEY); } catch (e) { return null; }
  }

  function applyTheme(theme) {
    root.setAttribute("data-theme", theme);
    try { localStorage.setItem(STORAGE_KEY, theme); } catch (e) { /* storage blocked */ }
  }

  var initial = savedTheme() ||
    (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
  root.setAttribute("data-theme", initial);

  document.addEventListener("DOMContentLoaded", function () {
    var nav = document.querySelector("nav");

    /* Dark mode toggle, placed at the end of the nav's right-hand icon group
       (so it doesn't add a new flex item and shift the rest of the nav).
       Pages without a nav (login, signup) get a floating toggle instead. */
    {
      var toggle = document.createElement("button");
      toggle.type = "button";
      toggle.className = "theme-toggle";
      toggle.setAttribute("aria-label", "Toggle dark mode");

      var syncIcon = function () {
        var dark = root.getAttribute("data-theme") === "dark";
        toggle.innerHTML = dark ? '<i class="fa fa-sun"></i>' : '<i class="fa fa-moon"></i>';
        toggle.title = dark ? "Switch to light mode" : "Switch to dark mode";
      };
      syncIcon();

      toggle.addEventListener("click", function () {
        applyTheme(root.getAttribute("data-theme") === "dark" ? "light" : "dark");
        syncIcon();
      });

      var host = document.querySelector("[data-theme-toggle-host]");
      if (host) {
        toggle.className = "theme-toggle-inline";
        host.appendChild(toggle);
      } else if (!nav) {
        toggle.className = "theme-toggle-floating";
        document.body.appendChild(toggle);
      } else if (nav.querySelector(".right-section")) {
        nav.querySelector(".right-section").appendChild(toggle);
      } else {
        nav.insertBefore(toggle, nav.querySelector(".menu-icon"));
      }
    }

    /* "Back" links on footer pages (FAQ, Contact Us, policies) return to the
       footer of the shop page the user came from. Each page with a footer
       remembers itself; links marked data-back-to-footer go back there. */
    var FOOTER_KEY = "outfit-footer-page";
    if (document.getElementById("footer")) {
      try { sessionStorage.setItem(FOOTER_KEY, location.pathname + location.search); } catch (e) { /* storage blocked */ }
    }
    var backLinks = document.querySelectorAll("[data-back-to-footer]");
    if (backLinks.length) {
      var lastPage = null;
      try { lastPage = sessionStorage.getItem(FOOTER_KEY); } catch (e) { /* storage blocked */ }
      // Only same-site paths: never follow a stored value that looks like another origin
      if (!lastPage || lastPage.charAt(0) !== "/" || lastPage.charAt(1) === "/") lastPage = null;
      for (var i = 0; i < backLinks.length; i++) {
        backLinks[i].href = (lastPage || backLinks[i].getAttribute("href").split("#")[0]) + "#footer";
      }
    }

    // The rest (back-to-top, search, nav scroll state) is for the main shop pages
    if (!nav) return;

    /* Nav search: Enter or the magnifier icon opens search.php?q=... */
    var searchBar = document.querySelector(".search-bar");
    if (searchBar) {
      var input = searchBar.querySelector("input");
      var icon = searchBar.querySelector(".fa-search");
      input.setAttribute("aria-label", "Search products");
      input.setAttribute("enterkeyhint", "search");

      // Keep the current query in the box on the results page
      var current = new URLSearchParams(location.search).get("q");
      if (current && /search\.php$/.test(location.pathname)) input.value = current;

      var runSearch = function () {
        var q = input.value.trim();
        if (!q) { input.focus(); return; }
        location.href = "search.php?q=" + encodeURIComponent(q);
      };
      input.addEventListener("keydown", function (e) {
        if (e.key === "Enter") { e.preventDefault(); runSearch(); }
      });
      if (icon) {
        icon.setAttribute("role", "button");
        icon.setAttribute("tabindex", "0");
        icon.setAttribute("aria-label", "Search");
        icon.addEventListener("click", runSearch);
        icon.addEventListener("keydown", function (e) {
          if (e.key === "Enter" || e.key === " ") { e.preventDefault(); runSearch(); }
        });
      }
    }

    /* Back-to-top button */
    var backToTop = document.createElement("button");
    backToTop.type = "button";
    backToTop.className = "back-to-top";
    backToTop.setAttribute("aria-label", "Back to top");
    backToTop.title = "Back to top";
    backToTop.innerHTML = '<i class="fa fa-arrow-up"></i>';
    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
    document.body.appendChild(backToTop);

    /* Scroll state: nav gets a background once it leaves the top of the page */
    function onScroll() {
      var y = window.scrollY || window.pageYOffset;
      if (nav) nav.classList.toggle("scrolled", y > 50);
      backToTop.classList.toggle("show", y > 300);
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  });
})();
