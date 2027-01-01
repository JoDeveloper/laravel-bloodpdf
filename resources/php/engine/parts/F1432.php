<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1432 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0.0;
do {
if (($addr = $l6 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t0;
$t1 = ($l8 === 0);
if ($t1) { break 1; }
F1119::run($l3, $l2);
do {
do {
$t2 = ($l8 === 255);
if ($t2) { break 1; }
$l9 = __fdiv(((float)$l8), (255.0));
$t3 = F896::run($l0, $l1, $l9, $l9);
$l3 = $t3;
F98::run($l2, 1092143, 2);
F1426::run($l2, $l3);
F1442::run($l2, $l6);
break 2;
} while (false);
F1471::run($l3, $l2, $l6);
} while (false);
F1420::run($l2, $l4, $l5, $l7, (($l8 > 63)) ? 4 : 1);
F98::run($l2, 1094205, 2);
$t4 = ($l8 === 255);
if ($t4) { break 1; }
F98::run($l2, 1094861, 2);
} while (false);
}
}
