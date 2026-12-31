<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1796 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$t0 = __loadI328U($l1 + 16);
$l13 = $t0;
do {
do {
$t1 = __loadI328U($l0 + 16);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = F934::run($l0, $l7);
$l12 = $t3;
do {
$t4 = (($l13 & 255) === 0);
if ($t4) { break 1; }
$t5 = F934::run($l1, $l7);
$l11 = $t5;
do {
$t6 = (($l2 & 1) === 0);
if ($t6) { break 1; }
do {
$t7 = (($l3 & 1) === 0);
if ($t7) { break 1; }
do {
$l4 = (($l7 - $l12) - $l11) - $l8;
$t8 = (((int)(($l4 >= (0.0)))) === 0);
if ($t8) { break 1; }
$s0 = ($l6 + $l12) + ($l4 * (0.5));
return $s0;
} while (false);
$s0 = ($l9 & 1) ? ((($l6 + $l7) - $l11) - $l8) : ($l6 + $l12);
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$t9 = $l3 & 1;
if ($t9) { break 3; }
do {
$t10 = (($l9 & 1) === 0);
if ($t10) { break 1; }
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
do {
$t11 = (($l13 & 255) === 0);
if ($t11) { break 1; }
$t12 = F934::run($l1, $l7);
$s0 = ((($l6 + $l7) - $t12) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + (($l10 & 1) ? ($l11 - (($l5 + ($l4 + $l8)) * $l12)) : $l6);
return $s0;
} while (false);
return $l4 + ($l6 + $l12);
}
}
