<?php
use Plandalf\Elgg\Markup;
use Plandalf\Elgg\Placement;

require 'classes/Plandalf/Elgg/Markup.php';
require 'classes/Plandalf/Elgg/Placement.php';
class FakeEvent {
	public function getParam($key) { return $GLOBALS['owner']; }
	public function getValue() { return ['plandalf'=>true,'other'=>true]; }
}
class_alias(FakeEvent::class, 'Elgg\\Event');
class ElggUser {
	public function __construct(private bool $admin) {}
	public function isAdmin() { return $this->admin; }
}
function elgg_is_admin_logged_in() { return $GLOBALS['admin']; }
function elgg_get_plugin_setting($key, $id, $default) { return $GLOBALS['settings'][$key] ?? $default; }
function elgg_in_context($ctx) { return false; }
function elgg_get_current_url() { return 'https://example.org/school/buy?a=1'; }
function elgg_get_site_url() { return 'https://example.org/school/'; }
function elgg_format_element($tag,$attrs,$content) { return $attrs['async'] ? $attrs['src'] : ''; }
function elgg_echo($key) { return $key; }
function elgg_register_error_message($message) {}
function get_input($key) { return $GLOBALS['request'][$key] ?? null; }
function get_entity($id) { return $GLOBALS['owner']; }
function check($ok) {
	if (!$ok) {
		throw new RuntimeException('Assertion failed at line ' . debug_backtrace()[0]['line']);
	}
}
check(Markup::host('admin.plandalf.dev'));
foreach (['plandalf.dev','a.plandalf.dev.evil','x".plandalf.dev','-x.plandalf.dev'] as $host) {
	check(!Markup::host($host));
}
foreach (['', 'x"<', 'https://example.org/', 'https://user@example.org/shop'] as $link) {
	check(Markup::render('checkout', compact('link')) === '');
}
check(Markup::render('timer', ['timer'=>'<bad>']) === '');
check(Markup::render('checkout', ['link'=>'x','timer'=>'"']) === '');
$html = Markup::render('checkout', ['link'=>'https://example.org/c/shop/?test=1', 'label'=>'<bad>', 'class'=>'" onclick="', 'timer'=>'spring', 'align'=>'center'], 'test');
foreach (['present="shop"', 'mode="test"', 'apply-promo="spring"', '&lt;bad&gt;', 'text-align: center', '&quot;'] as $expected) {
	check(strpos($html, $expected) !== false);
}
foreach (Markup::OPEN as $frame => $label) {
	check(strpos(Markup::render('checkout', ['link'=>'x','frame'=>$frame]), 'frame="'.$frame.'"') !== false);
}
foreach (Markup::SHOW as $frame => $label) {
	check(strpos(Markup::render('timer', ['timer'=>'x','frame'=>$frame]), 'frame="'.$frame.'"') !== false);
}
check(strpos(Markup::render('embed', ['link'=>'x']), 'mount="x"') !== false);

$event = new FakeEvent();
$owner = new ElggUser(false);
$admin = false;
$request = ['handler'=>'plandalf','page_owner_guid'=>1,'plugin_id'=>'plandalf','params'=>[]];
check(Placement::allowWidget($event) === false);
check(Placement::validate($event) === false);
check(Placement::available($event) === ['other'=>true]);
$owner = new ElggUser(true);
check(Placement::allowWidget($event) === false);
$admin = true;
check(Placement::allowWidget($event) === null);
check(Placement::validate($event) === null);
foreach ([['checkout'=>'/buy'],['timer_paths'=>'/time'],['host'=>'evil.com'],['mode'=>[]]] as $bad) {
	$request['params'] = $bad;
	check(Placement::validate($event) === false);
}
$settings = ['checkout'=>"/other\n/buy",'embed'=>'/course','timer_paths'=>'/time','link'=>'course','timer'=>'spring'];
check(Placement::script() === '');
foreach (['/course'=>'embed','/time'=>'timer','/buy'=>'checkout','/plain'=>null] as $path=>$kind) {
	$kinds = Placement::kinds(Placement::settings(), 'https://example.org/school'.$path, elgg_get_site_url());
	check(array_values($kinds) === ($kind ? [$kind] : []));
}
check(str_contains(Placement::render(), 'present="course"'));
check(Placement::render() === '');
check(Placement::script() === 'https://admin.plandalf.dev/js/plandalf-sdk.js');
check(Placement::script() === '');
$manifest = require 'elgg-plugin.php';
check(unserialize(serialize($manifest)) === $manifest);
echo "Passed\n";
