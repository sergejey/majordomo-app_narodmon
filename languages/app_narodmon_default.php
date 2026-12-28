<?php

$dictionary = array(
	'APP_NARODMON_TITLE' => 'Narodny monitoring',
	'APP_NARODMON_DESC' => 'This app is used to configure automatic sending of temperature and pressure data to the <a href="http://narodmon.ru" target=_blank>Narodny monitoring</a> project',
	'APP_NARODMON_LAST_SEND' => 'Last sending',
	'APP_NARODMON_SENT' => 'Sent',
	'APP_NARODMON_RESPONSE' => 'Response:',
	'APP_NARODMON_SEND_AGAIN' => 'Send again',
	'APP_NARODMON_SETTINGS' => 'Settings',
	'APP_NARODMON_SERVER_MAC' => 'Unique server MAC(ID):',
	'APP_NARODMON_SERVER_MAC_HINT' => '(used to identify the data source)',
	'APP_NARODMON_SERVER_NAME' => 'Server NAME:',
	'APP_NARODMON_OPTIONAL' => '(optional)',
	'APP_NARODMON_TEMP_ID' => 'Temperature sensor MAC(ID):',
	'APP_NARODMON_TEMP_LINKED' => 'Temperature reading source:',
	'APP_NARODMON_LINKED_HINT' => '(linked property in object.property form)',
	'APP_NARODMON_PRESS_ID' => 'Pressure sensor MAC(ID):',
	'APP_NARODMON_PRESS_LINKED' => 'Pressure reading source:',
	'APP_NARODMON_PRESS_LINKED_HINT' => '(optional, linked property in object.property form)',
	'APP_NARODMON_SEND_EVERY' => 'Send readings every:',
	'APP_NARODMON_MINUTES' => 'minutes',
	'APP_NARODMON_LOG_SENDING_DATA' => 'Sending data to narodmon.ru',
	'APP_NARODMON_LOG_RUNNING' => 'running %s',
	'APP_NARODMON_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
