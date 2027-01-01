<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F575 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l3 = ($l0 + 1304) & 0xFFFFFFFF;
if (((F608::run($l1, $l3)) & 1)) { goto B2; }
$s0 = 0;
return $s0;
B2:
$l4 = 0;
if (((((int)(((F609::run($l1, $l3, 0)) > ($l2 + (0.02))))) === 0))) { goto B11; }
if ((((namespace\__loadI328U($l0 + 3256)) === 0))) { goto B15; }
$s0 = 1;
return $s0;
B15:
$l4 = (F625::run($l1, $l2, $l3, 0));
B11:
return $l4;
}
}
