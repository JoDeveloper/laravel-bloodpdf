<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2128 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 4192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t2 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 3068) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
if (($addr = $l3 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t10 = F1173::run($l2, $t5, $t6, $t7, $t8, $t9);
$l7 = $t10;
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = F116::run($l2, $l7, $t11);
$l8 = $t12;
if (($addr = $l3 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
F1175::run(($l6 + 4120) & 0xFFFFFFFF, $l2, $l7, $l3);
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = F1184::run($l2, $l7, 1244232, $l10, $t15, $t16, $t17);
$l11 = $t18;
$t19 = F372::run($l10 * (0.66), 5.2, 10.5);
$l12 = $t19;
__storeI328($l6 + 3904, 0);
__storeI328($l6 + 3504, 0);
__storeI328($l6 + 3824, 0);
__storeI328($l6 + 3984, 0);
__storeI328($l6 + 3664, 0);
__fill($__bloodpdfEngineM, ($l6 + 4024) & 0xFFFFFFFF, 0, 48);
__storeI32($l6 + 4111, 0);
__storeI64($l6 + 4104, 0);
__storeI3216($l6 + 4115, 0);
__storeI64($l6 + 4072, 4607182418800017408);
__storeI328($l6 + 4117, 0);
__storeI64($l6 + 4096, 4607182418800017408);
__storeI64($l6 + 4088, 4607182418800017408);
__storeI64($l6 + 4080, 0);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 3, 0, 56, 2767248443);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t20;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
__storeI328($l3, 0);
$l14 = $l12 * (0.5);
do {
do {
$t22 = (($l4 & 1) === 0);
if ($t22) { break 1; }
__storeI64($l3 + 8, 0);
__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l15 = $l12 * (0.14);
__storeF64($l3 + 16, $l15);
$l16 = $l12;
break 2;
} while (false);
$l2 = ($l3 + 8) & 0xFFFFFFFF;
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328((($l3 + 56) & 0xFFFFFFFF), 1);
$l16 = $l12 * (0.86);
$l15 = $l14;
$l14 = 0.0;
} while (false);
__storeI32($l6 + 4024, $l3);
__storeI328((($l3 + 168) & 0xFFFFFFFF), 3);
__storeF64((($l3 + 128) & 0xFFFFFFFF), $l12);
__storeF64((($l3 + 120) & 0xFFFFFFFF), $l14);
__storeI328((($l3 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l3 + 72) & 0xFFFFFFFF), $l15);
__storeF64((($l3 + 64) & 0xFFFFFFFF), $l16);
__storeI32($l6 + 4105, $l9);
__storeI328($l6 + 4104, 1);
__storeI64($l6 + 4040, $l13);
__storeI64($l6 + 4032, 4);
__storeI32($l6 + 4028, 0);
F842::run(($l6 + 376) & 0xFFFFFFFF);
__storeI32($l6 + 3404, $l9);
__storeI328($l6 + 3411, 3);
__storeF64($l6 + 3184, $l10);
$l14 = 0.0;
$t23 = F139::run($l0, ($l6 + 376) & 0xFFFFFFFF);
$l3 = $t23;
do {
$l10 = ((\ceil((((($l10 * (0.822265625)) + $l11) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)) - $l12;
$t24 = (((int)(($l10 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l14 = $l10;
$t25 = ($l10 != (0.0));
if ($t25) { break 1; }
$l14 = 0.0;
} while (false);
__storeF64($l6 + 184, $l14);
__storeI64($l6 + 176, 0);
__fill($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, 0, 80);
$t26 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l6 + 176) & 0xFFFFFFFF);
$l2 = $t26;
__storeI64($l6 + 152, 0);
__storeI64($l6 + 144, 0);
__storeF64($l6 + 168, $l12);
__storeF64($l6 + 160, $l12);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 136, 0);
F145::run(($l6 + 272) & 0xFFFFFFFF, 13, ($l6 + 144) & 0xFFFFFFFF, $l3, $l2, 0, 0, ($l6 + 120) & 0xFFFFFFFF);
$t27 = F147::run(($l6 + 272) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l13 = $t27;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t28;
$t29 = !(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t29) { break 2; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
$l2 = ($l13 & 0xFFFFFFFF);
$l4 = 0;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l17);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l3);
F148::run(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t33;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t34;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t35;
__storeI64($l0 + 3096, $l18);
__storeI64($l0 + 3088, $l17);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
$l4 = (int)(($l18 === 0));
} while (false);
F1397::run(((($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l6 + 3504) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t36;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t37) === 0);
if ($t38) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t39;
__storeI64($l6 + 112, $l18);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 104, $t40);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 96, $t41);
do {
do {
$t42 = ($l18 > 0);
if ($t42) { break 1; }
$t43 = ($l18 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F73::run(($l6 + 96) & 0xFFFFFFFF);
} while (false);
$t44 = !(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t44) { break 4; }
do {
$t45 = ($l4 === 0);
if ($t45) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l17);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l3);
F148::run(($l6 + 24) & 0xFFFFFFFF, $l17, $l17, 2767248443);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t46;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t47;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t48);
__storeI64($l0 + 3088, $l13);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l3);
} while (false);
$l3 = ($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l3 + 264) & 0xFFFFFFFF;
do {
$t49 = __loadI64((($l3 + 280) & 0xFFFFFFFF));
$t50 = ($t49 < 1);
if ($t50) { break 1; }
F64::run($l0);
} while (false);
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t51);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t52);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t53);
} while (false);
$l10 = 0.0;
do {
$l11 = (($l8 * (0.72)) - $l12) * (0.5);
$t54 = (((int)(($l11 >= (0.0)))) === 0);
if ($t54) { break 1; }
$l10 = $l11;
$t55 = ($l11 != (0.0));
if ($t55) { break 1; }
$l10 = 0.0;
} while (false);
do {
$l10 = $l12 + $l10;
$t56 = ($l8 < $l10);
if ($t56) { break 1; }
$t57 = ($l10 != $l10);
if ($t57) { break 1; }
do {
$t58 = ($l8 == $l10);
if ($t58) { break 1; }
$l8 = $l10;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
$t59 = F1215::run(($l6 + 272) & 0xFFFFFFFF);
$l0 = $t59;
__storeI328($l6 + 24, 8);
__storeI32($l6 + 32, $l0);
$l14 = $l12 + $l14;
__storeF64($l6 + 40, $l8);
$l10 = 0.0;
do {
$l11 = $l12 - $l8;
$t60 = (((int)(($l11 >= (0.0)))) === 0);
if ($t60) { break 1; }
$l10 = $l11;
$t61 = ($l11 != (0.0));
if ($t61) { break 1; }
$l10 = 0.0;
} while (false);
F1191::run($l1, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 4120) & 0xFFFFFFFF, $l7, $l14, $l8, $l10, $l12, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 4192) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1383624221, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383624221, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1383624221, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
