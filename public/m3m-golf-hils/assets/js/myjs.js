(window.onload = function () {
    "undefined" == typeof oldIE && Object.keys && hljs.initHighlighting(), baguetteBox.run(".baguetteBoxOne");
}),
    $(window).scroll(function () {
        $(document).scrollTop() > 50 ? $("nav").addClass("shrink") : $("nav").removeClass("shrink");
    }),
    $(document).ready(function () {
        $("select").niceSelect();
    }),
    $('a[href*="#"]:not([href="#"])').click(function () {
        if (location.pathname.replace(/^\//, "") == this.pathname.replace(/^\//, "") && location.hostname == this.hostname) {
            var n = $(this.hash);
            
            //if ((n = n.length ? n : $("[name=" + this.hash.slice(1) + "]")).length) return $("html, body").animate({ scrollTop: n.offset().top - 35 }, 500), !1;
            if ((n = n.length ? n : $("[name=" + this.hash.slice(1) + "]")).length)  $("html, body").animate({ scrollTop: n.offset().top - 35 }, 500), !1;
            
        }
    }),
    $(document).ready(function () {
        $(".navbar-nav li a").click(function (n) {
            $(".navbar-collapse").collapse("hide");
        });
    }),
    $(document).ready(function () {
        $(window).scroll(function () {
            $(this).scrollTop() > 400 ? $(".fixed-btn-query").fadeIn() : $(".fixed-btn-query").fadeOut();
        });
    });
