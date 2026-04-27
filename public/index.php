<?php
define("FCPATH", __DIR__ . DIRECTORY_SEPARATOR);
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) { chdir(FCPATH); }
$_SERVER["CI_ENVIRONMENT"] = "development";
putenv("CI_ENVIRONMENT=development");
require FCPATH . "../app/Config/Paths.php";
$paths = new Config\Paths();
require $paths->systemDirectory . "/Boot.php";
exit(CodeIgniter\Boot::bootWeb($paths));