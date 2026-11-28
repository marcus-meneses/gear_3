<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php
  if (isset($this->Data['facebookOG'])) {
    echo $this->Data['facebookOG'];
    unset($this->Data['facebookOG']);
  }
?>
  <meta charset="UTF-8">
  <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="mobile-web-app-capable" content="yes">

  <title><?php echo htmlspecialchars($this->App->configService->get('appname', 'Gear App'), ENT_QUOTES, 'UTF-8'); ?></title>

  <link rel="stylesheet" href="<?php echo $this->App->theme_url('fonts/opensans.css'); ?>" type="text/css">
  <script defer src="<?php echo $this->App->theme_url('fontawesome/js/all.js'); ?>"></script>
  <link rel="stylesheet" href="<?php echo $this->App->theme_url('plugins/bootstrap/css/bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo $this->App->theme_url('plugins/prism/prism.css'); ?>">
  <link rel="stylesheet" href="<?php echo $this->App->theme_url('plugins/elegant_font/css/style.css'); ?>">
  <link id="theme-style" rel="stylesheet" href="<?php echo $this->App->theme_url('css/styles.css'); ?>">
</head>
<body class="body-orange">
