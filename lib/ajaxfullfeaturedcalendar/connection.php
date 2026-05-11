<?php
	
	// DB Connection Configuration
	define('DB_HOST', DB_SERVER); 
	define('DB_USERNAME', DB_USER); 
	define('DB_PASSWORD', DB_PASS); 
	define('DATABASE', 'ADV_ajaxfullcalendar'); 
	define('TABLE', 'calendar');
	define('USERS_TABLE', 'users');
	
	define('SITE_FILES_URL', '');
	
	// Default Categories
	$categories = array("General", "Personal", "Work");
	
	/*
	Only applied for non user versions
	Should (non admin versions) display user events from the database?
	 true - does not display user events 
	 false - will display all events on the database even private ones on non admin versions (e.g: 'Simple')
	*/
	define('PUBLIC_PRIVATE_EVENTS', true);
	
	// Feature to import events
	define('IMPORT_EVENTS', true);
	
?>