<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F711 {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 0);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1 = ($l4 === $l3);
if ($t1) { break 1; }
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l4 = $l6;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t2 + ((($l5 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 1616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 1);
if ($t4) { continue 3; }
$l4 = $l6;
if (($addr = $l7 + 786) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 1);
if ($t6) { continue 3; }
$l8 = ($l7 + 1112) & 0xFFFFFFFF;
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l4 === 0);
if ($t9) { break 2; }
do {
$t10 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l9 = $t10;
$t11 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t11;
if (($addr = $l7 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
if (($addr = $l7 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l9 < -6917529027641081856));
$t14 = ($l11 !== (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t13));
if ($t14) { break 1; }
if (($addr = $l7 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l12) ? $l8 : $t15;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l10) ? $l5 : $t16;
$t17 = ($l11 === 0);
if ($t17) { break 5; }
$t18 = F21::run($l10, $l12, ($l11 & 0xFFFFFFFF));
$t19 = ($t18 === 0);
if ($t19) { break 5; }
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
__storeI64($l2 + 24, $l4);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t21);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t22);
do {
do {
$t23 = ($l4 > 0);
if ($t23) { break 1; }
$t24 = ($l4 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = F74::run(($l2 + 104) & 0xFFFFFFFF, 24, 597048883);
$l5 = $t25;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t26);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t27);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t28);
do {
do {
do {
$t29 = __loadI64((($l7 + 1152) & 0xFFFFFFFF));
$l4 = $t29;
$t30 = __loadI64((($l7 + 1144) & 0xFFFFFFFF));
$l5 = (int)(($l4 < -6917529027641081856));
$l9 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t30;
$t31 = ($l9 === 0);
if ($t31) { break 1; }
__storeI64($l2 + 40, $l9);
__storeI32($l2 + 36, 0);
$l10 = (int)(($l4 === 0));
__storeI64($l2 + 48, ($l10) ? 0 : -5764607523034234880);
if (($addr = $l7 + 1136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 32, ($l5) ? (($l7 + 1136) & 0xFFFFFFFF) : $t32);
$t33 = ($l10 === 0);
if ($t33) { break 2; }
break 3;
} while (false);
__storeI32($l2 + 36, 0);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t34;
$l5 = (int)(($l4 === 0));
__storeI64($l2 + 48, ($l5) ? 0 : -5764607523034234880);
if (($addr = $l7 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l4 < -6917529027641081856));
__storeI32($l2 + 32, ($l10) ? (($l7 + 88) & 0xFFFFFFFF) : $t35);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, ($l10) ? (((($l4 >> 56) & 255)) & 31) : $t36);
$t37 = $l5;
if ($t37) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t38);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 88, $t39);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t40);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 15);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 1089979);
F191::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 56) & 0xFFFFFFFF, 1088783, 100, 597048883);
$t43 = F74::run($l1, 24, 597048883);
$l5 = $t43;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t44);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t45);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t46);
break 2;
} while (false);
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t47, $t48, $t49);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$l4 = $l6;
continue 1;
}
}
}
