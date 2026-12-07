<?php
if(Session()->get('username')=="") {
    return redirect('login')->with(['warning' => 'Mohon maaf, Anda belum login']);
}
?>
@include('web_admin/layout/head')
@include('web_admin/layout/header')
@include('web_admin/layout/menu')
@include($content)
@include('web_admin/layout/footer')