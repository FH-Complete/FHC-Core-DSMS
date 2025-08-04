<?php
if (! defined('BASEPATH')) exit('No direct script access allowed');

class ECard extends Auth_Controller
{
	/**
	 * Constructor
	 */
	public function __construct()
	{
		parent::__construct(array(
			'index'=>'admin:rw',
			'delete'=>'admin:rw'
			)
		);

		$this->load->model('crm/Akte_model', 'AkteModel');
		$this->load->library('AkteLib');
	}

	/**
	 * Displays Form for choosing Persons
	 * @return void
	 */
	public function index()
	{
		$this->load->library('WidgetLib');

		$this->AkteModel->addSelect('COUNT(*) AS anzahl');
		$akte_result = $this->AkteModel->loadWHere(array('dokument_kurzbz' => 'ecard'));

		if (isError($akte_result))
			show_error(getError($akte_result));

		$count = 0;
		if (hasData($akte_result))
			$count = getData($akte_result)[0]->anzahl;

		$this->load->view('extensions/FHC-Core-DSMS/ECard', array('count' => $count));
	}

	public function delete()
	{
		$should_delete = $this->input->post('deleteECards');
		if (isEmptyString($should_delete))
			show_error('Parameter Missing');

		$this->AkteModel->addSelect('tbl_akte.akte_id, tbl_akte.person_id, tbl_dokument.bezeichnung, tbl_dokument.dokument_kurzbz');
		$this->AkteModel->addJoin('tbl_dokument', 'dokument_kurzbz');
		$this->AkteModel->addOrder('akte_id', 'DESC');
		$akte_result = $this->AkteModel->loadWHere(array('dokument_kurzbz' => 'ecard'));

		if (isError($akte_result))
			show_error(getError($akte_result));

		if (!hasData($akte_result))
			show_error('No Entry found');

		$akten = getData($akte_result);

		foreach ($akten as $akte)
		{
			$result = $this->aktelib->remove($akte->akte_id);

			if (isError($result))
				show_error(getError($result));
		}
		$this->outputJsonSuccess("Alle eCards wurden erfolgreich entfernt");
	}
}
