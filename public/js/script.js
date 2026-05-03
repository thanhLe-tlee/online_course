/* ===================================
   JAVASCRIPT UTILITIES
   =================================== */

document.addEventListener("DOMContentLoaded", function () {
  // Add active class to current navigation link
  const currentLocation = location.pathname;
  const menuItems = document.querySelectorAll(".nav-link");

  menuItems.forEach((item) => {
    if (item.getAttribute("href") === currentLocation) {
      item.classList.add("active");
    }
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      const href = this.getAttribute("href");
      if (href !== "#" && document.querySelector(href)) {
        e.preventDefault();
        document.querySelector(href).scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });

  // ===================================
  // AJAX SEARCH FUNCTIONALITY (On Form Submit)
  // ===================================
  // Find existing search form (keep original markup)
  const searchForm = document.querySelector(".coursera-search");
  const searchInput = searchForm
    ? searchForm.querySelector('input[type="search"]')
    : null;

  if (searchForm && searchInput) {
    searchForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const query = searchInput.value.trim();

      // Validate query length (require 2+ chars)
      if (query.length < 2) {
        // Keep UX simple: use native alert for short queries
        alert("Please enter at least 2 characters to search.");
        return;
      }

      const routePrefix =
        window.ROUTE_URL_PREFIX ||
        (window.BASE_URL ? window.BASE_URL + "/" : "/");

      // If the route prefix uses the PHP built-in server index.php?url= style,
      // we must encode the path segment and append the query with '&q='
      let targetUrl;
      if (routePrefix.indexOf("index.php?url=") !== -1) {
        targetUrl =
          routePrefix +
          encodeURIComponent("search/results") +
          "&q=" +
          encodeURIComponent(query);
      } else {
        targetUrl =
          routePrefix + "search/results?q=" + encodeURIComponent(query);
      }

      // Redirect to the dedicated search results page
      window.location.href = targetUrl;
    });
  }

  // Simple HTML escape to avoid inserting raw HTML
  function escapeHtml(str) {
    if (!str) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  // Make course cards clickable without changing their styles
  document.querySelectorAll("[data-course-url]").forEach((card) => {
    card.addEventListener("click", (event) => {
      if (event.target.closest("a, button, input, textarea, select")) {
        return;
      }
      const url = card.getAttribute("data-course-url");
      if (url) {
        window.location.href = url;
      }
    });
  });
  // End DOMContentLoaded
});

// Close navbar when a link is clicked on mobile
document.querySelectorAll(".navbar-collapse a").forEach((link) => {
  link.addEventListener("click", function () {
    const navbar = document.querySelector(".navbar-collapse");
    if (navbar.classList.contains("show")) {
      const toggler = document.querySelector(".navbar-toggler");
      toggler.click();
    }
  });
});

// Add scroll effect to header
window.addEventListener("scroll", function () {
  const header = document.querySelector("header");
  if (window.scrollY > 50) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});
