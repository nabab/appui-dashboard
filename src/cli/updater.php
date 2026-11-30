<?php
/** @var bbn\Mvc\Controller $ctrl */

use bbn\X;

X::adump('Hello from the updater...');
$appui = new \bbn\Appui();
$pref = new \bbn\User\Preferences($appui->getDb());
$perm = new \bbn\User\Permissions($ctrl->db);
if ($res = $appui->updateDashboard()) {
  echo $res . ' ' . _('changes made') . PHP_EOL;
}
