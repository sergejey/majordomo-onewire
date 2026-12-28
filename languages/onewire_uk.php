<?php

$dictionary = array(
	'ONEWIRE_ROWS' => 'Рядків',
	'ONEWIRE_COLS' => 'Стовпців',
	'ONEWIRE_DISPLAYS' => 'Дисплеї',
	'ONEWIRE_NEXT_CHECK' => 'Наступна перевірка',
	'ONEWIRE_OWFS_SETUP_1' => 'Налаштуйте',
	'ONEWIRE_OWFS_SETUP_2' => 'параметри сервера в /config.php',
	'ONEWIRE_FOR_EXAMPLE' => 'Для прикладу:',
	'ONEWIRE_SELECT' => 'Виберіть...',
	'ONEWIRE_SEC_SHORT' => 'с.',
	'ONEWIRE_DISPLAY_STARTING' => 'Запуск...',
	'ONEWIRE_LOG_CHECKING_DEVICE' => 'Перевірка пристрою: %s',
	'ONEWIRE_LOG_UPDATING_DISPLAY' => 'Оновлення дисплея: %s',
	'ONEWIRE_LOG_ERROR_ACTION_CODE' => 'Помилка в коді дії 1-wire: %s',
	'ONEWIRE_LOG_ERROR_EXCEPTION' => 'Помилка: виняток %s, %s.',
	'ONEWIRE_LOG_ERROR_CODE' => 'Помилка в коді: %s',
	'ONEWIRE_LOG_CYCLE_START' => 'запущено',
	'ONEWIRE_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
