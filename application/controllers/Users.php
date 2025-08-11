<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

	public function index()
	{
		$this->load->view('inc/header');
		$this->load->view('users/users');
		$this->load->view('inc/footer');
	}

	public function users_tambah()
	{
		$this->load->view('inc/header');
		$this->load->view('users/users_tambah');
		$this->load->view('inc/footer');
	}
}
