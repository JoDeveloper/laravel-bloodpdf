<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1982 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1980::run(($l5 + 72) & 0xFFFFFFFF, $l1);
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, 40);
F1981::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
do {
do {
if (($addr = $l5 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
__storeI64($l5 + 88, 0);
__storeI64($l5 + 48, $l6);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l5 + 96, 0);
__storeI64($l5 + 56, $l6);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l5 + 104, 0);
__storeI64($l5 + 64, $l6);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$t6 = F63::run(1240552, ($l5 + 48) & 0xFFFFFFFF);
$l1 = $t6;
do {
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F64::run(($l5 + 48) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 4; } elseif ($t9 === 3) { break 5; } elseif ($t9 === 4) { break 6; } elseif ($t9 === 5) { break 7; } elseif ($t9 === 6) { break 8; } elseif ($t9 === 7) { break 9; } elseif ($t9 === 8) { break 1; } elseif ($t9 === 9) { break 1; } elseif ($t9 === 10) { break 10; } else { break 11; }
} while (false);
$l7 = ($l3 * $l7) * (0.5);
break 10;
} while (false);
$l7 = $l7 * (1.3333333333333333);
break 9;
} while (false);
$l7 = $l7 * (96.0);
break 8;
} while (false);
$l7 = $l7 * (37.79527559055118);
break 7;
} while (false);
$l7 = $l7 * (3.7795275590551185);
break 6;
} while (false);
$l7 = $l3 * $l7;
break 5;
} while (false);
$l7 = $l2 * (__fdiv($l7, (100.0)));
break 4;
} while (false);
$l7 = $l7 * (16.0);
break 3;
} while (false);
$l7 = $l7 * (0.9448818897637796);
break 2;
} while (false);
$l7 = $l4 * $l7;
} while (false);
$l6 = \unpack('q', \pack('e', $l7))[1];
$l8 = 1;
break 2;
} while (false);
$l8 = 0;
do {
if (($addr = $l5 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F1983::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l8);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
}
}
