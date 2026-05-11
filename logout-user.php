<?php
/**
 * Logout
 */
define('_VALID_PHP', true);
global $langs;

require_once('includes/init.inc.php');
require_once('lib/autologin.class.php');

$autologin = new Autologin();

$autologin->logout();

?>
<html>
<head>
	<meta http-equiv="refresh" content="3;url=<?= getPageUrl(11) ?>">
	<style>html { font-family: 'Arial', 'Tahoma', serif; }</style>
	<script>
		var cookies = ['SITE_LANG', 'SITE_COUNTRY'];
		for(c in cookies) document.cookie = cookies[c] + '=; expires=Thu, 01 Jan 1970 00:00:01 GMT;';
		setTimeout("location.href = '<?= getPageUrl(11) ?>';", 1500);
    </script>
	<title>Please wait...</title>
</head>
<body>
	<p>Please wait... <img alt="" src="data:image/gif;base64,R0lGODlhEAALAPQAAP///1hYWubm5t/f4PDw8VtbXVhYWnZ2d6ysrZaWl9HR0m5ub4iIibKys5mZmtTU1HBwclpaXIqKjO7u7uXl5ff393x8fufn6Pb29s7Oz8DAwdzc3PPz8wAAAAAAAAAAACH+GkNyZWF0ZWQgd2l0aCBhamF4bG9hZC5pbmZvACH5BAALAAAAIf8LTkVUU0NBUEUyLjADAQAAACwAAAAAEAALAAAFLSAgjmRpnqSgCuLKAq5AEIM4zDVw03ve27ifDgfkEYe04kDIDC5zrtYKRa2WQgAh+QQACwABACwAAAAAEAALAAAFJGBhGAVgnqhpHIeRvsDawqns0qeN5+y967tYLyicBYE7EYkYAgAh+QQACwACACwAAAAAEAALAAAFNiAgjothLOOIJAkiGgxjpGKiKMkbz7SN6zIawJcDwIK9W/HISxGBzdHTuBNOmcJVCyoUlk7CEAAh+QQACwADACwAAAAAEAALAAAFNSAgjqQIRRFUAo3jNGIkSdHqPI8Tz3V55zuaDacDyIQ+YrBH+hWPzJFzOQQaeavWi7oqnVIhACH5BAALAAQALAAAAAAQAAsAAAUyICCOZGme1rJY5kRRk7hI0mJSVUXJtF3iOl7tltsBZsNfUegjAY3I5sgFY55KqdX1GgIAIfkEAAsABQAsAAAAABAACwAABTcgII5kaZ4kcV2EqLJipmnZhWGXaOOitm2aXQ4g7P2Ct2ER4AMul00kj5g0Al8tADY2y6C+4FIIACH5BAALAAYALAAAAAAQAAsAAAUvICCOZGme5ERRk6iy7qpyHCVStA3gNa/7txxwlwv2isSacYUc+l4tADQGQ1mvpBAAIfkEAAsABwAsAAAAABAACwAABS8gII5kaZ7kRFGTqLLuqnIcJVK0DeA1r/u3HHCXC/aKxJpxhRz6Xi0ANAZDWa+kEAA7AAAAAAAAAAAA" /></p>
</body>
</html>
