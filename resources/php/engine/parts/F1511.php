<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1511 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0.0;
$l1 = 0.0;
do {
$t0 = __loadI328U($l0 + 11);
$t1 = ($t0 !== 255);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l0 + 12);
$t3 = ($t2 + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 3; }
} while (false);
$t4 = __loadF64($l0);
$t5 = F1517::run($t4);
$s0 = $t5 * (0.5);
return $s0;
} while (false);
$t6 = __loadF64($l0);
$l2 = $t6;
$t7 = (((int)(($l2 >= (1.5)))) === 0);
if ($t7) { break 1; }
$t8 = F152::run(1.0, \floor((__fdiv(((\floor((($l2 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0)))));
$l1 = ($t8 * (0.75)) * (0.5);
} while (false);
return $l1;
}
}
