<?php

namespace Plandalf\Elgg;

/** Administrator-defined placements for selected pages and profile widgets. */
final class Placement {
	public const DEFAULTS = [
		'kind' => 'off', 'host' => 'admin.plandalf.dev', 'mode' => 'live', 'always' => 'no',
		'checkout' => '', 'embed' => '', 'timer_paths' => '', 'link' => '', 'timer' => '', 'label' => 'Buy now', 'override' => '',
		'opens' => 'modal', 'shows' => 'inline', 'size' => 'standard', 'align' => 'left',
		'class' => 'elgg-button elgg-button-submit',
	];

	private static bool $used = false;

	private static bool $sent = false;

	/**
	 * Read only known, scalar plugin settings.
	 *
	 * @return array
	 */
	public static function settings(): array {
		$result = [];
		foreach (self::DEFAULTS as $key => $default) {
			$value = elgg_get_plugin_setting($key, 'plandalf', $default);
			$result[$key] = is_string($value) ? $value : '';
		}

		return $result;
	}

	/**
	 * Match exact site-relative paths, ignoring query strings.
	 *
	 * @param string $url   Current URL
	 * @param string $base  Site root
	 * @param string $paths Newline-separated paths
	 *
	 * @return bool
	 */
	public static function matches(string $url, string $base, string $paths): bool {
		$root = rtrim((string) parse_url($base, PHP_URL_PATH), '/');
		$path = parse_url($url, PHP_URL_PATH);
		if (!$path || !str_starts_with($path, $root . '/')) {
			return false;
		}

		return in_array(substr($path, strlen($root)), array_map('trim', explode("\n", $paths)), true);
	}

	/**
	 * Assemble markup with a per-element mode override.
	 *
	 * @param array $config Plugin settings
	 *
	 * @return string
	 */
	public static function markup(array $config): string {
		$config += self::DEFAULTS;
		if (!Markup::host($config['host']) || $config['kind'] === 'off') {
			return '';
		}

		$config['frame'] = $config['kind'] === 'timer' ? $config['shows'] : $config['opens'];
		$default = $config['mode'];
		$config['mode'] = $config['override'];
		return Markup::render($config['kind'], $config, $default);
	}

	/**
	 * Reject invalid settings before core writes metadata.
	 *
	 * @param \Elgg\Event $event Elgg event
	 *
	 * @return ?bool
	 */
	public static function validate(\Elgg\Event $event): ?bool {
		if (get_input('plugin_id') !== 'plandalf') {
			return null;
		}

		$params = (array) get_input('params');
		if (!elgg_is_admin_logged_in() || array_diff_key($params, self::DEFAULTS) || count(array_filter($params, 'is_string')) !== count($params)) {
			return false;
		}

		$config = $params + self::settings();
		foreach (self::kinds($config) as $kind) {
			if (self::markup(['kind' => $kind] + $config) === '') {
				elgg_register_error_message(elgg_echo('plandalf:invalid'));
				return false;
			}
		}

		if (!Markup::host($config['host'])) {
			elgg_register_error_message(elgg_echo('plandalf:invalid'));
			return false;
		}

		return null;
	}

	/**
	 * Reject direct add requests even when a member can edit a layout.
	 *
	 * @param \Elgg\Event $event Elgg event
	 *
	 * @return ?bool
	 */
	public static function allowWidget(\Elgg\Event $event): ?bool {
		if (get_input('handler') !== 'plandalf') {
			return null;
		}

		$owner = get_entity((int) get_input('page_owner_guid'));
		return elgg_is_admin_logged_in() && $owner instanceof \ElggUser && $owner->isAdmin() ? null : false;
	}

	/**
	 * Keep the public widget definition available for existing admin profiles.
	 *
	 * @param \Elgg\Event $event Elgg event
	 *
	 * @return array
	 */
	public static function available(\Elgg\Event $event): array {
		$types = $event->getValue();
		$owner = $event->getParam('container') ?? elgg_get_page_owner_entity();
		if (!$owner instanceof \ElggUser || !$owner->isAdmin()) {
			unset($types['plandalf']);
		}

		return $types;
	}

	/**
	 * Collect enabled kinds for validation or for the requested page.
	 *
	 * @param array   $config Plugin settings
	 * @param ?string $url    Current URL
	 * @param string  $base   Site root
	 *
	 * @return array
	 */
	public static function kinds(array $config, ?string $url = null, string $base = ''): array {
		$result = [];
		if ($url === null && $config['kind'] !== 'off') {
			$result[] = $config['kind'];
		}

		foreach (['checkout' => 'checkout', 'embed' => 'embed', 'timer_paths' => 'timer'] as $key => $kind) {
			$paths = trim($config[$key]);
			if ($paths !== '' && ($url === null || self::matches($url, $base, $paths))) {
				$result[] = $kind;
			}
		}

		return array_unique($result);
	}

	/**
	 * Render each selected kind at most once per request.
	 *
	 * @param bool $widget Whether rendering the profile widget
	 *
	 * @return string
	 */
	public static function render(bool $widget = false): string {
		static $shown = [];
		if (elgg_in_context('admin')) {
			return '';
		}

		$config = self::settings();
		$kinds = $widget ? [$config['kind']] : self::kinds($config, elgg_get_current_url(), elgg_get_site_url());
		$html = '';
		foreach (array_diff($kinds, $shown) as $kind) {
			$html .= self::markup(['kind' => $kind] + $config);
			$shown[] = $kind;
		}

		self::$used = self::$used || $html !== '';
		return $html;
	}

	/**
	 * Emit a single async SDK tag at the foot of the document.
	 *
	 * @return string
	 */
	public static function script(): string {
		$config = self::settings();
		if (self::$sent || elgg_in_context('admin') || (!self::$used && $config['always'] !== 'yes') || !Markup::host($config['host'])) {
			return '';
		}

		self::$sent = true;
		return elgg_format_element('script', ['async' => true, 'src' => 'https://' . $config['host'] . '/js/plandalf-sdk.js'], '');
	}
}
