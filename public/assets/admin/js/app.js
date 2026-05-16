!function (a) {
    "use strict";
    var e, t, n, o = localStorage.getItem("language"), r = "en";

    function d(t) {
        document.getElementById("header-lang-img") && ("en" == t ? document.getElementById("header-lang-img").src = "/assets/images/flags/us.jpg" : "sp" == t ? document.getElementById("header-lang-img").src = "/assets/images/flags/spain.jpg" : "gr" == t ? document.getElementById("header-lang-img").src = "assets/images/flags/germany.jpg" : "it" == t ? document.getElementById("header-lang-img").src = "/assets/images/flags/italy.jpg" : "ru" == t && (document.getElementById("header-lang-img").src = "/assets/images/flags/russia.jpg"), localStorage.setItem("language", t), null == (o = localStorage.getItem("language")) && d(r), a.getJSON("/assets/lang/" + o + ".json", function (t) {
            a("html").attr("lang", o), a.each(t, function (t, e) {
                "head" === t && a(document).attr("title", e.title), a("[data-key='" + t + "']").text(e)
            })
        }))
    }

    function i() {
        var t = document.querySelectorAll(".counter-value");
        t.forEach(function (o) {
            !function t() {
                var e = +o.getAttribute("data-target"), a = +o.innerText, n = e / 250;
                n < 1 && (n = 1), a < e ? (o.innerText = (a + n).toFixed(0), setTimeout(t, 1)) : o.innerText = e
            }()
        })
    }

    function l() {
        for (var t = document.getElementById("topnav-menu-content").getElementsByTagName("a"), e = 0, a = t.length; e < a; e++) t[e] && t[e].parentElement && "nav-item dropdown active" === t[e].parentElement.getAttribute("class") && (t[e].parentElement.classList.remove("active"), t[e].nextElementSibling && t[e].nextElementSibling.classList.remove("show"))
    }

    function s(t) {
        document.getElementById(t).checked = !0
    }

    function c() {
        document.webkitIsFullScreen || document.mozFullScreen || document.msFullscreenElement || a("body").removeClass("fullscreen-enable")
    }

    a("#side-menu").metisMenu(), i(), e = document.body.getAttribute("data-sidebar-size"), a(window).on("load", function () {
        a(".switch").on("switch-change", function () {
            toggleWeather()
        }), 1024 <= window.innerWidth && window.innerWidth <= 1366 && (document.body.setAttribute("data-sidebar-size", "sm"), s("sidebar-size-small"))
    }), a("#vertical-menu-btn").on("click", function (t) {
        t.preventDefault(), a("body").toggleClass("sidebar-enable"), 992 <= a(window).width() && (null == e ? null == document.body.getAttribute("data-sidebar-size") || "lg" == document.body.getAttribute("data-sidebar-size") ? document.body.setAttribute("data-sidebar-size", "sm") : document.body.setAttribute("data-sidebar-size", "lg") : "md" == e ? "md" == document.body.getAttribute("data-sidebar-size") ? document.body.setAttribute("data-sidebar-size", "sm") : document.body.setAttribute("data-sidebar-size", "md") : "sm" == document.body.getAttribute("data-sidebar-size") ? document.body.setAttribute("data-sidebar-size", "lg") : document.body.setAttribute("data-sidebar-size", "sm"))
    }), a("#sidebar-menu a").each(function () {
        var t = window.location.href.split(/[?#]/)[0];
        this.href == t && (a(this).addClass("active"), a(this).parent().addClass("mm-active"), a(this).parent().parent().addClass("mm-show"), a(this).parent().parent().prev().addClass("mm-active"), a(this).parent().parent().parent().addClass("mm-active"), a(this).parent().parent().parent().parent().addClass("mm-show"), a(this).parent().parent().parent().parent().parent().addClass("mm-active"))
    }), a(document).ready(function () {
        var t;
        0 < a("#sidebar-menu").length && 0 < a("#sidebar-menu .mm-active .active").length && (300 < (t = a("#sidebar-menu .mm-active .active").offset().top) && (t -= 300, a(".vertical-menu .simplebar-content-wrapper").animate({scrollTop: t}, "slow")))
    }), a(".navbar-nav a").each(function () {
        var t = window.location.href.split(/[?#]/)[0];
        this.href == t && (a(this).addClass("active"), a(this).parent().addClass("active"), a(this).parent().parent().addClass("active"), a(this).parent().parent().parent().addClass("active"), a(this).parent().parent().parent().parent().addClass("active"), a(this).parent().parent().parent().parent().parent().addClass("active"), a(this).parent().parent().parent().parent().parent().parent().addClass("active"))
    }), a('[data-toggle="fullscreen"]').on("click", function (t) {
        t.preventDefault(), a("body").toggleClass("fullscreen-enable"), document.fullscreenElement || document.mozFullScreenElement || document.webkitFullscreenElement ? document.cancelFullScreen ? document.cancelFullScreen() : document.mozCancelFullScreen ? document.mozCancelFullScreen() : document.webkitCancelFullScreen && document.webkitCancelFullScreen() : document.documentElement.requestFullscreen ? document.documentElement.requestFullscreen() : document.documentElement.mozRequestFullScreen ? document.documentElement.mozRequestFullScreen() : document.documentElement.webkitRequestFullscreen && document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT)
    }), document.addEventListener("fullscreenchange", c), document.addEventListener("webkitfullscreenchange", c), document.addEventListener("mozfullscreenchange", c), function () {
        if (document.getElementById("topnav-menu-content")) {
            for (var t = document.getElementById("topnav-menu-content").getElementsByTagName("a"), e = 0, a = t.length; e < a; e++) t[e].onclick = function (t) {
                t && t.target && "#" === t.target.getAttribute("href") && (t.target.parentElement.classList.toggle("active"), t.target.nextElementSibling && t.target.nextElementSibling.classList.toggle("show"))
            };
            window.addEventListener("resize", l)
        }
    }(), [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(function (t) {
        return new bootstrap.Tooltip(t)
    }), [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]')).map(function (t) {
        return new bootstrap.Popover(t)
    }), [].slice.call(document.querySelectorAll(".toast")).map(function (t) {
        return new bootstrap.Toast(t)
    }), window.sessionStorage && ((t = sessionStorage.getItem("is_visited")) ? a("#" + t).prop("checked", !0) : sessionStorage.setItem("is_visited", "layout-ltr")), o && "null" != o && o !== r && d(o), a(".language").on("click", function (t) {
        d(a(this).attr("data-lang"))
    }), a(window).on("load", function () {
        a("#status").fadeOut(), a("#preloader").delay(350).fadeOut("slow")
    }), n = document.getElementsByTagName("body")[0], a(".right-bar-toggle").on("click", function (t) {
        a("body").toggleClass("right-bar-enabled")
    }), a("#mode-setting-btn").on("click", function (t) {
        n.hasAttribute("data-layout-mode") && "dark" == n.getAttribute("data-layout-mode") ? (document.body.setAttribute("data-layout-mode", "light"), document.body.setAttribute("data-topbar", "light"), document.body.setAttribute("data-sidebar", "light"), n.hasAttribute("data-layout") && "horizontal" == n.getAttribute("data-layout") || document.body.setAttribute("data-sidebar", "light"), s("topbar-color-light"), s("sidebar-color-light"), s("topbar-color-light")) : (document.body.setAttribute("data-layout-mode", "dark"), document.body.setAttribute("data-topbar", "dark"), document.body.setAttribute("data-sidebar", "dark"), n.hasAttribute("data-layout") && "horizontal" == n.getAttribute("data-layout") || document.body.setAttribute("data-sidebar", "dark"), s("layout-mode-dark"), s("sidebar-color-dark"), s("topbar-color-dark"))
    }), a(document).on("click", "body", function (t) {
        0 < a(t.target).closest(".right-bar-toggle, .right-bar").length || a("body").removeClass("right-bar-enabled")
    }), n.hasAttribute("data-layout") && "horizontal" == n.getAttribute("data-layout") ? (s("layout-horizontal"), a(".sidebar-setting").hide()) : s("layout-vertical"), n.hasAttribute("data-layout-mode") && "dark" == n.getAttribute("data-layout-mode") ? s("layout-mode-dark") : s("layout-mode-light"), n.hasAttribute("data-layout-size") && "boxed" == n.getAttribute("data-layout-size") ? s("layout-width-boxed") : s("layout-width-fuild"), n.hasAttribute("data-layout-scrollable") && "true" == n.getAttribute("data-layout-scrollable") ? s("layout-position-scrollable") : s("layout-position-fixed"), n.hasAttribute("data-topbar") && "dark" == n.getAttribute("data-topbar") ? s("topbar-color-dark") : s("topbar-color-light"), n.hasAttribute("data-sidebar-size") && "sm" == n.getAttribute("data-sidebar-size") ? s("sidebar-size-small") : n.hasAttribute("data-sidebar-size") && "md" == n.getAttribute("data-sidebar-size") ? s("sidebar-size-compact") : s("sidebar-size-default"), n.hasAttribute("data-sidebar") && "brand" == n.getAttribute("data-sidebar") ? s("sidebar-color-brand") : n.hasAttribute("data-sidebar") && "dark" == n.getAttribute("data-sidebar") ? s("sidebar-color-dark") : s("sidebar-color-light"), document.getElementsByTagName("html")[0].hasAttribute("dir") && "rtl" == document.getElementsByTagName("html")[0].getAttribute("dir") ? s("layout-direction-rtl") : s("layout-direction-ltr"), a("input[name='layout']").on("change", function () {
        window.location.href = "vertical" == a(this).val() ? "index.html" : "layouts-horizontal.html"
    }), a("input[name='layout-mode']").on("change", function () {
        "light" == a(this).val() ? (document.body.setAttribute("data-layout-mode", "light"), document.body.setAttribute("data-topbar", "light"), document.body.setAttribute("data-sidebar", "light"), n.hasAttribute("data-layout") && "horizontal" == n.getAttribute("data-layout") || document.body.setAttribute("data-sidebar", "light"), s("topbar-color-light"), s("sidebar-color-light")) : (document.body.setAttribute("data-layout-mode", "dark"), document.body.setAttribute("data-topbar", "dark"), document.body.setAttribute("data-sidebar", "dark"), n.hasAttribute("data-layout") && "horizontal" == n.getAttribute("data-layout") || document.body.setAttribute("data-sidebar", "dark"), s("topbar-color-dark"), s("sidebar-color-dark"))
    }), a("input[name='layout-direction']").on("change", function () {
        "ltr" == a(this).val() ? (document.getElementsByTagName("html")[0].removeAttribute("dir"), document.getElementById("bootstrap-style").setAttribute("href", "assets/css/bootstrap.min.css"), document.getElementById("app-style").setAttribute("href", "assets/css/app.min.css")) : (document.getElementById("bootstrap-style").setAttribute("href", "assets/css/bootstrap-rtl.min.css"), document.getElementById("app-style").setAttribute("href", "assets/css/app-rtl.min.css"), document.getElementsByTagName("html")[0].setAttribute("dir", "rtl"))
    }), Waves.init(), a("#checkAll").on("change", function () {
        a(".table-check .datatable_select_checkbox").prop("checked", a(this).prop("checked"))
    }), a(".table-check .datatable_select_checkbox").change(function () {
        a(".table-check .datatable_select_checkbox:checked").length == a(".table-check .datatable_select_checkbox").length ? a("#checkAll").prop("checked", !0) : a("#checkAll").prop("checked", !1)
    })
}(jQuery), feather.replace();


/**
 * Отправка ajax запроса, при клике на элемент с классом send-ajax
 */
$("body").on("click", ".send-ajax", function (event) {
    console.log('click send-ajax')
    event.preventDefault();
    let requestSendAjax = {
        href: false,
    }

    // если клик по кнопке отправки формы, то сначала отправим форму
    if ($(this).closest("form").length) {
        // Кнопка принадлежит форме
        let form = $(this).closest("form")
        let formData = form.serialize();
        let lastVisitedPage = localStorage.getItem('lastVisitedPage');
        let formHref = $(this).closest("form").attr('action');

        $.ajax({
            url: formHref,
            type: "POST",
            data: formData,
            async: false,
            beforeSend: function () {
                console.log('send-ajax send form request')
                let loader = $(this).find('#btn_loader_spinner');
                if (loader.length > 0) {
                    loader.show()
                }
            },
            success: function(response) {
                if (response.isOk) {
                    alertify.success('<i class="mdi mdi-check-all "></i> '+ response.message);

                    // Получение текущего URL
                    let currentURL = window.location.href;

                    // Разделение URL на отдельные сегменты
                    const segments = currentURL.split('/');
                    // Удаление последнего и предпоследнего сегментов
                    segments.splice(-2, 2);
                    // Соединение сегментов обратно в URL
                    requestSendAjax.href =  (segments.join('/')) + '/';
                } else {
                    console.log(response);
                    alertify.error(response.message);
                }
            },
            error: function(response) {
                // Обработка ошибки
                console.log(response)
                alertify.error(response.message ?? response.responseJSON.message);
            }
        });
    } else {
        requestSendAjax.href = $(this).attr('href');
    }

    if (requestSendAjax.href) {
        ajaxLoadPage(requestSendAjax.href, this, event)
    }
})


function ajaxLoadPage(href, elem, event = false) {
    console.log('ajaxLoadPage')
    NProgress.start();
    if (event) {
        event.preventDefault()
    }

    let loader = $(elem).find('#btn_loader_spinner');
    if (loader.length > 0) {
        loader.show()
    }

    $.ajax({
        type: "GET",
        url: href,
        async: false,
        cache: false,
        data: {url: href},
        beforeSend: function () {
            console.log('ajaxLoadPage - before send')
        }
    })
        .done(function( response ) {
            console.log('ajaxLoadPage - done')

            history.pushState(href, "", href);
            localStorage.setItem('lastVisitedPage', href);

            // Обновляем страницу
            updateCurrentPage(response);
        })
        .fail(function(response) {
            console.log('ajaxLoadPage - fail')
            console.log(response)
            alertify.error(response.message);
        })
    loader.hide()
   NProgress.done();
}

/**
 * Анимация переключения страниц
 *
 * @param html
 */
function updateCurrentPage(html) {
    let page_wrapper = $('#layout_page_wrapper');

    page_wrapper.fadeIn('fast').html(html)
    page_wrapper.show();
}

function urlLit(w,v) {
    var tr='a b v g d e ["zh","j"] z i y k l m n o p r s t u f h c ch sh ["shh","shch"] ~ y ~ e yu ya ~ ["jo","e"]'.split(' ');
    var ww='';
    w=w.toLowerCase();
    for(i=0; i<w.length; ++i) {
        cc=w.charCodeAt(i); ch=(cc>=1072?tr[cc-1072]:w[i]);
        if(ch.length<3) ww+=ch; else ww+=eval(ch)[v];}
    return(ww.replace(/[^a-zA-Z0-9\-]/g,'-').replace(/[-]{2,}/gim, '-').replace( /^\-+/g, '').replace( /\-+$/g, ''));
}





