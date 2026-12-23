<?php

$widget = elgg_extract('entity', $vars);
$owner = $widget instanceof ElggWidget ? $widget->getOwnerEntity() : null;
if ($owner instanceof ElggUser && $owner->isAdmin()) {
	echo \Plandalf\Elgg\Placement::render(true);
}
