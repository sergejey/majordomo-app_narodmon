<?php

$dictionary = array(
	'APP_NARODMON_TITLE' => 'Народний моніторинг',
	'APP_NARODMON_DESC' => 'Цей застосунок призначений для налаштування автоматичного надсилання даних температури й тиску до проєкту <a href="http://narodmon.ru" target=_blank>"Народний моніторинг"</a>',
	'APP_NARODMON_LAST_SEND' => 'Останнє надсилання',
	'APP_NARODMON_SENT' => 'Надіслано',
	'APP_NARODMON_RESPONSE' => 'Відповідь:',
	'APP_NARODMON_SEND_AGAIN' => 'Надіслати повторно',
	'APP_NARODMON_SETTINGS' => 'Налаштування',
	'APP_NARODMON_SERVER_MAC' => 'Унікальний MAC(ID) сервера:',
	'APP_NARODMON_SERVER_MAC_HINT' => '(використовується для ідентифікації джерела даних)',
	'APP_NARODMON_SERVER_NAME' => 'Назва NAME сервера:',
	'APP_NARODMON_OPTIONAL' => '(необов’язково)',
	'APP_NARODMON_TEMP_ID' => 'MAC(ID) датчика температури:',
	'APP_NARODMON_TEMP_LINKED' => 'Джерело показників температури:',
	'APP_NARODMON_LINKED_HINT' => '(пов’язана властивість у вигляді object.property)',
	'APP_NARODMON_PRESS_ID' => 'MAC(ID) датчика тиску:',
	'APP_NARODMON_PRESS_LINKED' => 'Джерело показників тиску:',
	'APP_NARODMON_PRESS_LINKED_HINT' => '(необов’язково, пов’язана властивість у вигляді object.property)',
	'APP_NARODMON_SEND_EVERY' => 'Надсилати показники кожні:',
	'APP_NARODMON_MINUTES' => 'хвилин',
	'APP_NARODMON_LOG_SENDING_DATA' => 'Надсилання даних на narodmon.ru',
	'APP_NARODMON_LOG_RUNNING' => 'запущено %s',
	'APP_NARODMON_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
