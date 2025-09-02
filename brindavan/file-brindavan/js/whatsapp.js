$(document).on("click", "#send-it", function() {
  var a = document.getElementById("chat-input");
  if ("" != a.value) {
    var b = $("#get-number").text(),
      c = document.getElementById("chat-input").value,
      d = "https://api.whatsapp.com/send",
      e = b,
      f = "&text=" + c;
    if (
      /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
        navigator.userAgent
      )
    )
      var d = "whatsapp://send";
    var g = d + "?phone=%2B918050438307" + e + f; 
    window.open(g, "_blank");
  }
}),
  $(document).on("click", ".informasi", function() {
    (document.getElementById("get-number").innerHTML = $(this)
      .children(".my-number")
      .text()),
      $(".start-chat,.get-new")
        .addClass("show")
        .removeClass("hide"),
      $(".home-chat,.head-home")
        .addClass("hide")
        .removeClass("show"),
      (document.getElementById("get-nama").innerHTML = $(this)
        .children(".info-chat")
        .children(".chat-nama")
        .text()),
      (document.getElementById("get-label").innerHTML = $(this)
        .children(".info-chat")
        .children(".chat-label")
        .text());
  }),
  $(document).on("click", ".close-chat, .blantershow-chat", function() {
   if (window.innerWidth <= 1200 && $('#whatsapp-chat').hasClass('show') && $('#whatsapp-chat').hasClass('index-page')) {
    $('#whatsapp-chat').removeClass('index-page').addClass('show');
   }
  else if ($('#whatsapp-chat').hasClass('show')) {
    $('#whatsapp-chat').removeClass('show').removeClass('index-page').addClass('hide');   
  }
  else if ($('#whatsapp-chat').hasClass('hide')) {
    $('#whatsapp-chat').removeClass('hide').removeClass('index-page').addClass('show');
  }
});