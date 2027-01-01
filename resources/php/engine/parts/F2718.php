<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2718 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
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
do {
do {
if (($addr = $l4 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 7; } elseif ($t2 === 6) { break 8; } else { break 1; }
} while (false);
__storeI64($l3, $l6);
F175::run($l5, $l1, $l2, $l3, 0, 128);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 9; }
__copy($__bloodpdfEngineM, ($l5 + 80) & 0xFFFFFFFF, $l4, 56);
do {
if (($addr = $l5 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 < 2);
if ($t6) { break 1; }
F178::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
F2673::run($l0, $l1, $l2, $l3, $l6, 1276664);
break 12;
} while (false);
$l2 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t7 = (((int)(($l2 === 0))) === 0);
if ($t7) { break 7; }
F45::run(1635683855, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 9; }
F45::run(1635683855, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2719::run($l0, $l1, $l2, $l3, $l6, 1276616);
break 9;
} while (false);
F2719::run($l0, $l1, $l2, $l3, $l6, 1276592);
break 8;
} while (false);
F2719::run($l0, $l1, $l2, $l3, $l6, 1276568);
break 7;
} while (false);
F2719::run($l0, $l1, $l2, $l3, $l6, 1276544);
break 6;
} while (false);
__storeI64($l3, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2706::run($l5, $l1, $l2, $l3, $l6, $t9, 1276616);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 === 0);
if ($t11) { break 3; }
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 5;
} while (false);
__storeI64($l3, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2720::run($l0, $l6, 1, $t12);
break 4;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 3;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
__storeI64($l5 + 152, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t14);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t15);
do {
$t16 = ($l7 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 136) & 0xFFFFFFFF);
} while (false);
F2673::run($l0, $l1, $l2, $l3, $l6, 1276616);
break 2;
} while (false);
__storeI64($l3, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2720::run($l0, $l6, 0, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
