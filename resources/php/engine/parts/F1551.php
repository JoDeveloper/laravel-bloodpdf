<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1551 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0.0;
$l1 = 0.0;
do {
if (($addr = $l0 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 255);
if ($t1) { break 1; }
do {
do {
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 3; }
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F1557::run($t4);
$s0 = $t5 * (0.5);
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
$t7 = (((int)(($l2 >= (1.5)))) === 0);
if ($t7) { break 1; }
$l1 = 1.0;
do {
$l2 = \floor((__fdiv(((\floor((($l2 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t8 = ($l2 < (1.0));
if ($t8) { break 1; }
$l1 = $l2;
$t9 = ($l2 != (1.0));
if ($t9) { break 1; }
$l1 = 1.0;
} while (false);
$l1 = ($l1 * (0.75)) * (0.5);
} while (false);
return $l1;
}
}
