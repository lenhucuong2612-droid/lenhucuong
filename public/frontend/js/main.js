$(document).ready(function () {

    $(".menu-desktop .nav-sub .nav-sub-child").each(function () {
        let length = $(this).find(".nav-sub-item-child").length;
        if (length) {
            $(this).prev("a").append("<i class='fa fa-angle-right pt_icon_right'></i>");
        }
    });
    $(".nav-category .nav-item .nav-sub").each(function () {
        $(this).parent().addClass('show');
    });
    // $(".menu-desktop .nav-item .nav-sub").each(function() {
    //     if ($(this).find(".nav-sub-item").length) {
    //         $(this).prev("a").append("<i class='fa fa-angle-down' aria-hidden='true'></i>");
    //     }
    // })
    $(".menu_fix_mobile .nav-sub").each(function () {
        if ($(this).find(".nav-sub-item").length) {
            $(this).parent(".nav-item").prepend("<i class='fa fa-angle-down mm1'></i>");
        }
    })
    $(".menu_fix_mobile .nav-sub-child").each(function () {
        if ($(this).find(".nav-sub-item-child").length) {
            $(this).parent(".nav-sub-item").prepend("<i class='fa fa-angle-down mm2'></i>");
        }
    })
    // $(".menu_fix_mobile .megamenu-container .list-megamenu").each(function() {
    //     if ($(this).find(".megamenu-item").length) {
    //         $(this).parents(".nav-megamenu").prepend("<i class='fa fa-chevron-down mega-mn1'></i>");
    //     }
    // });
    $('.menu_fix_mobile .mn-icon').click(function () {
        event.preventDefault();
        $(this).parent('a').next('ul').slideToggle();
        $(this).parent().toggleClass('active');
    });

    $(".megamenu-item-sub .submenu-right3").each(function () {
        let length = $(this).find("li").length;
        if (length) {
            $(this).prev("a").append("<div class='openc'></div>");

        }
    })
    $(".megamenu-item-sub .openc").click(function () {
        event.preventDefault();
        $(this).parents(".megamenu-item-sub").find(".submenu-right3").slideToggle();
        $(this).parents(".megamenu-item-sub").toggleClass('active');
    })

    $(".language_selected").click(function () {
        $(this).parent().find(".language_change").toggle();
    });

    $(".language_selected_mb").click(function () {
        $(this).parent().find(".language_change_mb").toggle();
    });

    $(".mega-mn1").click(function () {
        event.preventDefault();
        $(this).parents(".nav-megamenu").find(".megamenu-container").slideToggle();
    });

    $('.list-bar').click(function () {
        $('.menu_fix_mobile').toggleClass('main-menu-show');
        $(this).toggleClass('change');
    });


    $('.close-menu #close-menu-button').click(function () {
        $(this).parent().parent().removeClass('main-menu-show');
        $('.list-bar').removeClass('change');
    });

    $('.menu_fix_mobile .mm1').click(function () {
        $(this).parent().find('.nav-sub').slideToggle();
        $(this).parent().toggleClass('active');
    });
    $('.menu_fix_mobile .mm2').click(function () {
        $(this).parent().find('.nav-sub-child').slideToggle();
        $(this).parent().toggleClass('active');
    });

    $('.show_search a').click(function () {
        $('#search').slideToggle();
    });
    $('.close-search').click(function () {
        $('#search').slideToggle();
    })
    $('.search_mobile').click(function () {
        $('#search').slideToggle();
    });

    $('.list_image_video .image img').click(function () {
        var src = $(this).attr('data-video');

        var link_video = $('#videos').attr('src', src);
    })

    $(window).scroll(function (event) {
        var pos_body = $('html,body').scrollTop();
        if (pos_body > 105) {
            $('.header').addClass('fixed');
        } else {
            $('.header').removeClass('fixed');
        }
    });
    $('.autoplay1-ykkh').slick({
        dots: false,
        infinite: true,
        speed: 300,
        autoplay: true,
        autoplaySpeed: 3000,
        fade: false,
    });

    $('.faded').slick({
        dots: false,
        infinite: true,
        speed: 1000,
        autoplay: true,
        autoplaySpeed: 3000,
        fade: true,
        cssEase: 'linear'
    });
    $('.autoplay1').slick({
        dots: false,
        infinite: true,
        speed: 1000,
        prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="ti-angle-left"></i></button>',
        nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"> <i class="ti-angle-right"></i></button>',
        autoplay: true,
        autoplaySpeed: 3000,
        fade: false,
    });
    $('.faded-detail').slick({
        dots: true,
        infinite: true,
        speed: 1000,
        autoplay: true,
        autoplaySpeed: 3000,
        fade: true,
        cssEase: 'linear'
    });
    $('.tin-tuc-home').slick({
        dots: false,
        arrows: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 550,
            settings: {
                slidesToShow: 1,

            }
        }
        ]
    });

    $('.autoplay4-ykkh').slick({
        dots: false,
        arrows: true,
        slidesToShow: 4,
        slidesToScroll: 3,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
            }
        }
        ]
    });

    $('.slide_service5').slick({
        dots: false,
        arrows: false,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
            }
        }
        ]
    });
    $('.slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        fade: true,
        asNavFor: '.slider-nav',
        dots: true,

    });
    $('.slider-nav').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        focusOnSelect: true,
        arrows: true,
        vertical: false,

    });



    $('.slide_cate').slick({
        dots: true,
        arrows: false,
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
            }
        }
        ]
    });

    $('.autoplay5-pro').slick({
        dots: false,
        arrows: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 550,
            settings: {
                slidesToShow: 1,

            }
        }
        ]
    });
    $('.autoplay5-pro-2').slick({
        dots: false,
        arrows: false,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 550,
            settings: {
                slidesToShow: 1,

            }
        }
        ]
    });
    $('.autoplay4-pro').slick({
        dots: false,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 550,
            settings: {
                slidesToShow: 2,
            }
        }
        ]
    });

    $('.autoplay_height').slick({
        dots: false,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        vertical: true,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 768,
            settings: {
                slidesToShow: 1,
            }
        }]
    });

    $('.autoplay3-news').slick({
        dots: true,
        arrows: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: false,
        autoplaySpeed: 2500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 550,
            settings: {
                slidesToShow: 1,
            }
        }
        ]
    });


    $('.slide_video').slick({
        dots: false,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
    });

    $('.autoplay5-doitac').slick({
        dots: false,
        slidesToShow: 7,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 350,
            settings: {
                slidesToShow: 1,
            }
        }
        ]
    });
    $('.autoplay6-tintuc').slick({
        dots: false,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        pauseOnHover: true,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
            }
        }
        ]
    });
    $('.autoplay2-video').slick({
        dots: false,
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
            }
        }
        ]
    });
    $('.autoplay6-spkhac').slick({
        dots: false,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 3,

            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 2,

            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
            }
        }
        ]
    });
    $('.slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-nav'
    });
    $('.slider-nav').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        dots: false,
        vertical: true
    });

    $('.slider_chiteit_nav').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        dots: false,
        autoplay: true,
        autoplaySpeed: 2000,

    });
    $('.slider-img-prdty').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: false,
        autoplaySpeed: 1000,
        nextArrow: '<button class="any-class-name-you-want-next btn-next"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/></svg></button>',
        prevArrow: '<button class="any-class-name-you-want-previous btn-previous"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/></svg></button>',
        responsive: [
            {
                breakpoint: 1199,
                settings: {
                    slidesToShow: 3,

                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 2,

                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,

                }
            },
            {
                breakpoint: 550,
                settings: {
                    slidesToShow: 1,

                }
            }
        ]
    });

    $('.sli').slick({
        dots: false,
        arrows: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="ti-angle-left"></i></button>',
        nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"> <i class="ti-angle-right"></i></button>',
        autoplay: false,
        autoplaySpeed: 1500,
        responsive: [{
                breakpoint: 991,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,

                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            }
        ]
    });

    $('.bdus').slick({
        dots: false,
        arrows: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="ti-angle-left"></i></button>',
        nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"> <i class="ti-angle-right"></i></button>',
        autoplaySpeed: 1500,
        responsive: [{
                breakpoint: 991,
                settings: {
                    slidesToShow: 4,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 3,

                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 400,
                settings: {
                    slidesToShow: 1,
                }
            }
        ]
    });
    $('.waapper-img').slick({
        dots: false,
        arrows: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        prevArrow: '<button type="button" data-role="none" class="slick-prev" aria-label="Previous" tabindex="0" role="button"><i class="ti-angle-left"></i></button>',
        nextArrow: '<button type="button" data-role="none" class="slick-next" aria-label="Next" tabindex="0" role="button"> <i class="ti-angle-right"></i></button>',
        autoplaySpeed: 1500,
        responsive: [{
                breakpoint: 991,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,

                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 400,
                settings: {
                    slidesToShow: 1,
                }
            }
        ]
    });

});







function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function myFunction2(x) {
    x.classList.toggle("change2");
}


let togo = false;
function nutbam1() {
    togo = !togo;
    console.log(togo);
    if (togo) {
        document.getElementById("mainNav").style.display = "block";
    }
    else {
        document.getElementById("mainNav").style.display = "none";
    }
}

// let tog = false;
// function checkFooter(){
//     tog = !tog;
//     console.log(tog);
//     if(tog){
//         document.getElementById("check-4").style.display = "block";
//     }
//     else{
//         document.getElementById("check-4").style.display = "none";
//     }
// }

// let toggle = true;
// function footer(){
//     var images = document.('.list-footer');
//     images.forEach((element,index) => {
//         var foter = document.querySelectorAll('.clicks_remo')
//         element.addEventListener('click', () => {
//             toggle = !toggle;
//             console.log(toggle)

//             if(!toggle){
//                 foter[index].classList.remove('footer-content-2');
//             }querySelectorAll
//             else{
//                 foter[index].classList.add('footer-content-2');
//             }
//         })
//     })
//     console.log(images);
// }
// footer();


// var lett = document.querySelectorAll("footer-content-2");
// console.log(lett)
// function myFunction() {
//     document.querySelectorAll("footer-content-2").classList.toggle("show");
// }

//   // Close the dropdown if the user clicks outside of it
//   window.onclick = function(event) {
//     if (!event.target.matches('.list-footer-icon')) {
//       var dropdowns = document.getElementsByClassName("footer-content-2");
//       var i;
//       for (i = 0; i < dropdowns.length; i++) {
//         var openDropdown = dropdowns[i];
//         if (openDropdown.classList.contains('show')) {
//           openDropdown.classList.remove('show');
//         }
//       }
//     }
//   }
$(document).on('click', '.title_dichvu', function () {

    $(this).toggleClass('active-list');
});

$(document).on('click', '.title_dichvu2', function () {

    $(this).toggleClass('active-list');
});


document.addEventListener("DOMContentLoaded", function () {
    var menu = document.querySelectorAll('.boxPrice');
    var menu = menu[0];

    var trangthai = "duoi300";
    window.addEventListener("scroll", function () {
        var x = pageYOffset;
        if (x > 500 && x < 2200){
            if (trangthai == "duoi300") {
                trangthai = "tren300";
                menu.classList.add('headerbox');
            }
        }
        else {
            if (trangthai == "tren300") {
                menu.classList.remove('headerbox');
                trangthai = "duoi300";
            }
        }

    })
})



var checkboxes = document.querySelectorAll('.checkbox1'); // Lấy danh sách tất cả các nút check
for (var i = 0; i < checkboxes.length; i++) {
  checkboxes[i].addEventListener('click', function() {
    // Bỏ nút check trước đó
    for (var j = 0; j < checkboxes.length; j++) {
      if (checkboxes[j] !== this) {
        checkboxes[j].checked = false;
      }
    }
  });
}
var checkboxes1 = document.querySelectorAll('.checkbox2'); // Lấy danh sách tất cả các nút check
for (var i = 0; i < checkboxes1.length; i++) {
  checkboxes1[i].addEventListener('click', function() {
    // Bỏ nút check trước đó
    for (var j = 0; j < checkboxes1.length; j++) {
      if (checkboxes1[j] !== this) {
        checkboxes1[j].checked = false;
      }
    }
  });
}

    $(document).ready(function() {
        $('.img img').matchHeight();
        $('.item-lq img').matchHeight();
        $('.img-item-ks.img-item-ct img').matchHeight();
        $('.item_sp_h .img img').matchHeight();
       
    })
 
    document.querySelector('.heding-mb').addEventListener('click',()=>{
        document.querySelector('.form-mb').classList.toggle('dt')
        document.querySelector('.heding-mb').classList.toggle('djw')
    })





