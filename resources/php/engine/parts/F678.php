<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F678 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = F66::run($l1, 1217680);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 3);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 1053214);
F185::run(($l3 + 152) & 0xFFFFFFFF, $l2);
F186::run(($l3 + 152) & 0xFFFFFFFF, 1060359, 1, 3305467001);
F191::run($l1, ($l3 + 152) & 0xFFFFFFFF);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l3 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
if (($addr = $l3 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
break 2;
} while (false);
do {
$t6 = F341::run($l1, 1217512);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
F688::run(($l3 + 56) & 0xFFFFFFFF, $l1, 46);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 136, 0);
__storeI64($l3 + 144, 0);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
$l1 = $l9;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t11 = ($l8 === $l4);
if ($t11) { break 1; }
do {
$t12 = ($l4 === 0);
if ($t12) { break 1; }
F99::run(($l3 + 128) & 0xFFFFFFFF, 46);
} while (false);
$t13 = F66::run($l1, 1217680);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 2; }
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 3);
__storeI32($l3 + 108, 0);
__storeI32($l3 + 104, 1053214);
F185::run(($l3 + 104) & 0xFFFFFFFF, $l2);
F186::run(($l3 + 104) & 0xFFFFFFFF, 1060359, 1, 3305467001);
F191::run($l1, ($l3 + 104) & 0xFFFFFFFF);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
__storeI64($l3 + 96, $l5);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
__storeI64($l3 + 80, $l10);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
__storeI64($l3 + 88, $l11);
$l6 = (int)(($l5 < -6917529027641081856));
F98::run(($l3 + 128) & 0xFFFFFFFF, ($l6) ? (($l3 + 80) & 0xFFFFFFFF) : (($l10 & 0xFFFFFFFF)), ($l6) ? (((($l5 >> 56) & 255)) & 31) : $l11);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 3; }
F64::run(($l3 + 80) & 0xFFFFFFFF);
break 3;
} while (false);
F344::run($l9, $l8, $l7);
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t21;
F639::run(($l3 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $l9, $l4);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t24;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 5; }
F85::run($l9);
break 5;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t29;
$l6 = (int)(($l5 < -6917529027641081856));
$t30 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l3 + 128) & 0xFFFFFFFF, ($l6) ? $l1 : $t28, ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t30);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
__storeI64($l3 + 48, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 40, $t32);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t33);
do {
do {
$t34 = ($l4 > 0);
if ($t34) { break 1; }
$t35 = ($l4 !== -5764607523034234880);
if ($t35) { break 2; }
} while (false);
F73::run(($l3 + 32) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t36;
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
if (($addr = $l3 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t38;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
