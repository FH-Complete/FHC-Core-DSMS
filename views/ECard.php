<?php
$includesArray = array(
	'title' => 'Datenexport',
	'jquery3' => true,
	'jqueryui1' => true,
	'bootstrap3' => true,
	'fontawesome4' => true,
	'ajaxlib' => true,
	'navigationwidget' => true,
	'sbadmintemplate3' => true,
	'customJSs' => array (
		'public/extensions/FHC-Core-DSMS/js/ECard.js'
	)
);
$this->load->view('templates/FHC-Header', $includesArray);
?>

<div id="wrapper">
	<?php echo $this->widgetlib->widget('NavigationWidget'); ?>
	<div id="page-wrapper">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<h3 class="page-header">eCard Loeschen</h3>
				</div>
			</div>
			Auf dieser Seite können Sie alle eCards von den Personen entfernen.
			<br>
			<br>
			Vorhandene eCards: <b><?php echo $count; ?></b>
			<br>
			<br>
			Klicken Sie hier, um die gespeicherten eCards zu löschen:
			<form method="POST" id="deleteEcardForm" action="<?php echo site_url('extensions/FHC-Core-DSMS/ECard/delete');?>">
				<input type="hidden" name="deleteECards" value="1"/>
				<input type="submit" value="Löschvorgang starten" class="btn btn-default">
			</form>
		</div>
	</div>
</div>

<?php
$this->load->view('templates/FHC-Footer', $includesArray);
?>
