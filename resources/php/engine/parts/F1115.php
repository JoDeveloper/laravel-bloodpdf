<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1115 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0;
$l15 = 0.0;
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t0;
do {
do {
do {
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = F252::run($l0, $l7);
$l12 = $t3;
do {
$t4 = (($l14 & 255) === 0);
if ($t4) { break 1; }
$t5 = F252::run($l1, $l7);
$l11 = $t5;
$l15 = (($l7 - $l12) - $l11) - $l8;
do {
$t6 = (($l2 & 1) === 0);
if ($t6) { break 1; }
do {
$t7 = (($l3 & 1) === 0);
if ($t7) { break 1; }
do {
$t8 = (((int)(($l15 >= (0.0)))) === 0);
if ($t8) { break 1; }
$s0 = ($l6 + $l12) + ($l15 * (0.5));
return $s0;
} while (false);
$s0 = ($l9 & 1) ? ((($l6 + $l7) - $l11) - $l8) : ($l6 + $l12);
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$t9 = $l3 & 1;
if ($t9) { break 6; }
do {
do {
do {
do {
do {
do {
$t10 = (($l13 & 255) + 4294967294) & 0xFFFFFFFF;
if ($t10 === 0) { break 5; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 3; } elseif ($t10 === 4) { break 1; } else { break 6; }
} while (false);
$s0 = ($l4 + ($l6 + $l12)) + ((($l15 - $l4) - $l5) * (0.5));
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$t11 = (($l9 & 1) === 0);
if ($t11) { break 7; }
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
$t12 = (($l9 & 1) === 0);
if ($t12) { break 5; }
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$t13 = (($l9 & 1) === 0);
if ($t13) { break 3; }
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
do {
$t14 = (($l14 & 255) === 0);
if ($t14) { break 1; }
$t15 = F252::run($l1, $l7);
$s0 = ((($l6 + $l7) - $t15) - $l5) - $l8;
return $s0;
} while (false);
$s0 = $l4 + (($l10 & 1) ? ($l11 - (($l5 + ($l4 + $l8)) * $l12)) : $l6);
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
$s0 = $l4 + ($l6 + $l12);
return $s0;
} while (false);
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
} while (false);
return $l4 + ($l6 + $l12);
}
}
