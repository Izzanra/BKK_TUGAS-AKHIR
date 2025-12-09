<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cronjob extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    function bonusunilevel(){
        $today = date('Y-m-d');
        
        $date_start = date('Y-m-01') . ' 00:00:00';
        $date_end = date('Y-m-t').' 23:59:59';

        if($today == date('Y-m-t')){

            $getuser = $this->db->get('tb_users');
            
        foreach ($getuser->result() as $user) {
            $this->db->where('historiro_date BETWEEN "' . $date_start . '" AND "' . $date_end . '"');
            $this->db->where('historiro_touserid', $user->id);
              $cekro =  $this->db->get('tb_historiro');
              if($cekro->num_rows() > 0){
            $wallet = $this->usermodel->userWallet('withdrawal', $user->id);
            $walletpending = $this->walletmodel->walletAddressPending($wallet->wallet_address);

                $this->db->insert(
                    'tb_wallet_pending',
                    [
                        'w_pending_wallet_id'   => $wallet->wallet_id,
                        'w_pending_amount'      => $walletpending,
                        'w_pending_type'        => 'debit',
                        'w_pending_desc'        => 'Bonus Unilevel Bulan '.date('M Y'),
                        'w_pending_date_add'    => sekarang(),
                        'w_pending_ket'         => 'unilevel',
                        'w_pending_jenis'       => 'unilevel',
                        'w_pending_txid'        => hash('SHA256', random_string('alnum', 16)),
                    ]
                );
                $this->db->insert(
                    'tb_wallet_balance',
                    [
                        'w_balance_wallet_id'   => $wallet->wallet_id,
                        'w_balance_amount'      => $walletpending,
                        'w_balance_type'        => 'credit',
                        'w_balance_desc'        => 'Bonus Unilevel Bulan '.date('M Y'),
                        'w_balance_date_add'    => sekarang(),
                        'w_balance_ket'         => 'unilevel',
                        'w_balance_txid'        => hash('SHA256', random_string('alnum', 16)),
                        ]
                    );
                    
                    $this->walletmodel->autoWD($user->id, $walletpending, 'unilevel');
                }
            }
        }

    }

    function ultah(){
        $today = date('m-d');
        $datauser = $this->db->get('tb_users');
        foreach ($datauser->result() as $user) {
            $ultah = date('m-d', strtotime($user->user_ttl));
            if($today == $ultah){
            $msg = "🎉 Keluarga Besar LaQueen International mengucapkan\n\n🎂 Selamat Hari Ulang Tahun ke-" . (date('Y') - date('Y', strtotime($user->user_ttl))) . " kepada Bapak/Ibu {$user->user_fullname} 🎊\n\nSemoga diberi umur panjang, bermanfaat untuk sesama serta Sukses Dunia Akhirat 🤲\n\nBest Regards;\nLaQueen International Team\n🌐 ".base_url();
			$phone = indo_phone_format($user->user_phone);
			$this->usermodel->sendNotifWA($msg, $phone);

            }
        }


    }
}
