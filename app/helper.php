<?php

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;


function allBanners()
{
    $allBanners =App\Models\Banner::whereStatus(1)->orderby('id','asc')->get();
    return $allBanners;
}

function configGeneral() {
	return App\Models\ConfigGeneral::first();
}

?>
