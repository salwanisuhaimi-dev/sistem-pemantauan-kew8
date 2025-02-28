<?php

/**
 *
 */
class Module extends Model
{
		protected $allowedColumns = [
    	'id',
      'name',
      'link',
			'icon_link'
    ];

		public function getAllModules() {
        $module = new Module();
				$modules = $module->findAll();
        return $modules;
    }

}
