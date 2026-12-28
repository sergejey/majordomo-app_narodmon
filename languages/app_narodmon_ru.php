<?php

$dictionary = array(
	'APP_NARODMON_TITLE' => 'Народный мониторинг',
	'APP_NARODMON_DESC' => 'Данное приложение предназначено для настройки автоматической отправки данных температуры и давления в проект <a href="http://narodmon.ru" target=_blank>"Народный мониторинг"</a>',
	'APP_NARODMON_LAST_SEND' => 'Последняя отправка',
	'APP_NARODMON_SENT' => 'Отправлено',
	'APP_NARODMON_RESPONSE' => 'Ответ:',
	'APP_NARODMON_SEND_AGAIN' => 'Отправить повторно',
	'APP_NARODMON_SETTINGS' => 'Настройка',
	'APP_NARODMON_SERVER_MAC' => 'Уникальный MAC(ID) сервера:',
	'APP_NARODMON_SERVER_MAC_HINT' => '(используется для идентификации источника данных)',
	'APP_NARODMON_SERVER_NAME' => 'Название NAME сервера:',
	'APP_NARODMON_OPTIONAL' => '(опционально)',
	'APP_NARODMON_TEMP_ID' => 'MAC(ID) датчика температуры:',
	'APP_NARODMON_TEMP_LINKED' => 'Источник показаний температуры:',
	'APP_NARODMON_LINKED_HINT' => '(связанное свойство в виде object.property)',
	'APP_NARODMON_PRESS_ID' => 'MAC(ID) датчика давления:',
	'APP_NARODMON_PRESS_LINKED' => 'Источник показаний давления:',
	'APP_NARODMON_PRESS_LINKED_HINT' => '(опционально, связанное свойство в виде object.property)',
	'APP_NARODMON_SEND_EVERY' => 'Отправлять показания каждые:',
	'APP_NARODMON_MINUTES' => 'минут',
	'APP_NARODMON_LOG_SENDING_DATA' => 'Отправка данных на narodmon.ru',
	'APP_NARODMON_LOG_RUNNING' => 'запущен %s',
	'APP_NARODMON_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
