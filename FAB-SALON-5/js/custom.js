function openNav() {
  document.getElementById("myNav").classList.toggle("menu_width");
  document.querySelector(".custom_menu-btn").classList.toggle("menu_btn-style");
}

$(".owl-carousel").owlCarousel({
  loop: true,
  margin: 20,
  nav: true,
  navText: [],
  autoplay: true,
  autoplayHoverPause: true,
  responsive: {
    0: {
      items: 1,
    },
    600: {
      items: 2,
    },
    1000: {
      items: 3,
    },
  },
});



qun = 0;
pri = 0;



function cart_animate() {
  var angle = 0;
  var intervalId = setInterval(function() {
    if (angle <= 5) {
      angle += 3;
      document.getElementById("cart").style.transform = "rotate(" + angle + "deg)";
    } else {
      angle = -10;
      document.getElementById("cart").style.transform = "rotate(" + angle + "deg)";
    }
  }, 50);

  setTimeout(function() {
    clearInterval(intervalId);
  }, 600);
}

