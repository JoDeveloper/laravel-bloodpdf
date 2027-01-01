<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1740 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F880::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
break 2;
} while (false);
F881::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
} while (false);
do {
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = (($l6 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = (($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
F48::run(1889243560, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l4 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI328U((($l4 + 3035) & 0xFFFFFFFF));
$t10 = ($t9 === 20);
if ($t10) { break 1; }
if (($addr = $l4 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 === 2);
if ($t12) { break 1; }
if (($addr = $l4 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
F879::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l4, (($l6 === 0)) ? 1298688 : $t13, $l6, $l3);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 216, $t15);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t16);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t17);
do {
do {
do {
$t18 = __loadI328U((($l4 + 3035) & 0xFFFFFFFF));
$l1 = $t18;
$t19 = ($l1 > 7);
if ($t19) { break 1; }
$t20 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 168;
if ($t20) { break 2; }
} while (false);
$t21 = F1208::run($l1);
$t22 = $t21 & 1;
if ($t22) { break 1; }
if (($addr = $l4 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
F1618::run($l0, $l2, $l4, ($l5 + 200) & 0xFFFFFFFF);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 3; }
F64::run(($l5 + 200) & 0xFFFFFFFF);
break 3;
} while (false);
F1541::run(($l5 + 160) & 0xFFFFFFFF, $l2, ($l5 + 200) & 0xFFFFFFFF, $l4);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t28;
do {
$t29 = ($l6 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t30 = ($l7 !== 0);
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, $l0, ($l5 + 160) & 0xFFFFFFFF, 40);
break 3;
} while (false);
$l8 = 0.0;
F142::run(($l5 + 128) & 0xFFFFFFFF, $l4, 0.0);
F143::run(($l5 + 96) & 0xFFFFFFFF, $l4);
F507::run(($l5 + 64) & 0xFFFFFFFF, $l4, 0.0);
$l9 = 0.0;
do {
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = (((($t31 + $t32) + $t33) + $t34) + $t35) + $t36;
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l10 + $t37;
$t38 = (((int)(($l11 >= (0.0)))) === 0);
if ($t38) { break 1; }
$l9 = $l11;
$t39 = ($l11 != (0.0));
if ($t39) { break 1; }
$l9 = 0.0;
} while (false);
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l10 + $t40;
$t41 = (((int)(($l10 >= (0.0)))) === 0);
if ($t41) { break 1; }
$l8 = $l10;
$t42 = ($l10 != (0.0));
if ($t42) { break 1; }
$l8 = 0.0;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l8);
__storeF64($l0, $l9);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 2;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 224) & 0xFFFFFFFF;
}
}
