<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1567 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F78::run(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 56, $l2, 0, 2290726263);
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
} while (false);
__storeI64($l4 + 120, $l6);
__storeI64($l4 + 112, 0);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } else { break 1; }
} while (false);
$t6 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t7 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run($l4, $l3, $t6, $t7);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1300::run(($l4 + 104) & 0xFFFFFFFF, $t8, $t9);
break 4;
} while (false);
$t10 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t11 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run(($l4 + 16) & 0xFFFFFFFF, $l3, $t10, $t11);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1301::run(($l4 + 104) & 0xFFFFFFFF, $t12, $t13);
break 3;
} while (false);
$t14 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t15 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
F912::run(($l4 + 64) & 0xFFFFFFFF, $l3, $t14, $t15);
$t16 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$t17 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
F912::run(($l4 + 48) & 0xFFFFFFFF, $l3, $t16, $t17);
$t18 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$t19 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
F912::run(($l4 + 32) & 0xFFFFFFFF, $l3, $t18, $t19);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1843::run(($l4 + 104) & 0xFFFFFFFF, $t20, $t21, $t22, $t23, $t24, $t25);
break 2;
} while (false);
F1302::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t26);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t27);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t28);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
