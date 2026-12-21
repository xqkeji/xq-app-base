<?php
namespace xqkeji\app\base\form\element;
use xqkeji\form\element\Scope as BaseScope;
class Scope extends BaseScope
{
    protected $name = 'scope';
    protected $text = '数据授权';
    protected $attrs = [
        'class' => 'form-control',
    ];
    protected $template = '@scope';
	public function getMissedValue()
	{
		return [];
	}
}