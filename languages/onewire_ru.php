<?php

$dictionary = array(
	'ONEWIRE_ROWS' => 'Строк',
	'ONEWIRE_COLS' => 'Колонок',
	'ONEWIRE_DISPLAYS' => 'Дисплеи',
	'ONEWIRE_NEXT_CHECK' => 'Следующая проверка',
	'ONEWIRE_OWFS_SETUP_1' => 'Настройте',
	'ONEWIRE_OWFS_SETUP_2' => 'параметры сервера в /config.php',
	'ONEWIRE_FOR_EXAMPLE' => 'Для примера:',
	'ONEWIRE_SELECT' => 'Выберите...',
	'ONEWIRE_SEC_SHORT' => 'с.',
	'ONEWIRE_DISPLAY_STARTING' => 'Запуск...',
	'ONEWIRE_LOG_CHECKING_DEVICE' => 'Проверка устройства: %s',
	'ONEWIRE_LOG_UPDATING_DISPLAY' => 'Обновление дисплея: %s',
	'ONEWIRE_LOG_ERROR_ACTION_CODE' => 'Ошибка в коде действия 1-wire: %s',
	'ONEWIRE_LOG_ERROR_EXCEPTION' => 'Ошибка: исключение %s, %s.',
	'ONEWIRE_LOG_ERROR_CODE' => 'Ошибка в коде: %s',
	'ONEWIRE_LOG_CYCLE_START' => 'запущен',
	'ONEWIRE_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
