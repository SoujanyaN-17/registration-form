$(document).ready(function() {
  $("input, select, textarea").focus(function() {
    $(this).css("border-color", "#0078d7");
  }).blur(function() {
    $(this).css("border-color", "#ccc");
  });
});
