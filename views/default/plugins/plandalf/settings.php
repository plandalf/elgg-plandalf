<?php

use Plandalf\Elgg\Markup;
use Plandalf\Elgg\Placement;

$config = Placement::settings();
$choices = [
	'kind' => [
		'off' => elgg_echo('plandalf:off'),
		'checkout' => elgg_echo('plandalf:buy'),
		'embed' => elgg_echo('plandalf:inline'),
		'timer' => elgg_echo('plandalf:deadline'),
	],
	'opens' => Markup::OPEN,
	'shows' => Markup::SHOW,
	'size' => Markup::SIZE,
	'align' => Markup::ALIGN,
	'mode' => Markup::MODES,
	'override' => ['' => elgg_echo('plandalf:default')] + Markup::MODES,
	'always' => ['no' => elgg_echo('option:no'), 'yes' => elgg_echo('option:yes')],
];

foreach (['kind', 'link', 'timer', 'label', 'opens', 'shows', 'size', 'align', 'class', 'override',
	'checkout', 'embed', 'timer_paths', 'host', 'mode', 'always'] as $key) {
	$field = [
		'#type' => 'text',
		'#label' => elgg_echo("plandalf:{$key}"),
		'name' => "params[{$key}]",
		'value' => $config[$key],
	];
	if (isset($choices[$key])) {
		$field['#type'] = 'select';
		$field['options_values'] = $choices[$key];
	}

	if (in_array($key, ['link', 'timer', 'override'], true)) {
		$field['#help'] = elgg_echo("plandalf:{$key}:help");
	}

	if (in_array($key, ['checkout', 'embed', 'timer_paths'], true)) {
		$field['#type'] = 'plaintext';
		$field['rows'] = 3;
		$field['#help'] = elgg_echo('plandalf:paths');
	}

	echo elgg_view_field($field);
}

echo elgg_view('input/hidden', ['name' => 'flush_cache', 'value' => 1]);
