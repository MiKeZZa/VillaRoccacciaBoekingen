<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Testmail Villa Roccaccia</title>
</head>
<body>

<h3>Testmail versturen</h3>

<?php
include ('../../wp-config.php');
include('../mailen.php');

// Vaste ontvangers, zodat deze pagina niet te misbruiken is om mail naar anderen te sturen
$ontvangers = array('info@villaroccaccia.com', 'villaroccaccia@gmail.com');

echo '<strong>Instellingen uit wp-config.php</strong><br />
VR_SMTP_HOST: '.(defined('VR_SMTP_HOST') ? vr_html(VR_SMTP_HOST) : '<span style="color:red">ontbreekt</span>').'<br />
VR_SMTP_USER: '.(defined('VR_SMTP_USER') ? vr_html(VR_SMTP_USER) : '<span style="color:red">ontbreekt</span>').'<br />
VR_SMTP_PASS: '.(defined('VR_SMTP_PASS') ? (VR_SMTP_PASS <> '' ? 'ingesteld' : '<span style="color:red">leeg</span>') : '<span style="color:red">ontbreekt</span>').'<br />
VR_SMTP_PORT: '.(defined('VR_SMTP_PORT') ? vr_html(VR_SMTP_PORT) : 'niet ingesteld (25)').'<br />
VR_SMTP_SECURE: '.(defined('VR_SMTP_SECURE') ? vr_html(VR_SMTP_SECURE) : 'niet ingesteld (automatisch)').'<br />
VR_SMTP_CERT_NIET_CONTROLEREN: '.(defined('VR_SMTP_CERT_NIET_CONTROLEREN') && VR_SMTP_CERT_NIET_CONTROLEREN ? 'aan' : 'uit').'<br />
PHP-versie: '.vr_html(PHP_VERSION).'<br /><br />';

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
	$verloop = array();
	$gelukt = vr_verstuur_mail($ontvangers, 'Testmail boekingssysteem Villa Roccaccia',
		'Dit is een testmail van het boekingssysteem, verstuurd op '.date('d-m-Y H:i').'.',
		'Dit is een testmail van het boekingssysteem, verstuurd op '.date('d-m-Y H:i').'.',
		'', '', function($regel) use (&$verloop) { $verloop[] = $regel; });

	if($gelukt)
	{
		echo '<p style="color:green"><strong>De mailserver heeft de testmail geaccepteerd.</strong><br />
		Komt hij niet aan bij '.vr_html(implode(' en ', $ontvangers)).'? Kijk dan in de spammap.</p>';
	}
	else
	{
		echo '<p style="color:red"><strong>De testmail kon niet worden verstuurd:</strong><br />'.vr_html($vr_laatste_mailfout).'</p>';
	}

	echo '<strong>Gesprek met de mailserver</strong> (wat wij sturen is weggelaten, daar zit het wachtwoord in)
	<pre style="white-space:pre-wrap; background:#f4f4f4; padding:10px">'.vr_html(implode("\n", $verloop)).'</pre>';
}

echo '<form method="post" action="testmail.php">
		Er wordt een testmail gestuurd naar '.vr_html(implode(' en ', $ontvangers)).'.<br /><br />
		<input name="Verzenden" type="submit" value="Verstuur testmail" />
		</form>';
?>

<br /><a href="index.php">Terug naar admin</a>

</body>
</html>
