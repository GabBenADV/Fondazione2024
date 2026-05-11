<?php
  /**
   * Maintenance
   */
if (!defined("_VALID_PHP"))
	die('Direct access to this location is not allowed.');

if($core->offline == 0)
	redirect_to(SITEURL);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript" src="<?= SITEURL ?>admincp/js/jQuery 3.3.1/jquery.js"></script>
<script type="text/javascript" src="<?= SITEURL ?>assets/ud/script.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title><?php echo $core->site_name;?></title>
<link href="<?= SITEURL ?>assets/ud/style.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="wrap">
  <div id="container">
  <div class="logo"><?php echo '<img src="'.ADMINURL.'/images/logo_login.png" alt="'.$core->company.'" />';?></div>
    <h1><?= getLabel('_SERVICE_TITLE')?></h1>
    <h2 class="subtitle"><?= getLabel('_SERVICE_SUBTITLE')?></h2>

    <div class="info-box">
      <div class="inner"><?= getLabel('_SERVICE_INFO')?></div>
    </div>
    <br/>
    <div id="dashboard">
      <div class="dash weeks_dash"> <span class="dash_title"><?= getLabel('_WEEKS')?></span>
        <div class="digit">
          <div style="display:none" class="top">1</div>
          <div style="display:block" class="bottom">0</div>
        </div>
        <div class="digit">
          <div style="display:none" class="top">3</div>
          <div style="display:block" class="bottom">0</div>
        </div>
      </div>
      <div class="dash days_dash"> <span class="dash_title"><?= getLabel('_DAYS')?></span>
        <div class="digit">
          <div style="display:none" class="top">0</div>
          <div style="display:block" class="bottom">0</div>
        </div>
        <div class="digit">
          <div style="display:none" class="top">0</div>
          <div style="display:block" class="bottom">0</div>
        </div>
      </div>
      <div class="dash hours_dash"> <span class="dash_title"><?= getLabel('_HOURS')?></span>
        <div class="digit">
          <div style="display:none" class="top">2</div>
          <div style="display:block" class="bottom">0</div>
        </div>
        <div class="digit">
          <div style="display:none" class="top">3</div>
          <div style="display:block" class="bottom">0</div>
        </div>
      </div>
      <div class="dash minutes_dash"> <span class="dash_title"><?= getLabel('_MINUTES')?></span>
        <div class="digit">
          <div style="display:none" class="top">2</div>
          <div style="display:block" class="bottom">0</div>
        </div>
        <div class="digit">
          <div style="display:none" class="top">9</div>
          <div style="display:block" class="bottom">0</div>
        </div>
      </div>
      <div class="dash seconds_dash"> <span class="dash_title"><?= getLabel('_SECONDS')?></span>
        <div class="digit">
          <div style="display:none" class="top">0</div>
          <div style="display:block" class="bottom">0</div>
        </div>
        <div class="digit">
          <div style="display:none" class="top">7</div>
          <div style="display:block" class="bottom">0</div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php

list($data, $time) = explode(" " , $core->offline_data);
list($d, $M, $y) = explode("/" , $data);
list($h, $m)= explode(":", $time);
?>
<script type="text/javascript">
$(document).ready(function () {

	$('#dashboard').countDown({
		targetDate: {
			'day': '<?= $d ?>',
			'month': '<?= $M ?>',
			'year': '<?= $y ?>',
			'hour': '<?= $h ?>',
			'min': '<?= $m ?>',
			'sec': '<?= "0" ?>'

		}
	});

});
</script>
</body>
</html>