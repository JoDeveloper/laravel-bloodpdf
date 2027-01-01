<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1431 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
$t3 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t4 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t3, $l3 - $t4, 1244352);
break 4;
} while (false);
$t5 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t6 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t5, $l3 - $t6, 1244184);
break 3;
} while (false);
$t7 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l5 = $t8;
$t9 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l6 = $t9;
$t10 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t12 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t11, $l3 - $t12, 1244232);
F1444::run($l0, $l6, $l3 - $l7, 1244232);
F1444::run($l0, $l4, $l3 - $l5, 1244280);
break 2;
} while (false);
F98::run($l0, 1094152, 2);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
