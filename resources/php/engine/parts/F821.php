<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F821 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
if (((F452::run($l0)) & 1)) { goto B2; }
if (((F452::run($l1)) & 1)) { goto B2; }
$l2 = ((int)((($l0 & 255) === 2))) | ((int)((($l1 & 255) === 2)));
B2:
return $l2;
}
}
