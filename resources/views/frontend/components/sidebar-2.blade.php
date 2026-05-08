

<div class="sidebar">
    {{-- <div style="margin-left:-3px; margin-bottom:2px;">
        <a href="{{ $sidebar['dl_in']->slug_full }}">
            <img src="{{ $sidebar['dl_in']->avatar_path }}" alt="khoi hanh trong nuoc" title="Lịch khởi hành trong nước">
        </a>
    </div> --}}
    
    @if(isset($sidebar['dl_trongnuoc']) && $sidebar['dl_trongnuoc']->count()>0)
        @foreach($sidebar['dl_trongnuoc'] as $dl_trong)
            <div class="title_dichvu" style = "display:flex; justify-content: space-between;">
                <a href="{{ $dl_trong->slug_full }}">
                    <h2 class="title_left">{{ $dl_trong->name }}</h2>
                </a>
                <i class="onclick-list-dichvu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                    </svg>
                </i>
            </div>
            <div class="item-dichvu">

            
                @foreach($dl_trong->childs()->with('translationsLanguage')->where('active', 1)->orderby('order')->get() as $dl_trong_con)
                <div id="wraper cl_dichvu">
                    <div id="mainNav" class='mainNav'>
                        <ul id="nav">
                            <li>
                                <i class='fas fa-angle-double-right'></i>&nbsp;&nbsp;<a href="{{ $dl_trong_con->slug_full }}">{{ $dl_trong_con->name }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        @endforeach
    @endif

    @if(isset($sidebar['dl_out']) && $sidebar['dl_out']->count()>0)
    <div style="margin-left:-3px; margin-bottom:2px;">
        <a href="{{ $sidebar['dl_out']->slug_full }}">
            <img src="{{ $sidebar['dl_out']->avatar_path }}" alt="khoi hanh quoc te" title="Lịch khởi hành quốc tế">
        </a>
    </div>
    @endif
    @if(isset($sidebar['dl_quocte']) && $sidebar['dl_quocte']->count()>0)
        @foreach($sidebar['dl_quocte'] as $dl_quocte)
            <div class="title_dichvu2">
                <a href="{{ $dl_quocte->slug_full }}">
                    <h2 class="title_left">{{ $dl_quocte->name }}</h2>
                </a>
                <i class="click-menu-mobile onclick-list-dichvu" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                    </svg>
                </i>
            </div>
            <div class="item-dichvu">
                @foreach($dl_quocte->childs()->with('translationsLanguage')->where('active', 1)->orderby('order')->get() as $dl_quocte_con)
            
                <div id="title-small" class = "title-small2">
                <div id="wraper cl_dichvu2">
                    <div id="mainNav">
                        <ul id="nav">
                            <li>
                                <i class='fas fa-angle-double-right'></i>&nbsp;&nbsp;<a href="{{ $dl_quocte_con->slug_full }}">{{ $dl_quocte_con->name }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
                </div>
                @endforeach
            </div>
        @endforeach
    @endif
    <div style="margin-left:-3px; margin-bottom:2px;">
        <a href="">
            <img src="{{ $sidebar['cuoi_slie']->image_path }}" alt="" title="">
        </a>
    </div>
</div>

<script>
    //  let test = document.querySelectorAll(".title-small2")
    // console.log(test);
    // document.querySelectorAll(".click-menu-mobile").onclick = function myFunction() {
    //      document.querySelectorAll(".title-small2").classList.toggle("showmenu");
         
    // }
    // var test = document.querySelectorAll(".title-small2")
    //     console.log(test);
    // function myFunction() {
    //     // document.querySelectorAll(".title-small2").classList.toggle("showmenu");
    //     var test = document.querySelectorAll(".title-small2")
    //     console.log(test);
    // }
    window.onclick = function(event) {
    if (!event.target.matches('.click-menu-mobile')) {
    var dropdowns = document.getElementsByClassName("title-small2");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.add('showmenu')) {
        openDropdown.classList.remove('showmenu');
      }
        
      }
    }
  }

</script>