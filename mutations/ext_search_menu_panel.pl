# EXT_search_menu_panel: Whoever opens no panel searches its menus.
s#if \(!request::can_open_panel\(\$scope\)\) \{#if (false) {#s;
