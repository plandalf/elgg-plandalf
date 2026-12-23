<?php

use Plandalf\Elgg\Placement;

return [
	'plugin' => [
		'name' => 'Plandalf',
		'version' => '1.0.0',
		'activate_on_install' => true,
	],
	'view_extensions' => [
		'page/layouts/elements/content' => ['plandalf/page' => []],
		'page/elements/foot' => ['plandalf/script' => []],
	],
	'widgets' => [
		'plandalf' => ['context' => ['profile']],
	],
	'events' => [
		'action:validate' => [
			'plugins/settings/save' => [Placement::class . '::validate' => []],
			'widgets/add' => [Placement::class . '::allowWidget' => []],
		],
		'handlers' => [
			'widgets' => [Placement::class . '::available' => []],
		],
	],
];
