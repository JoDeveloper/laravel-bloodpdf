<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l16 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t2 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = F155::run($l17);
$l18 = $t3;
if (($addr = $l17 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t4;
if (($addr = $l17 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t5;
do {
do {
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t6;
$l17 = $l11 & ((int)((($l12 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))));
$t7 = $l17;
if ($t7) { break 1; }
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = (($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN))))) !== 1);
if ($t9) { break 2; }
} while (false);
$l22 = 0.0;
$l23 = 0.0;
do {
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t10;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = ($l9 - $l24) - $t11;
$t12 = (((int)(($l25 >= (0.0)))) === 0);
if ($t12) { break 1; }
$l23 = $l25;
$t13 = ($l25 != (0.0));
if ($t13) { break 1; }
$l23 = 0.0;
} while (false);
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t14;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = ($l10 - $l25) - $t15;
$t16 = (((int)(($l26 >= (0.0)))) === 0);
if ($t16) { break 1; }
$l22 = $l26;
$t17 = ($l26 != (0.0));
if ($t17) { break 1; }
$l22 = 0.0;
} while (false);
__storeF64($l16 + 160, $l22);
__storeF64($l16 + 152, $l23);
__storeF64($l16 + 144, $l25);
__storeF64($l16 + 136, $l24);
do {
$t18 = ($l17 === 0);
if ($t18) { break 1; }
__storeI64($l16 + 168, 0);
__storeI64($l16 + 176, 0);
__storeI64($l16 + 184, 0);
$l11 = ($l1 + 3176) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l27 = ($l16 + 200) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = !(($l12 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
F484::run(($l16 + 192) & 0xFFFFFFFF, $l11);
do {
if (($addr = $l16 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = $t20;
if ($t21) { break 1; }
__copy($__bloodpdfEngineM, $l17, $l27, 136);
__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F485::run(($l16 + 168) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t22;
continue 1;
}
} while (false);
F486::run($l1, $l2, ($l16 + 168) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t23;
$t24 = (($l18 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))))) !== 1);
if ($t24) { break 1; }
__storeI64($l16 + 616, 0);
__storeI64($l16 + 624, 0);
__storeI64($l16 + 632, 0);
$l11 = ($l1 + 3200) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l27 = ($l16 + 200) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = !(($l13 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t25) { break 2; }
F484::run(($l16 + 192) & 0xFFFFFFFF, $l11);
do {
if (($addr = $l16 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 1; }
__copy($__bloodpdfEngineM, $l17, $l27, 136);
__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F485::run(($l16 + 616) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t28;
continue 1;
}
} while (false);
F486::run($l1, $l2, ($l16 + 616) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 64, $t29);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 56, $t30);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 48, $t31);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 40, $t32);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 72, $t33);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 80, $t34);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 88, $t35);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 96, $t36);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 104, $t37);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 112, $t38);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 120, $t39);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 128, $t40);
$t41 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l16 + 40) & 0xFFFFFFFF);
$l17 = $t41;
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeF64($l16 + 32, $l10);
__storeF64($l16 + 24, $l9);
F145::run($l0, $l3, ($l16 + 8) & 0xFFFFFFFF, $l5, $l17, 0, 0, $l15);
F872::run($l1, $l0, $l4, $l14);
F961::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l16 + 640) & 0xFFFFFFFF;
return;
} while (false);
F48::run(530330718, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
