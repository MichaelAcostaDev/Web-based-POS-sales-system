(function () {
  "use strict";

  window.addEventListener("DOMContentLoaded", function () {
    if (window.$ && $.fn.tooltip) {
      $('[data-toggle="tooltip"]').tooltip();
    }

    if (window.$ && $.fn.DataTable) {
      const exportOptions = { columns: ":not(.no-export)" };
      $(".js-export-table").DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        dom: "Bfrtip",
        buttons: [
          { extend: "copyHtml5", text: "Copy", exportOptions },
          { extend: "csvHtml5", text: "CSV", exportOptions },
          { extend: "excelHtml5", text: "Excel", exportOptions },
          { extend: "pdfHtml5", text: "PDF", exportOptions },
          { extend: "print", text: "Print", exportOptions }
        ]
      });
    }
  });
})();
