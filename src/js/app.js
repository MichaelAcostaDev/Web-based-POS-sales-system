(function () {
  "use strict";

  window.addEventListener("DOMContentLoaded", function () {
    if (window.$ && $.fn.tooltip) {
      $('[data-toggle="tooltip"]').tooltip();
    }
  });
})();
