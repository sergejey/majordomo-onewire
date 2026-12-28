<?php

$dictionary = array(
	'ONEWIRE_ROWS' => 'Rows',
	'ONEWIRE_COLS' => 'Columns',
	'ONEWIRE_DISPLAYS' => 'Displays',
	'ONEWIRE_NEXT_CHECK' => 'Next check',
	'ONEWIRE_OWFS_SETUP_1' => 'Please set up',
	'ONEWIRE_OWFS_SETUP_2' => 'server details in /config.php',
	'ONEWIRE_FOR_EXAMPLE' => 'For example:',
	'ONEWIRE_SELECT' => 'Select...',
	'ONEWIRE_SEC_SHORT' => 's.',
	'ONEWIRE_DISPLAY_STARTING' => 'Starting...',
	'ONEWIRE_LOG_CHECKING_DEVICE' => 'Checking device: %s',
	'ONEWIRE_LOG_UPDATING_DISPLAY' => 'Updating display: %s',
	'ONEWIRE_LOG_ERROR_ACTION_CODE' => 'Error in 1-wire action code: %s',
	'ONEWIRE_LOG_ERROR_EXCEPTION' => 'Error: exception %s, %s.',
	'ONEWIRE_LOG_ERROR_CODE' => 'Error in code: %s',
	'ONEWIRE_LOG_CYCLE_START' => 'running',
	'ONEWIRE_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
