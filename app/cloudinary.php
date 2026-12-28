<?php
declare(strict_types=1);
use Cloudinary\Cloudinary;
function cloudinary_client():Cloudinary{$c=envv('CLOUDINARY_CLOUD_NAME');$k=envv('CLOUDINARY_API_KEY');$s=envv('CLOUDINARY_API_SECRET');if(!$c||!$k||!$s)throw new RuntimeException('Cloudinary is not configured');return new Cloudinary(['cloud'=>['cloud_name'=>$c,'api_key'=>$k,'api_secret'=>$s]]);}
