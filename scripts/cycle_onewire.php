<?php

chdir(dirname(__FILE__) . '/../');

include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");

set_time_limit(0);

// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
 
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");

$ctl = new control_modules();

if (!defined('ONEWIRE_SERVER'))
   exit;

include_once(DIR_MODULES . 'onewire/onewire.class.php');
$onewire_lang = defined('SETTINGS_SITE_LANGUAGE') ? SETTINGS_SITE_LANGUAGE : '';
if ($onewire_lang && file_exists(ROOT . 'languages/onewire_' . $onewire_lang . '.php')) {
    include_once(ROOT . 'languages/onewire_' . $onewire_lang . '.php');
}
if (file_exists(ROOT . 'languages/onewire_default.php')) {
    include_once(ROOT . 'languages/onewire_default.php');
}
$onw = new onewire();

echo date("H:i:s") . " " . $onw->t('ONEWIRE_LOG_CYCLE_START', 'running') . " " . basename(__FILE__) . PHP_EOL;

while (1)
{
   setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);

   // check all 1wire devices
   $onw->updateDevices();
   $onw->updateDisplays();
  
   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      $db->Disconnect();
      exit;
   }

   sleep(1);
}

DebMes(sprintf($onw->t('ONEWIRE_LOG_CYCLE_CLOSED', 'Unexpected close of cycle: %s'), basename(__FILE__)));

