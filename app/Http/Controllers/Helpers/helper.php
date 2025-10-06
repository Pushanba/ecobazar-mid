<?php

use Illuminate\Foundation\Testing\WithFaker;

function getProfileImage($name = null ){
    $name = $name ?? auth()->user()->name;
    return "https://api.dicebear.com/9.x/initials/svg?seed=$name";
}


function getActivelink($routename){

    return request()->routeIs($routename) ? 'side-menu--active side-menu-open' : '';
}

function breadcrum(){
    $url = request()->url();
 $urlArray = str($url)->explode('8000/');
 $path = str($urlArray[1])->replace('/', ' - ');


}


function genaralStatus($status,$href ="#"){
if($status == 0){

    return '<a href=" '.$href.' " class="btn btn-sm btn-danger ">in-Active</a>';

} else if ($status == 1){

    return '<a href=" '.$href.' " class="btn btn-sm btn-success ">Active</a>';

}
}


function getImg($src){
    if($src){
        return asset('storage/'.$src);

    } else {
        return asset('frontend/img/placeholder.jpg');
    }
}
