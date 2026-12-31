<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1797 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l12 = 0;
$t0 = __loadI328U($l1 + 16);
$l12 = $t0;
do {
$t1 = __loadI328U($l0 + 16);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = F934::run($l0, $l7);
$l11 = $t3;
do {
$t4 = (($l12 & 255) === 0);
if ($t4) { break 1; }
$t5 = F934::run($l1, $l7);
$l10 = $t5;
do {
do {
$t6 = (($l2 & 1) === 0);
if ($t6) { break 1; }
$t7 = (($l3 & 1) === 0);
if ($t7) { break 2; }
$s0 = ($l6 + $l11) + (((($l7 - $l11) - $l10) - $l8) * (0.5));
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l11);
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l10) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l11);
return $s0;
} while (false);
do {
$t8 = (($l12 & 255) === 0);
if ($t8) { break 1; }
$t9 = F934::run($l1, $l7);
$s0 = ((($l6 + $l7) - $t9) - $l5) - $l8;
return $s0;
} while (false);
return $l4 + (($l9 & 1) ? ($l10 - (($l5 + ($l4 + $l8)) * $l11)) : $l6);
}
}
