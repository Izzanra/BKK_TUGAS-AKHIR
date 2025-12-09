<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Administrator extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();

		if (!$this->ion_auth->is_admin()) :
			redirect('login', 'refresh');
		endif;

		if (userdata()->id != 1) {
			redirect('dashboard', 'refresh');
		}
	}

	function index($filename = 'dashboard')
	{
		$data = array();

		if (!file_exists(APPPATH . 'modules/administrator/views/' . $filename . '.php')) {
			show_404();
			exit;
		}
		$data['userdata'] = userdata();
		$data['data_group']     = $this->ion_auth->get_users_groups()->row();
		$this->template->content->view('administrator/' . $filename, $data);
		$this->template->publish('template');
	}

	function editindex($param = null)
	{
		$data = array();
		$filename = 'edit-testimoni';

		$this->db->where('testimoni_code', $param);
		$CEKKKKK = $this->db->get('tb_testimoni');
		if ($CEKKKKK->num_rows() == 0) {
			show_404();
			exit;
		} elseif (!file_exists(APPPATH . 'modules/administrator/views/' . $filename . '.php')) {
			show_404();
			exit;
		}
		$data['userdata'] = userdata();
		$data['testimoni'] = $CEKKKKK->row();
		$data['data_group']     = $this->ion_auth->get_users_groups()->row();
		$this->template->content->view('administrator/' . $filename, $data);
		$this->template->publish('template');
	}
	function editindexx($param = null)
	{
		$data = array();
		$filename = 'edit-blog';

		$this->db->where('blog_code', $param);
		$CEKKKKK = $this->db->get('tb_blog');
		if ($CEKKKKK->num_rows() == 0) {
			show_404();
			exit;
		} elseif (!file_exists(APPPATH . 'modules/administrator/views/' . $filename . '.php')) {
			show_404();
			exit;
		}
		$data['userdata'] = userdata();
		$data['blog'] = $CEKKKKK->row();
		$data['data_group']     = $this->ion_auth->get_users_groups()->row();
		$this->template->content->view('administrator/' . $filename, $data);
		$this->template->publish('template');
	}
}

/* End of file Administrator.php */
/* Location: ./application/controllers/Administrator.php */