<?php
namespace xqkeji\app\base\form\element;
use xqkeji\form\element\ImageCaptcha as BaseCaptcha;
class ImageCaptcha extends BaseCaptcha
{
    protected $name = 'image-captcha';
    protected $text = '图像码';

    protected $attrs=[
		'style'=>'flex: 1 1 auto;min-width: 0;width: auto;',
	];
    protected $vt = [
        '$required',
        '$ImageCaptcha',
    ];
    protected $template = '@row';
}