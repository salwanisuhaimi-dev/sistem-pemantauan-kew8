<?php

/**
 *
 */
class Mail extends Model
{
		protected $allowedColumns = [
    	'user_id',
      'recipient_id',
    	'transaction_id',
    	'file_id',
    	'post',
    	'is_read',
      'datetime'
    ];

		public $displayName = 'Mel';

    protected $beforeInsert = [
			'make_mail_id',
			'make_user_id',
		];

	public function make_mail_id($data)
    {
        $data['mail_id'] = "MA" . rand();
        return $data;
    }
    public function make_user_id($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['user_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

}
