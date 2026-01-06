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

		public $displayName = 'Modul';

		public function getAllModules()
    {
         $modules = $this->findAll();

         return $modules;
    }

}
