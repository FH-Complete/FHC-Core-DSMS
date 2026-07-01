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
	'customCSSs' => array(
		'public/extensions/FHC-Core-DSMS/css/Anonymisierung.css'
	)
);

$this->load->view('templates/FHC-Header', $includesArray);
?>
<body>
<div id="wrapper">
	<?php echo $this->widgetlib->widget('NavigationWidget'); ?>
	<div id="page-wrapper">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<h3 class="page-header">Übersicht - Anonymisierung</h3>
				</div>
			</div>
			<form method="POST" action="<?php echo site_url('extensions/FHC-Core-DSMS/Export/AnonymizeMultiple');?>">
			<div class="row">
				<div class="col-md-2">
					<input type="submit" value="Anonymisierung für Ausgewählte starten" class="btn btn-default">
				</div>
				<div class="col-lg-9 col-md-10 text-right">
					<button class="btn btn-default" type="button" onclick="$('.anonymisationCheckbox').prop('checked', true); return true;">Alle auswählen</button>
					<button class="btn btn-default" type="button" onclick="$('.anonymisationCheckbox').prop('checked', false); return true;">Alle abwählen</button>
				</div>
			</div>
			<br>
			<div class="list-group" id="anonymisationList">
			<?php
			for($i = 0; $i < count($jobs); $i ++):
			?>
				<div class="list-group-item col-lg-5 <?php echo $i % 2 != 0 ? "col-lg-push-1" : "" ?>">
					<input class="anonymisationCheckbox" type="checkbox" name="anonymisierung_kurzbz[]" value="<?php echo $jobs[$i]->anonymisierung_kurzbz; ?>" />
					<span><?php echo $jobs[$i]->anonymisierung_kurzbz; ?>&nbsp;-&nbsp;<?php echo $jobs[$i]->anzahl; ?></span>
					<a href="<?php echo site_url('extensions/FHC-Core-DSMS/Export/Details/').$jobs[$i]->anonymisierung_kurzbz;?>">
						<span class="pull-right">&nbsp;View Details&nbsp;<i class="fa fa-arrow-circle-right"></i></span>
					</a>
				</div>
			<?php
			endfor;
			?>
			</div>
			</form>
		</div>
	</div>
</div>

</body>
<?php
$this->load->view('templates/FHC-Footer', $includesArray);
?>
