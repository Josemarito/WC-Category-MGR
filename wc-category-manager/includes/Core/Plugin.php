<?php
namespace WCCM\Core;
use WCCM\Admin\Dashboard;
class Plugin{
 public function boot(){ if(is_admin()) new Dashboard(); }
}
