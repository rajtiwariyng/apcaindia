<script type="text/javascript">
	function gotopage(page)
	{
    window.location.href="{{url('/')}}/admin/"+page;
	}

    function goBack() {
  window.history.back();
}

</script>
<!-- Main Footer -->
<footer class="main-footer">
    <!-- To the right -->
    <div class="pull-right hidden-xs">
    <!--   Anything you want -->
    </div>
    <!-- Default to the left -->
    <strong>&copy; {{date('Y')}} <a href="/" target="_blank">Academy of Pastry & Culinary Arts India</a> |</strong> All Rights Reserved
  </footer>


</div>
<script type="text/javascript">
function is_url(str)
{
  regexp =  /^(?:(?:https?|ftp):\/\/)?(?:(?!(?:10|127)(?:\.\d{1,3}){3})(?!(?:169\.254|192\.168)(?:\.\d{1,3}){2})(?!172\.(?:1[6-9]|2\d|3[0-1])(?:\.\d{1,3}){2})(?:[1-9]\d?|1\d\d|2[01]\d|22[0-3])(?:\.(?:1?\d{1,2}|2[0-4]\d|25[0-5])){2}(?:\.(?:[1-9]\d?|1\d\d|2[0-4]\d|25[0-4]))|(?:(?:[a-z\u00a1-\uffff0-9]-*)*[a-z\u00a1-\uffff0-9]+)(?:\.(?:[a-z\u00a1-\uffff0-9]-*)*[a-z\u00a1-\uffff0-9]+)*(?:\.(?:[a-z\u00a1-\uffff]{2,})))(?::\d{2,5})?(?:\/\S*)?$/;
        if (regexp.test(str))
        {
          return true;
        }
        else
        {
          return false;
        }
}
//console.log(is_url("www.example.com"));

</script>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<script src="{{url('/')}}/admin_assets/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{url('/')}}/admin_assets/bootstrap/dist/js/bootstrap.min.js"></script>

{{-- admin_assets/js/adminlte.min.js never existed in this project (404 on local and demo), so the sidebar
     dropdowns (Home Page, International Page, Academy Resource) and the menu toggle did nothing.
     2026-12-07: the two AdminLTE behaviours the admin uses, written here instead of loading the missing file. --}}
<script>
(function ($) {
  // Sidebar dropdowns: click a .treeview link to open/close its .treeview-menu (one open at a time).
  $(document).on('click', '.sidebar-menu li.treeview > a', function (e) {
    e.preventDefault();
    var $li = $(this).parent(), $menu = $li.children('.treeview-menu');
    if ($li.hasClass('menu-open')) {
      $menu.slideUp(200, function () { $li.removeClass('menu-open'); });
    } else {
      $li.siblings('.treeview.menu-open').each(function () {
        var $o = $(this); $o.children('.treeview-menu').slideUp(200, function () { $o.removeClass('menu-open'); });
      });
      $li.addClass('menu-open'); $menu.slideDown(200);
    }
  });
  // An open submenu (inline display:block on its pages) also gets the open-arrow state.
  $('.sidebar-menu li.treeview').each(function () {
    if ($(this).children('.treeview-menu').css('display') === 'block') { $(this).addClass('menu-open'); }
  });
  // The sidebar scrolls on its own: bring the current page's item into view.
  var $active = $('.admin-sidebar > li.active').first(), $side = $('.main-sidebar');
  if ($active.length && $active.position().top > $side.height() - 80) {
    $side.scrollTop($active.position().top - $side.height() / 2);
  }
  // Add/edit forms have no breadcrumb in their views: build "Dashboard > <module> > <page title>" from the active sidebar item.
  var $hdr = $('.content-wrapper > .content-header');
  if ($hdr.length && !$hdr.find('.breadcrumb').length && $active.length) {
    var $link = $active.children('a'), title = $.trim($hdr.find('h1').first().text());
    var $bc = $('<ol class="breadcrumb"></ol>')
      .append($('<li></li>').append($('<a></a>').attr('href', '{{ url('/admin/dashboard') }}').html('<i class="fa fa-dashboard"></i> Dashboard')))
      .append($('<li></li>').append($('<a></a>').attr('href', $link.attr('href')).text($.trim($link.find('span').first().text()))));
    if (title && title !== $.trim($link.find('span').first().text())) { $bc.append($('<li class="active"></li>').text(title)); }
    $hdr.append($bc);
  }
  // Menu toggle (top-left ☰): collapse to icons on desktop, slide in/out on small screens.
  $(document).on('click', '[data-toggle="push-menu"]', function (e) {
    e.preventDefault();
    if ($(window).width() > 767) { $('body').toggleClass('sidebar-collapse'); }
    else { $('body').toggleClass('sidebar-open'); }
  });
})(jQuery);
</script>

<script src="{{url('/')}}/admin_assets/ckeditor/ckeditor.js"></script>
    
</body>
</html>
