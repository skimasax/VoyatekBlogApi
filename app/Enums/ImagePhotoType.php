<?php
namespace App\Enums;

use App\Traits\EnumOptions;

enum ImagePhotoType:string
{
    use EnumOptions;
// set the sameday delivery as in the database

    case BLOG_IMAGE            = 'blog/images/';

	public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}
