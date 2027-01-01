<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1815 {
public static function run($l0, $l1) {
$l4 = 0.0;
$l2 = (F1551::run($l0));
$l3 = (int)(($l2 > (0.0)));
$l2 = ($l3) ? $l2 : (0.0);
if (((($l1 & 1) === 0))) { goto B6; }
if (($l3)) { goto B6; }
$l2 = 0.0;
if ((((namespace\__loadI328U($l0 + 12)) !== 2))) { goto B6; }
if (((((namespace\__loadI328U($l0 + 11)) & 255) === 0))) { goto B6; }
$l2 = 0.0;
$l4 = (namespace\__loadF64($l0));
if (((((int)(($l4 > (0.0)))) === 0))) { goto B6; }
$l2 = (F1557::run($l4)) * (0.5);
B6:
return $l2;
}
}
