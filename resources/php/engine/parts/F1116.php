<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1116 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0.0;
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = F252::run($l0, $l7);
$l11 = $t3;
do {
$t4 = (($l13 & 255) === 0);
if ($t4) { break 1; }
$t5 = F252::run($l1, $l7);
$l10 = $t5;
$l14 = (($l7 - $l11) - $l10) - $l8;
do {
$t6 = (($l2 & 1) === 0);
if ($t6) { break 1; }
do {
$t7 = (($l3 & 1) === 0);
if ($t7) { break 1; }
$s0 = ($l6 + $l11) + ($l14 * (0.5));
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l10) - $l5) - $l8;
return $s0;
} while (false);
$t8 = $l3 & 1;
if ($t8) { break 3; }
do {
do {
do {
$t9 = (($l12 & 255) + 4294967292) & 0xFFFFFFFF;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 1; } elseif ($t9 === 3) { break 2; } else { break 3; }
} while (false);
$s0 = ((($l6 + $l7) - $l10) - $l5) - $l8;
return $s0;
} while (false);
$s0 = ($l4 + ($l6 + $l11)) + ((($l14 - $l4) - $l5) * (0.5));
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l11);
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l11);
return $s0;
} while (false);
do {
$t10 = (($l13 & 255) === 0);
if ($t10) { break 1; }
$t11 = F252::run($l1, $l7);
$s0 = ((($l6 + $l7) - $t11) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + (($l9 & 1) ? ($l10 - (($l5 + ($l4 + $l8)) * $l11)) : $l6);
return $s0;
} while (false);
return $l4 + ($l6 + $l11);
}
}
