<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1357 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__bloodpdfEngineG0 - 3856) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = F1936::run($l0, $l1, $l3, $l4, $l5, $l7);
$l4 = $t0;
F545::run(($l9 + 24) & 0xFFFFFFFF, ($l0 + 1128) & 0xFFFFFFFF, $l3);
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
$l11 = ((($l10 & 255) === 0)) ? $l5 : ((((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l10 = $l11;
$t3 = !(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l9 + 728) & 0xFFFFFFFF, ($t4 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l9 + 728) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
if (($addr = $l9 + 3814) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 2; }
if (($addr = $l9 + 3763) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 20);
if ($t9) { break 3; }
if (($addr = $l9 + 2872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t11;
F1195::run($l9, $l0, ($l9 + 728) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $t10, $l13, $l3);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
__storeI64($l9 + 720, $l13);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
__storeI64($l9 + 712, $l14);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 704, $t14);
do {
$t15 = (((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0);
if ($t15) { break 1; }
$l15 = ($l9 + 192) & 0xFFFFFFFF;
$t16 = F134::run(($l9 + 728) & 0xFFFFFFFF, $l6);
$l16 = $t16;
F865::run(($l9 + 728) & 0xFFFFFFFF);
do {
$t17 = (($l16 & 1) === 0);
if ($t17) { break 1; }
F1196::run($l15, $l0, $l1, $l2, $l11, $l5, $l6, $l7);
} while (false);
F1197::run(($l9 + 672) & 0xFFFFFFFF, $l0, $l1, $l5);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = !(($l10 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN));
if ($t19) { break 5; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadI32((((($t23 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l2, $l1, ($l9 + 704) & 0xFFFFFFFF, ($t22 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l11, $t24, $l7, 0, 0, ($l9 + 672) & 0xFFFFFFFF, $l8);
do {
$t25 = ($l13 < 1);
if ($t25) { break 1; }
F64::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
$t26 = (($l16 & 1) === 0);
if ($t26) { break 7; }
__copy($__bloodpdfEngineM, ($l9 + 432) & 0xFFFFFFFF, $l15, 240);
F1198::run($l2, $l15);
F64::run(($l9 + 504) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t27 = ($l13 < 1);
if ($t27) { break 1; }
F64::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
F865::run(($l9 + 728) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(495395388, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l9 + 728) & 0xFFFFFFFF);
break 4;
} while (false);
F865::run(($l9 + 728) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(495395388, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(495395388, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
$t29 = !(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t30;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = (((int)(($t31 === 0))) === 0);
if ($t32) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 48, $l10);
__storeI32($l9 + 44, 0);
__storeI32($l9 + 40, $l0);
F1182::run(($l9 + 40) & 0xFFFFFFFF, $l10, $l10, 990790777);
if (($addr = $l9 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t33;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t35);
__storeI64($l2 + 8, $l13);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l0);
} while (false);
$l10 = (\is_int($v64 = $l10 - $l12) ? $v64 : __sub64($l10, $l12));
$l0 = ((((__mul32((($l12 & 0xFFFFFFFF)), 352)) + $l0) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l10 === 0);
if ($t36) { break 3; }
__storeI32($l0, $l4);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = (($l5 ^ \PHP_INT_MIN) < ($t37 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
F48::run(495395388, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t39 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = F1173::run($l1, $t40, $t41, $t42, $t43, 100.0);
$l5 = $t44;
__storeI64($l9 + 52, 0);
__storeI32($l9 + 48, 1097352);
__storeI328($l9 + 40, 0);
__storeI64($l9 + 60, 0);
__storeI32($l9 + 68, 0);
F1205::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1191::run($l2, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l5, 0.0, 0.0, 0.0, 0.0, $l7);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t45;
$t46 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t46) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t47;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 48, $l12);
__storeI32($l9 + 44, 0);
__storeI32($l9 + 40, $l0);
F1182::run(($l9 + 40) & 0xFFFFFFFF, $l12, $l12, 990790777);
if (($addr = $l9 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t50;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t51;
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t52);
__storeI64($l2 + 8, $l12);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l0);
} while (false);
__storeI32((((($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF), $l4);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 3856) & 0xFFFFFFFF;
return;
} while (false);
F48::run(495395388, 155);
throw new \RuntimeException('wasm trap: unreachable');
}
}
