<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1400 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0.0;
do {
$t0 = __loadI328U($l6 + 3);
$l8 = $t0;
$t1 = ($l8 === 0);
if ($t1) { break 1; }
F1048::run($l3, $l2);
do {
do {
$t2 = ($l8 === 255);
if ($t2) { break 1; }
$l9 = __fdiv(((float)$l8), (255.0));
$t3 = F841::run($l0, $l1, $l9, $l9);
$l3 = $t3;
F98::run($l2, 1092131, 2);
F1394::run($l2, $l3);
F1410::run($l2, $l6);
break 2;
} while (false);
F1439::run($l3, $l2, $l6);
} while (false);
F1388::run($l2, $l4, $l5, $l7, (($l8 > 63)) ? 4 : 1);
F98::run($l2, 1094193, 2);
$t4 = ($l8 === 255);
if ($t4) { break 1; }
F98::run($l2, 1094854, 2);
} while (false);
}
}
