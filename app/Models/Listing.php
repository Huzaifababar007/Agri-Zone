<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{

    protected $fillable = [ 'user_id', 'product_title', 'product_description', 'product_image', 'product_price', 'product_type', 'status'];



}