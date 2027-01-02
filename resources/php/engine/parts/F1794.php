<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1794 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l3 = $l3 & 255;
$l4 = $l5 * (($l3) ? $l4 : (1.0));
if (((((int)(($l4 < (0.999)))) === 0))) { goto B0; }
if (((($l6 & 1) === 0))) { goto B6; }
$l6 = (F932::run($l0, $l1, 1.0, $l4));
goto B5;
B6:
$l6 = (F932::run($l0, $l1, $l4, 1.0));
B5:
F1501::run($l2, $l6);
B0:
if (($l3)) { goto B18; }
F1497::run($l2, $l7, $l8);
B18:
}
}
