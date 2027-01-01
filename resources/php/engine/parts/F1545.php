<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1545 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
$l3 = $l2;
do {
do {
do {
do {
do {
do {
$t1 = $l2;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 5; } else { break 6; }
} while (false);
$l3 = 3;
$l2 = 0;
break 5;
} while (false);
$l3 = 0;
$l2 = 3;
break 4;
} while (false);
$l2 = 1;
$l3 = 1;
break 3;
} while (false);
$l2 = 2;
$l3 = 2;
break 2;
} while (false);
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t3;
} while (false);
__storeI328($l0 + 1, $l3);
__storeI328($l0, $l2);
}
}
