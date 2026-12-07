@php
    // "APCA Programs" menu items (since 2026-12-07): published courses ticked "Show in menu" in
    // Admin > Manage Coursepage, in their menu order. Name = menu name, else the course title.
    $menuCourses = DB::table('courses')->where('status', 1)->where('show_in_menu', 1)
        ->orderBy('menu_order')->orderBy('id')->get(['slug', 'title', 'menu_title']);
@endphp
@foreach($menuCourses as $menuCourse)
                    <li><a class="dropdown-item" href="{{ url('/course/'.$menuCourse->slug) }}">{{ trim((string) $menuCourse->menu_title) !== '' ? trim($menuCourse->menu_title) : $menuCourse->title }}</a></li>
@endforeach
