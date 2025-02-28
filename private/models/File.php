<?php 

/**
 * 
 */
class File extends Model
{
	
	protected $allowedColumns = [
        'id',
        'file_id',
    	'transaction_id',
    	'penyedia_id',
    	'tarikh_disediakan',
    	'penyemak_id',
    	'tarikh_disemak',
    	'pengesah_id',
    	'tarikh_disahkan',
    	'kategori',
    	'tarikh_hantar_dari_s',
    	'tarikh_terima_kewangan',
    	'tarikh_agihan_fail',
    	'pic_sektor_w_id',
    	'tarikh_selesai_proses',
    	'bulan_larian_gaji',
    	'tarikh_kembali_fail',
    	'catatan',
        'kuiri',
        'tarikh_kuiri'
    ];

    protected $beforeInsert = [
        'make_penyedia',
    ];

    protected $afterSelect = [
        'get_transaction',
        'get_penyemak',
        'get_penyedia',
        'get_pengesah',
        'get_pic_sektor_w'
    ];

    public function make_penyedia($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['penyedia_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

    public function get_transaction($data)
    {
        
        $transaction = new Transaction();
        foreach ($data as $key => $row) {
            // code...
            $result = $transaction->where('transaction_id',$row->transaction_id);
            $data[$key]->transaction = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

    public function get_pengesah($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            $result = $user->where('user_id', $row->pengesah_id);
            $data[$key]->pengesah = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

    public function get_penyemak($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            $result = $user->where('user_id', $row->penyemak_id);
            $data[$key]->penyemak = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

    public function get_penyedia($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            $result = $user->where('user_id', $row->penyedia_id);
            $data[$key]->penyedia = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

    public function get_pic_sektor_w($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            $result = $user->where('user_id', $row->pic_sektor_w_id);
            $data[$key]->pic_sektor_w = is_array($result) ? $result[0] : false;
        }
       
        return $data;
    }

    
}