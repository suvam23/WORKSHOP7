
<?php
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$theme_class = $theme == 'dark' ? 'dark-theme' : 'light-theme';
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo isset($page_title) ? $page_title : 'Student Portal'; ?></title>
    <link rel="stylesheet" href="style.css">

</head>
<body class="<?php echo $theme_class; ?>">
