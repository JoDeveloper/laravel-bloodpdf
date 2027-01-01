<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F797 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l21 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l21;
$l22 = 1;
$l23 = $l5;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l11 & 1) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l23 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI64((((($t3 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l22 = (int)(!(($l8 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)));
} while (false);
do {
$t5 = ($l7 > (0.0));
if ($t5) { break 1; }
$t6 = $l22;
if ($t6) { break 7; }
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l23 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t9 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = 0.0;
$l25 = 0.0;
do {
$t10 = (($l16 & 1) === 0);
if ($t10) { break 1; }
$l25 = 0.0;
$t11 = (((int)(($l15 > (0.5)))) === 0);
if ($t11) { break 1; }
$l25 = 0.0;
if (($addr = $l22 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12 - $l15;
$t13 = (((int)(((\abs($l15)) > (0.5)))) === 0);
if ($t13) { break 1; }
$l25 = $l15;
} while (false);
if (($addr = $l22 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t15;
$l25 = $l25 + $l26;
$t16 = (((int)(($l25 >= (0.0)))) === 0);
if ($t16) { break 1; }
$l24 = $l25;
$t17 = ($l25 != (0.0));
if ($t17) { break 1; }
$l24 = 0.0;
} while (false);
$l25 = $l4 + $l15;
if (($addr = $l22 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t18;
$l15 = 0.0;
$l4 = 0.0;
do {
$l3 = $l3 + ($l24 - $l26);
$t19 = (((int)(($l3 >= (0.0)))) === 0);
if ($t19) { break 1; }
$l4 = $l3;
$t20 = ($l3 != (0.0));
if ($t20) { break 1; }
$l4 = 0.0;
} while (false);
__storeF64($l21 + 184, $l24);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l21 + 168, $l25 + $t21);
$l24 = $l6 + $l27;
__storeF64($l21 + 176, $l24);
$l9 = ($l13 & 1) ? $l9 : (0.0);
$l24 = $l9 + $l24;
__storeF64($l21 + 192, $l7);
$l25 = $l25 + $l2;
do {
$l7 = ($l7 - $l9) - (($l14 & 1) ? $l10 : (0.0));
$t22 = (((int)(($l7 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l15 = $l7;
$t23 = ($l7 != (0.0));
if ($t23) { break 1; }
$l15 = 0.0;
} while (false);
__storeF64($l21 + 160, $l15);
__storeF64($l21 + 152, $l4);
__storeF64($l21 + 144, $l24);
__storeF64($l21 + 136, $l25);
do {
do {
$t24 = (($l11 & 1) === 0);
if ($t24) { break 1; }
F611::run(($l21 + 112) & 0xFFFFFFFF, $l0, $l5, $l8);
break 2;
} while (false);
__storeI64($l21 + 128, 0);
__storeI64($l21 + 120, 0);
__storeI64($l21 + 112, 0);
} while (false);
$l22 = ($l0 + 2616) & 0xFFFFFFFF;
F596::run(($l21 + 8) & 0xFFFFFFFF, $l1, ($l21 + 168) & 0xFFFFFFFF, ($l21 + 136) & 0xFFFFFFFF, $l13, $l14, ($l21 + 112) & 0xFFFFFFFF, ($l0 + 1304) & 0xFFFFFFFF, ($l0 + 2144) & 0xFFFFFFFF, $l22);
do {
$t25 = (($l17 & 1) === 0);
if ($t25) { break 1; }
$t26 = $l12 & 1;
if ($t26) { break 1; }
$l1 = (($l14 & 1) ? 0 : 2) | (($l13 ^ 4294967295) & 1);
$t27 = ($l1 === 0);
if ($t27) { break 1; }
$t28 = F147::run(($l21 + 8) & 0xFFFFFFFF, $l22);
$l28 = $t28;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t29;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t30;
do {
$t31 = (($l18 & 1) === 0);
if ($t31) { break 1; }
$t32 = !(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t32) { break 5; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l29);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l22);
F148::run(($l21 + 200) & 0xFFFFFFFF, $l29, $l29, 2224326369);
if (($addr = $l21 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t35;
if (($addr = $l21 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t36;
if (($addr = $l21 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t37);
__storeI64($l0 + 2624, $l29);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l22);
} while (false);
$l14 = ($l22 + (__mul32((($l28 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l14 + 584) & 0xFFFFFFFF), $l20);
__storeF64((($l14 + 576) & 0xFFFFFFFF), $l19);
} while (false);
$t38 = !(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t38) { break 5; }
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l29);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l22);
F148::run(($l21 + 200) & 0xFFFFFFFF, $l29, $l29, 2224326369);
if (($addr = $l21 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t41;
if (($addr = $l21 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t42;
if (($addr = $l21 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t43);
__storeI64($l0 + 2624, $l29);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l22);
} while (false);
__storeI328((((($l22 + (__mul32((($l28 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l1);
} while (false);
do {
$t44 = (($l11 & 1) === 0);
if ($t44) { break 1; }
F558::run($l0, $l5, ($l21 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
if (($addr = $l21 + 111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l21 + 111, $t45 & 191);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t46;
$t47 = (($l23 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t47) { break 5; }
F48::run(1112163184, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1112163184, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t48;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l21 + 216, 0);
__storeI64($l21 + 208, $l28);
__storeI32($l21 + 204, 0);
__storeI32($l21 + 200, $l11);
F559::run(($l21 + 200) & 0xFFFFFFFF, $l28, $l28, 2224326369);
if (($addr = $l21 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t51;
if (($addr = $l21 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t52;
if (($addr = $l21 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t53);
__storeI64($l0 + 2648, $l23);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l11);
} while (false);
F762::run(((($l11 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l8, ($l21 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l21 + 224) & 0xFFFFFFFF;
}
}
