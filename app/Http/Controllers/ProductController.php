<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{


public function viewProducts()
{

$prod = [
//     [
//     'prodName' => 'keyboard',
//     'prodPrice' => '4500',
//     'prodDesc' => 'Dell gaming keyboard for pubgi lover',
// ],
//   [
//     'prodName' => 'mouse',
//     'prodPrice' => '400',
//     'prodDesc' => 'Dell gaming mouse for pubgi lover',
// ]
 'prodName' => 'keyboard',
    'prodPrice' => '4500',
    'prodDesc' => 'Dell gaming keyboard for pubgi lover',

];

return view('viewProducts',["prod" => $prod]);

}




}
