<?php
namespace xqkeji\app\base\form\element;
use xqkeji\form\element\Vary;
use xqkeji\App;
/**
 * 按站点后台 captcha_type 挑选本次生效的验证码元素：0=无、1=图像、2=滑块、3=点击。
 * 这套数字口径的出处是框架的 xqkeji\captcha\verify\CaptchaType 与后台那个单选框的 items 顺序，
 * 三处必须一致；本类只管「类型 → 表单元素」这一段，能不能提交、怎么校验全在框架侧。
 * 各 app 的表单一律用 @Captcha 引用本类（@ 记号固定解析到 base 包的 form/element），
 * 不要在自己模块里再抄一份选择器——抄一份就会和后台单选框的顺序各自漂移。
 * 返回空数组表示站点关了验证码：Vary 走取消通道，字段不渲染也不校验。
 */
class Captcha extends Vary
{
	protected $name='captcha';
	// 校验消息里的字段名取的是元素的 $text（框架 AbstractValidator::prepareLabel 不查语言文件），
	// 空串就回落成英文元素名。Vary 的 renderElement 只渲染内层元素，这里不会多出一行标题。
	protected $text='验证码';
	protected function pick() : array
	{
		$type = (int) App::c("admin_config", "captcha_type", 1);

		return match ($type) {
			0 => [],
			2 => ['@SlideCaptcha', 'vt' => ['$required', '$SlideCaptcha']],
			3 => ['@ClickCaptcha', 'vt' => ['$required', '$ClickCaptcha']],
			default => ['@ImageCaptcha', 'vt' => ['$required','$ImageCaptcha']],
		};
	}
}
