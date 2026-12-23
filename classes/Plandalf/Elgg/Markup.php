<?php

namespace Plandalf\Elgg;

/** Validate inputs and escape Checkout and timer markup. */
final class Markup {

	public const MODES = ['live' => 'Live', 'test' => 'Test'];
	public const OPEN = [
		'modal' => 'Centred box', 'slideout' => 'Panel from the side',
		'bottom' => 'Sheet from the bottom', 'fullscreen' => 'Full screen',
	];
	public const SHOW = [
		'inline' => 'In the page', 'bar' => 'Floating bar', 'banner' => 'Strip at the top of the page',
	];
	public const SIZE = [
		'standard' => 'Standard', 'compact' => 'Compact', 'wide' => 'Wide', 'fullscreen' => 'Full screen',
	];
	public const ALIGN = ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right'];

	/**
	 * Check a Plandalf hostname.
	 *
	 * @param ?string $host Shop hostname
	 *
	 * @return bool
	 */
	public static function host(?string $host): bool {
		return strlen($host ?? '') <= 253 && str_ends_with(strtolower($host ?? ''), '.plandalf.dev')
			&& filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
	}

	/**
	 * Validate an element slug.
	 *
	 * @param string $input Candidate slug
	 *
	 * @return string
	 */
	private static function _slug(string $input): string {
		return preg_match('/^[a-zA-Z0-9_-]+$/D', $input) ? $input : '';
	}

	/**
	 * Build the requested element.
	 *
	 * @param string  $kind    Element kind
	 * @param array   $args    Element options
	 * @param ?string $default Site mode
	 *
	 * @return string
	 */
	public static function render(string $kind, array $args, ?string $default = null): string {
		$args = array_filter($args, 'is_string');
		$mode = $args['mode'] ?? '';
		$mode = isset(self::MODES[$mode]) ? $mode : ($default === 'test' ? 'test' : 'live');
		$link = trim($args['link'] ?? '');
		if (preg_match('~^https?://~i', $link)) {
			$link = filter_var($link, FILTER_VALIDATE_URL) && parse_url($link, PHP_URL_USER) === null ? basename((string) parse_url($link, PHP_URL_PATH)) : '';
		}

		$slug = self::_slug($link);
		$timer = self::_slug(trim($args['timer'] ?? ''));
		$frame = $args['frame'] ?? '';
		if ($kind === 'timer') {
			$frame = isset(self::SHOW[$frame]) ? $frame : 'inline';
			return $timer !== '' ? "<div data-plandalf-promo=\"$timer\" data-plandalf-frame=\"$frame\"></div>" : '';
		}

		if (!in_array($kind, ['checkout','embed'], true) || $slug === '' || ($kind === 'checkout' && $timer === '' && !empty($args['timer']))) {
			return '';
		}

		if ($kind === 'embed') {
			return "<div style=\"isolation: isolate; width: 100%; margin:1em 0\" data-plandalf-mount=\"$slug\" data-plandalf-mode=\"$mode\"></div>";
		}

		$frame = isset(self::OPEN[$frame]) ? $frame : 'modal';
		$size = $args['size'] ?? '';
		$size = isset(self::SIZE[$size]) ? $size : 'standard';
		$align = $args['align'] ?? '';
		$align = isset(self::ALIGN[$align]) ? $align : 'left';
		$class = htmlspecialchars(trim($args['class'] ?? 'elgg-button elgg-button-submit'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		$label = htmlspecialchars(trim($args['label'] ?? '') ?: 'Buy now', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		return "<div style=\"margin:1em 0; text-align: $align\"><button type=\"button\""
			. ($class !== '' ? " class=\"$class\"" : '')
			. ' style="float:none;width:auto;height:auto;line-height:1.4;background:#12645d;color:white;padding:.7em 1.3em;border:0;border-radius:4px;cursor:pointer"'
			. " data-plandalf-present=\"$slug\" data-plandalf-mode=\"$mode\" data-plandalf-frame=\"$frame\" data-plandalf-size=\"$size\"" . ($timer !== '' ? " data-plandalf-apply-promo=\"$timer\"" : '')
			. ">$label</button></div>";
	}
}
