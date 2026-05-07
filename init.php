<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	return;
}

require_once __DIR__ . '/src/ChecklistSummary.php';
require_once __DIR__ . '/src/TaskDates.php';
require_once __DIR__ . '/src/CustomFields.php';

AddEventHandler(
	'main',
	'OnProlog',
	['BitrixExt\\TaskChecklistExport\\CustomFields', 'onProlog'],
	1
);

AddEventHandler(
	'main',
	'OnAfterEpilog',
	['BitrixExt\\TaskChecklistExport\\CustomFields', 'onAfterEpilog'],
	10000
);

AddEventHandler(
	'tasks',
	'OnTaskAdd',
	['BitrixExt\\TaskChecklistExport\\CustomFields', 'onTaskChange'],
	10000
);

AddEventHandler(
	'tasks',
	'OnTaskUpdate',
	['BitrixExt\\TaskChecklistExport\\CustomFields', 'onTaskChange'],
	10000
);
