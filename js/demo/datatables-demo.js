// Call the dataTables jQuery plugin
$(document).ready(function () {
  $('#dataTable').DataTable({
    dom: '<"d-flex justify-content-between"lfB>rtip', // Custom DOM layout
    buttons: [
      'excel'
    ],
    lengthMenu: [10, 25, 50, 75, 100],
    searching: true
  });
});
