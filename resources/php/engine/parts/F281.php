<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F281 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l6 = $t0;
$l7 = (int)(($l6 === 0));
$t1 = $l7;
if ($t1) { break 1; }
F282::run(($l2 + 8) & 0xFFFFFFFF, 64, $l6, 3421661907);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
} while (false);
__storeI64($l2 + 104, $l5);
__storeI64($l2 + 96, 0);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, $l4);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === 0);
if ($t4) { break 2; }
$l8 = 0.5;
$l9 = 0.5;
do {
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t5 + $l3) & 0xFFFFFFFF;
$t6 = F79::run($l4, 48);
$l10 = $t6;
$t7 = (($l10 & 65535) === 0);
if ($t7) { break 1; }
$l9 = 0.5;
$t8 = __loadI3216U((($l4 + 768) & 0xFFFFFFFF));
$l11 = $t8 & 65535;
$t9 = ($l11 === 0);
if ($t9) { break 1; }
$t10 = F275::run($l4, $l10);
$l9 = __fdiv(((float)($t10 & 65535)), ((float)$l11));
} while (false);
do {
$t11 = __loadI3216S((($l4 + 22) & 0xFFFFFFFF));
$l10 = $t11;
$t12 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < __s32(1));
if ($t12) { break 1; }
$l8 = __fdiv(((float)($l10 & 65535)), (1000.0));
} while (false);
do {
do {
$t13 = __loadI3216S((($l4 + 20) & 0xFFFFFFFF));
$l10 = $t13;
$t14 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) >= __s32(1));
if ($t14) { break 1; }
$l12 = 0.7;
break 2;
} while (false);
$l12 = __fdiv(((float)($l10 & 65535)), (1000.0));
} while (false);
$t15 = __loadI64((($l4 + 1128) & 0xFFFFFFFF));
$l5 = $t15;
__storeI64($l2 + 40, $l5);
$t16 = __loadI64((($l4 + 1120) & 0xFFFFFFFF));
__storeI64($l2 + 32, $t16);
$t17 = __loadI64((($l4 + 1112) & 0xFFFFFFFF));
__storeI64($l2 + 24, $t17);
$l12 = (($l12 > (0.0))) ? $l12 : (0.7);
$l8 = (($l8 > (0.0))) ? $l8 : (0.5);
$l9 = (($l9 > (0.0))) ? $l9 : (0.5);
do {
do {
$t18 = ($l5 > 0);
if ($t18) { break 1; }
$t19 = ($l5 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
__storeF64($l2 + 72, $l12);
__storeF64($l2 + 64, $l8);
__storeF64($l2 + 56, $l9);
$t20 = __loadI328U((($l4 + 1612) & 0xFFFFFFFF));
__storeI328($l2 + 84, $t20);
$t21 = __loadI32((($l4 + 1604) & 0xFFFFFFFF));
__storeI32($l2 + 80, $t21);
$t22 = __loadI3216U((($l4 + 1613) & 0xFFFFFFFF));
__storeI3216($l2 + 85, $t22);
$t23 = __loadF64((($l4 + 1592) & 0xFFFFFFFF));
__storeF64($l2 + 48, $t23);
$t24 = F68::run(($l2 + 88) & 0xFFFFFFFF, 64, 3421661907);
__copy($__bloodpdfEngineM, $t24, ($l2 + 24) & 0xFFFFFFFF, 64);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l3 = ($l3 + 1624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t25);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t26);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t27);
if (($addr = $l1 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 24, ($l7) ? 0 : $t28);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
