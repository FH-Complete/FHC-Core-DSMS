$(document).ready(function()
{
	$('#deleteEcardForm').submit(function(e)
	{
		const confirmed = confirm('Sind Sie sicher, dass Sie alle eCards löschen möchten?');
		if (!confirmed) {
			e.preventDefault();
		}
	});
});
