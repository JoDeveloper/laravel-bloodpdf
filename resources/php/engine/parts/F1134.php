<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1134 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0.0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0.0;
$l85 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 8384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
if (($addr = $l1 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
$t1 = ($l11 === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
do {
if (($addr = $l1 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l10 + 4080, 0);
__storeI64($l10 + 4072, $l11);
__storeI32($l10 + 4068, 0);
__storeI32($l10 + 4064, $l12);
F749::run(($l10 + 4064) & 0xFFFFFFFF, $l11, $l11, 814964079);
if (($addr = $l10 + 4064) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
if (($addr = $l10 + 4072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
if (($addr = $l10 + 4080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2872, $t7);
__storeI64($l1 + 2864, $l11);
__storeI32($l1 + 2860, 0);
__storeI32($l1 + 2856, $l12);
} while (false);
do {
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l2 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = __mul32((($l2 & 0xFFFFFFFF)), 584);
$t11 = __loadI64((((($t10 + $l13) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l14 = $t11;
$t12 = (($l3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$l15 = ($l1 + 1304) & 0xFFFFFFFF;
$l16 = ($l1 + 2144) & 0xFFFFFFFF;
$l17 = ($l1 + 1896) & 0xFFFFFFFF;
$l18 = ($l1 + 2616) & 0xFFFFFFFF;
F750::run(($l10 + 4064) & 0xFFFFFFFF, $l12, $l15, $l16, $l17, $l18, $l9, 1);
__storeI64($l10 + 4056, 0);
__storeI64($l10 + 4048, 0);
__storeI64($l10 + 4040, 0);
F78::run(($l10 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, 48, 0, 3925885365);
__storeI64($l10 + 4024, 0);
__storeI32($l10 + 4020, 0);
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 4032, $t13);
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l10 + 4016, $t14);
$l19 = (($l6 > (0.0))) ? $l5 : (0.0);
$l20 = ($l12 + 2576) & 0xFFFFFFFF;
$l21 = $l4 + (0.02);
$l22 = ((($l10 + 8304) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l10 + 7408) & 0xFFFFFFFF;
$l24 = ((($l10 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ($l10 + 7144) & 0xFFFFFFFF;
$l26 = ($l10 + 5816) & 0xFFFFFFFF;
$l27 = $l3;
$l28 = 0.0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$l11 = $l27;
$t15 = !(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !(($l2 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = ($t18 + $l13) & 0xFFFFFFFF;
$t19 = __loadI64((($l29 + 88) & 0xFFFFFFFF));
$l30 = $t19;
$t20 = !(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t20) { break 4; }
$l1 = 0;
do {
if (($addr = $l10 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI32((($l29 + 80) & 0xFFFFFFFF));
$l29 = $t22;
$l31 = ((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t23 = __loadI32((((($l29 + $l31) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l32 = $t23;
$t24 = !(($l32 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l10 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((($t25 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t26;
} while (false);
if (($addr = $l10 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = !(($l1 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN));
if ($t28) { break 5; }
if (($addr = $l10 + 4320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = __loadI328U((((($t29 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l33 = 122 >> ($t30 & 31);
$l34 = (int)(!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
$t31 = $l34;
if ($t31) { break 2; }
$t32 = (($l33 & 1) === 0);
if ($t32) { break 2; }
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 === 0);
if ($t34) { break 10; }
$t35 = __loadI6432U($l10 + 4040);
F85::run($t35);
break 10;
} while (false);
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 === 0);
if ($t37) { break 9; }
$t38 = __loadI6432U($l10 + 4040);
F85::run($t38);
break 9;
} while (false);
$t39 = F1141::run($l29, $l30, $l11);
$l27 = $t39;
if (($addr = $l10 + 5968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 4008, $t40);
if (($addr = $l10 + 5944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 4000, $t41);
if (($addr = $l10 + 5920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3992, $t42);
if (($addr = $l10 + 5896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3984, $t43);
if (($addr = $l10 + 6048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3976, $t44);
if (($addr = $l10 + 6040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3968, $t45);
if (($addr = $l10 + 6032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3960, $t46);
if (($addr = $l10 + 7248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t47;
if (($addr = $l10 + 7272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t48;
if (($addr = $l10 + 7224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t49;
if (($addr = $l10 + 7152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t50;
$l30 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t51 = (($l30 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t51) { break 4; }
F1142::run(($l10 + 3752) & 0xFFFFFFFF, ($l10 + 4064) & 0xFFFFFFFF, $l12, $l2, $l11, $l8, ($l10 + 4040) & 0xFFFFFFFF);
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t52;
$t53 = (($l2 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t53) { break 5; }
F48::run(1962942682, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 8184, 0);
__storeI64($l10 + 8192, 0);
__storeI64($l10 + 8200, 0);
__storeI64($l10 + 8208, 0);
F1143::run(($l10 + 4064) & 0xFFFFFFFF, $l12, $l2);
do {
$l40 = (\is_int($v64 = $l27 - $l11) ? $v64 : __sub64($l27, $l11));
$t54 = (($l27 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
do {
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t55;
$t56 = !(($l2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t56) { break 1; }
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t57;
do {
if (($addr = $l12 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l10 + 7776, 0);
__storeI64($l10 + 7768, $l30);
__storeI32($l10 + 7764, 0);
__storeI32($l10 + 7760, $l1);
F959::run(($l10 + 7760) & 0xFFFFFFFF, $l30, $l30, 2696491695);
if (($addr = $l10 + 7760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t60;
if (($addr = $l10 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t61;
if (($addr = $l10 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 2568, $t62);
__storeI64($l12 + 2560, $l30);
__storeI32($l12 + 2556, 0);
__storeI32($l12 + 2552, $l1);
} while (false);
$l1 = ($l1 + $l13) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 8304) & 0xFFFFFFFF, $l1, 80);
__storeI328($l1, 0);
do {
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = !(($l2 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t65 + $l13) & 0xFFFFFFFF;
$l29 = ($l1 + 104) & 0xFFFFFFFF;
$t66 = __loadI64((($l1 + 112) & 0xFFFFFFFF));
$l41 = $t66;
$l32 = ($l1 + 80) & 0xFFFFFFFF;
$l31 = ($l1 + 88) & 0xFFFFFFFF;
$t67 = __loadI64((($l1 + 136) & 0xFFFFFFFF));
$l42 = $t67;
$l43 = $l42;
$t68 = __loadI32((($l1 + 128) & 0xFFFFFFFF));
$l44 = (($l42 === 0)) ? 1298688 : $t68;
$l45 = $l44;
do {
$t69 = __loadI64((($l1 + 160) & 0xFFFFFFFF));
$l30 = $t69;
$t70 = ($l30 === 0);
if ($t70) { break 1; }
$t71 = __loadI32((($l1 + 152) & 0xFFFFFFFF));
$l45 = $t71;
$l43 = $l30;
} while (false);
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t72;
$l47 = (int)(($l41 === 0));
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t73;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t74;
$t75 = __loadI64((($l1 + 416) & 0xFFFFFFFF));
__storeI64($l10 + 8288, $t75);
$t76 = __loadI64((($l1 + 424) & 0xFFFFFFFF));
__storeI64($l10 + 8296, $t76);
$t77 = __loadI64((($l1 + 208) & 0xFFFFFFFF));
$l48 = $t77;
$t78 = __loadI64((($l1 + 352) & 0xFFFFFFFF));
$l49 = $t78;
$t79 = __loadI32((($l1 + 176) & 0xFFFFFFFF));
$l31 = $t79;
$t80 = __loadI64((($l1 + 184) & 0xFFFFFFFF));
$l50 = $t80;
$t81 = __loadI32((($l1 + 224) & 0xFFFFFFFF));
$l51 = $t81;
$t82 = __loadI64((($l1 + 232) & 0xFFFFFFFF));
$l52 = $t82;
$t83 = __loadI32((($l1 + 368) & 0xFFFFFFFF));
$l53 = $t83;
$t84 = __loadI64((($l1 + 376) & 0xFFFFFFFF));
$l54 = $t84;
if (($addr = $l1 + 579) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l55 = $t85;
if (($addr = $l1 + 578) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t86;
if (($addr = $l1 + 577) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t87;
if (($addr = $l1 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$l58 = $t88;
if (($addr = $l1 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t89;
if (($addr = $l1 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t90;
if (($addr = $l1 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t91;
if (($addr = $l1 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t92;
$t93 = __loadI64((($l1 + 440) & 0xFFFFFFFF));
__storeI64($l10 + 8280, $t93);
$t94 = __loadI64((($l1 + 432) & 0xFFFFFFFF));
__storeI64($l10 + 8272, $t94);
$t95 = __loadI64((($l1 + 448) & 0xFFFFFFFF));
__storeI64($l10 + 8256, $t95);
$t96 = __loadI64((($l1 + 456) & 0xFFFFFFFF));
__storeI64($l10 + 8264, $t96);
$t97 = __loadI64((($l1 + 464) & 0xFFFFFFFF));
__storeI64($l10 + 8240, $t97);
$t98 = __loadI64((($l1 + 472) & 0xFFFFFFFF));
__storeI64($l10 + 8248, $t98);
$l62 = (int)(($l54 === 0));
$l63 = (int)(($l52 === 0));
$l64 = (int)(($l50 === 0));
$l65 = (int)(($l49 === 0));
if (($addr = $l1 + 572) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$l66 = $t99;
if (($addr = $l1 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t100;
if (($addr = $l1 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t101;
if (($addr = $l1 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l69 = $t102;
$l30 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l32 = 0;
$l73 = 0;
do {
$l74 = (int)(($l40 === 0));
$t103 = $l74;
if ($t103) { break 1; }
$t104 = F267::run($l40, 8, 2696491695);
$l73 = $t104;
$t105 = F267::run($l40, 1, 2696491695);
$l75 = $t105;
$t106 = F267::run($l40, 1, 2696491695);
$l76 = $t106;
F78::run(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 24, $l40, 0, 2696491695);
$l71 = ($l73 & 0xFFFFFFFF);
$l72 = ($l75 & 0xFFFFFFFF);
$l70 = ($l76 & 0xFFFFFFFF);
if (($addr = $l10 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t107;
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t108;
} while (false);
$l77 = ($l47) ? 1298688 : $l46;
$l62 = ($l62) ? 1298688 : $l53;
$l63 = ($l63) ? 1298688 : $l51;
$l64 = ($l64) ? 1298688 : $l31;
$l61 = ($l65) ? 1298688 : $l61;
$l53 = ($l1 + 392) & 0xFFFFFFFF;
__storeI64($l10 + 8232, $l73);
__storeI64($l10 + 8224, 0);
__storeI32($l10 + 8220, 0);
__storeI32($l10 + 8216, $l32);
$l73 = (\is_int($v64 = $l39 - $l11) ? $v64 : __sub64($l39, $l11));
$l78 = ((($l39 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? 0 : $l73;
if (($addr = $l10 + 7416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l79 = $t109;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l30 === $l40);
if ($t110) { break 2; }
$t111 = ($l30 === $l78);
if ($t111) { break 5; }
$l76 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
do {
$l73 = (\is_int($v64 = $l30 + $l11) ? $v64 : __add64($l30, $l11));
$l31 = ($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l31 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = ($t112 !== 1);
if ($t113) { break 1; }
__storeI64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$t114 = F74::run(($l10 + 8216) & 0xFFFFFFFF, 24, 2696491695);
$l1 = $t114;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l30 = $l76;
continue 2;
} while (false);
__storeI64($l10 + 7968, 0);
__storeI64($l10 + 7960, 0);
__storeI64($l10 + 7952, 0);
F1144::run(($l10 + 8184) & 0xFFFFFFFF, ($l10 + 4064) & 0xFFFFFFFF, $l8, $l29, $l39, $l73, $l77, $l41, $l44, $l42, $l45, $l43, $l64, $l50, $l48, $l63, $l52, $l60, $l4, $l58, $l57, 1, $l56, $l55, $l61, $l49, $l62, $l54, ($l10 + 8288) & 0xFFFFFFFF, ($l10 + 8272) & 0xFFFFFFFF, ($l10 + 8256) & 0xFFFFFFFF, ($l10 + 8240) & 0xFFFFFFFF, $l68, $l53, $l20, ($l10 + 8304) & 0xFFFFFFFF, $l73, $l66, ($l10 + 7952) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 7968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 === 0);
if ($t116) { break 1; }
$t117 = __loadI6432U($l10 + 7952);
F85::run($t117);
} while (false);
$l1 = ($l30 & 0xFFFFFFFF);
if (($addr = $l10 + 8208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((($l71 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t118);
if (($addr = $l10 + 8200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8176, $t119);
if (($addr = $l10 + 8192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8168, $t120);
if (($addr = $l10 + 8184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8160, $t121);
__storeI64($l10 + 8184, 0);
__storeI64($l10 + 8192, 0);
__storeI64($l10 + 8200, 0);
do {
if (($addr = $l31 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t122;
$t123 = ($l46 === 4294967295);
if ($t123) { break 1; }
$l32 = 0;
do {
if (($addr = $l10 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = !(($l46 ^ \PHP_INT_MIN) < ($t124 ^ \PHP_INT_MIN));
if ($t125) { break 1; }
if (($addr = $l10 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t127 = __loadI32((($t126 + (($l46 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = $t127;
} while (false);
if (($addr = $l10 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = !(($l32 ^ \PHP_INT_MIN) < ($t128 ^ \PHP_INT_MIN));
if ($t129) { break 5; }
if (($addr = $l10 + 4320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t131 = __loadI328U((((($t130 + ((($l32 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t132 = ($t131 !== 1);
if ($t132) { break 1; }
__storeI328((($l72 + $l1) & 0xFFFFFFFF), 1);
} while (false);
$l47 = ($l70 + $l1) & 0xFFFFFFFF;
$l51 = ($l72 + $l1) & 0xFFFFFFFF;
$l73 = (\is_int($v64 = $l27 - $l73) ? $v64 : __sub64($l27, $l73));
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t133;
$l1 = 25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l30 === 0);
if ($t134) { break 2; }
do {
do {
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = ($t135 + $l1) & 0xFFFFFFFF;
$t136 = __loadI6416U((($l32 + 4294967293) & 0xFFFFFFFF));
$l75 = $t136;
$t137 = __ltu64((((($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l73 : $l75), 2);
if ($t137) { break 1; }
__storeI328($l47, 1);
break 2;
} while (false);
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = $t138 & 1;
if ($t139) { break 1; }
$l46 = 0;
do {
if (($addr = $l10 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = __loadI32((($l32 + 4294967271) & 0xFFFFFFFF));
$l32 = $t141;
$t142 = !(($l32 ^ \PHP_INT_MIN) < ($t140 ^ \PHP_INT_MIN));
if ($t142) { break 1; }
if (($addr = $l10 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t144 = __loadI32((($t143 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l46 = $t144;
} while (false);
if (($addr = $l10 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = !(($l46 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN));
if ($t146) { break 6; }
if (($addr = $l10 + 4320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t148 = __loadI328U((((($t147 + ((($l46 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t149 = ($t148 !== 1);
if ($t149) { break 1; }
__storeI328($l51, 1);
} while (false);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t150 = F74::run(($l10 + 8216) & 0xFFFFFFFF, 24, 2696491695);
$l1 = $t150;
if (($addr = $l10 + 8176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t151);
if (($addr = $l10 + 8168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t152);
if (($addr = $l10 + 8160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t153);
$l30 = $l76;
continue 1;
}
} while (false);
$l50 = 0;
__storeI64($l10 + 8152, 0);
__storeI64($l10 + 8144, 0);
__storeI64($l10 + 8136, 0);
if (($addr = $l10 + 8216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t154;
if (($addr = $l10 + 8224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t155;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l76 = $l50;
$t156 = ($l40 === $l76);
if ($t156) { break 2; }
$t157 = ($l76 === $l78);
if ($t157) { break 4; }
$l50 = (\is_int($v64 = $l76 + 1) ? $v64 : __add64($l76, 1));
$l31 = ($l29 + ((((((\is_int($v64 = $l76 + $l11) ? $v64 : __add64($l76, $l11))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l31 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$t159 = $t158;
if ($t159) { continue 1; }
$l73 = (\is_int($v64 = $l40 - $l76) ? $v64 : __sub64($l40, $l76));
$l32 = 24;
$l47 = ($l45 + (__mul32((($l76 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t160;
$l30 = 0;
$l1 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t161 = ($l49 === $l30);
if ($t161) { continue 2; }
do {
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t163 = __loadI6416U((($t162 + $l1) & 0xFFFFFFFF));
$l75 = $t163;
$l75 = ((($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l73 : $l75;
$t164 = (($l75 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t164) { break 1; }
$t165 = !(($l76 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t165) { break 5; }
if (($addr = $l47 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = !(($l30 ^ \PHP_INT_MIN) < ($t166 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
if (($addr = $l47) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t169 = __loadF64((($t168 + $l32) & 0xFFFFFFFF));
$l4 = $t169;
$t170 = F68::run(($l10 + 8136) & 0xFFFFFFFF, 32, 2696491695);
$l46 = $t170;
__storeF64($l46 + 24, $l4);
__storeI64($l46 + 16, $l75);
__storeI64($l46 + 8, (\is_int($v64 = $l75 + $l76) ? $v64 : __add64($l75, $l76)));
__storeI64($l46, $l76);
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l1 = ($l1 + 28) & 0xFFFFFFFF;
$l32 = ($l32 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l30 = 1;
if (($addr = $l10 + 8144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l80 = $t171;
$l52 = (((1 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : 1;
$l46 = 0;
if (($addr = $l10 + 8136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t172;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t173 = ($l30 !== $l52);
if ($t173) { break 1; }
$l46 = ($l70 + 1) & 0xFFFFFFFF;
$l47 = ($l71 + 8) & 0xFFFFFFFF;
$l43 = 0;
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
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t174 = ($l43 === $l80);
if ($t174) { break 1; }
$l1 = ($l31 + (((($l43 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t175;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t176;
$l76 = ((($l50 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l52 : $l50;
$l43 = (\is_int($v64 = $l43 + 1) ? $v64 : __add64($l43, 1));
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t177;
$l4 = 0.0;
$l49 = 0;
$l75 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l75;
$t178 = ($l76 === $l30);
if ($t178) { break 7; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30));
$t179 = (($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t179) { break 5; }
$t180 = !(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t180) { break 4; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$t181 = __loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t182 = $t181;
if ($t182) { continue 1; }
$t183 = !(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t183) { break 3; }
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
$t184 = __loadF64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t184;
continue 1;
}
} while (false);
do {
if (($addr = $l10 + 8152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = ($t185 === 0);
if ($t186) { break 1; }
F85::run($l31);
} while (false);
$l50 = 0;
$l1 = 0;
$l30 = 0;
do {
$t187 = $l74;
if ($t187) { break 1; }
F85::run($l70);
F85::run($l72);
F78::run(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l40, 0, 2696491695);
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t188;
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t189;
} while (false);
__storeI64($l10 + 8128, $l30);
__storeI64($l10 + 8120, 0);
__storeI32($l10 + 8116, 0);
__storeI32($l10 + 8112, $l1);
$l72 = ($l29 + 28) & 0xFFFFFFFF;
if (($addr = $l10 + 8232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t190;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t191 = ($l50 === $l54);
if ($t191) { break 1; }
$t192 = ($l50 !== $l78);
if ($t192) { break 2; }
F48::run(1348245847, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t193 = $l74;
if ($t193) { break 1; }
F85::run($l71);
} while (false);
$t194 = __loadI64(0 + 1298456);
$l30 = $t194;
$l73 = $l30 & 4294967295;
__storeI64(0 + 1298456, ((($l73 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l73 + 1) ? $v64 : __add64($l73, 1)))) | ($l30 & -4294967296));
F1145::run($l45, ($l45) ? ((($l81 === 0)) ? $l54 : 0) : $l54, $l81);
__storeI6432(0 + 1298456, $l30);
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t195;
$t196 = !(($l2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t196) { break 7; }
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t197;
do {
if (($addr = $l12 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t199 = ($t198 !== 0);
if ($t199) { break 1; }
__storeI64($l10 + 7776, 0);
__storeI64($l10 + 7768, $l30);
__storeI32($l10 + 7764, 0);
__storeI32($l10 + 7760, $l1);
F959::run(($l10 + 7760) & 0xFFFFFFFF, $l30, $l30, 2696491695);
if (($addr = $l10 + 7760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t200;
if (($addr = $l10 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t201;
if (($addr = $l10 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 2568, $t202);
__storeI64($l12 + 2560, $l30);
__storeI32($l12 + 2556, 0);
__storeI32($l12 + 2552, $l1);
} while (false);
do {
$l1 = ($l1 + $l13) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
F953::run($l1);
} while (false);
__copy($__bloodpdfEngineM, $l1, ($l10 + 8304) & 0xFFFFFFFF, 80);
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t205;
$t206 = __loadI64((((($l1 + $l13) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF));
$t207 = (($t206 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t207) { break 2; }
F1146::run($l23, $l79);
break 14;
} while (false);
$t208 = ($l50 === $l40);
if ($t208) { break 2; }
$l31 = ($l50 & 0xFFFFFFFF);
$l1 = ($l45 + ((($l31 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l51 = 0;
do {
$l82 = (\is_int($v64 = $l50 + $l11) ? $v64 : __add64($l50, $l11));
$l46 = ($l29 + (((($l82 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l46 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t209;
$t210 = ($l32 === 4294967295);
if ($t210) { break 1; }
if (($addr = $l10 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = !(($l32 ^ \PHP_INT_MIN) < ($t211 ^ \PHP_INT_MIN));
if ($t212) { break 1; }
if (($addr = $l10 + 5480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t214 = __loadI32((($t213 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l51 = $t214;
} while (false);
$l83 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t215;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l76 = $t216;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t217;
do {
if (($addr = $l46 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$t219 = ($t218 !== 1);
if ($t219) { break 1; }
F153::run($l47, $l76, $l43);
__storeI64($l10 + 7880, 0);
__storeI64($l10 + 7872, 0);
__storeI64($l10 + 7864, 0);
__storeI64($l10 + 7944, 0);
__storeF64($l10 + 7936, $l69);
__storeI64($l10 + 7928, 0);
__storeF64($l10 + 7920, $l67);
F145::run(($l10 + 7760) & 0xFFFFFFFF, 10, ($l10 + 7920) & 0xFFFFFFFF, $l51, 0, 0, 0, ($l10 + 7864) & 0xFFFFFFFF);
F113::run(($l10 + 8112) & 0xFFFFFFFF, ($l10 + 7760) & 0xFFFFFFFF);
$l50 = $l83;
continue 10;
} while (false);
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l70 = $t220;
$t221 = __loadF64((($l71 + (($l31 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l68 = $t221;
$l73 = 0;
$l52 = $l76;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l75 = ((($l73 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l52 : $l73;
$l1 = ($l73 & 0xFFFFFFFF);
$l32 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = ((($l47 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l73;
$t222 = ($l76 === $l30);
if ($t222) { break 2; }
$t223 = ($l75 === $l30);
if ($t223) { break 6; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l73 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t224 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t224;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t225 = $l31 & 4;
if ($t225) { continue 1; }
break;
}
if (($addr = $l46 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t227 = !(($l30 ^ \PHP_INT_MIN) < ($t226 ^ \PHP_INT_MIN));
if ($t227) { break 6; }
if (($addr = $l46) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t228 + ((($l32 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8096, $t229);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8080, $t230);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8088, $t231);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 8104, $t232);
$t233 = __loadI6416U($l10 + 8102);
$l30 = (\is_int($v64 = $l50 + $t233) ? $v64 : __add64($l50, $t233));
$l48 = ((($l40 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l40 : $l30;
$l4 = 0.0;
$l80 = 0;
$l75 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l49 = ((($l48 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l75 : $l48;
$l1 = ($l72 + ((((((\is_int($v64 = $l11 + $l75) ? $v64 : __add64($l11, $l75))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l75;
$t234 = ($l49 === $l30);
if ($t234) { break 2; }
$t235 = !__ltu64(((\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30))), $l39);
if ($t235) { break 10; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t236;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$t237 = $l31;
if ($t237) { continue 1; }
break;
}
$l80 = (\is_int($v64 = $l80 + 1) ? $v64 : __add64($l80, 1));
$t238 = __loadF64((($l71 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t238;
continue 2;
} while (false);
break;
}
$l4 = (((1 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? ($l4 + ($l59 * (__u64tof(((\is_int($v64 = $l80 + -1) ? $v64 : __add64($l80, -1))))))) : $l4;
do {
$t239 = ($l43 !== 0);
if ($t239) { break 1; }
__storeI64($l10 + 7776, 0);
__storeI64($l10 + 7768, $l52);
$l70 = 0;
__storeI32($l10 + 7764, 0);
__storeI32($l10 + 7760, $l47);
F474::run(($l10 + 7760) & 0xFFFFFFFF, $l52, $l52, 2696491695);
if (($addr = $l10 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t240;
if (($addr = $l10 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t241;
if (($addr = $l10 + 7760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t242;
} while (false);
F1147::run(($l10 + 4064) & 0xFFFFFFFF, $l8, ($l47 + ((($l32 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l10 + 8080) & 0xFFFFFFFF, $l42, $l77, $l41, $l57, $l4, 0.0);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 7752, $l43);
__storeI64($l10 + 7744, $l52);
__storeI32($l10 + 7740, $l70);
__storeI32($l10 + 7736, $l47);
__storeF64($l10 + 7912, $l68);
__storeF64($l10 + 7904, $l69);
__storeI64($l10 + 7896, 0);
__storeF64($l10 + 7888, $l67);
F145::run(($l10 + 7976) & 0xFFFFFFFF, 10, ($l10 + 7888) & 0xFFFFFFFF, $l51, 0, 0, 0, ($l10 + 7736) & 0xFFFFFFFF);
$t243 = F147::run(($l10 + 7976) & 0xFFFFFFFF, $l25);
$l30 = $t243;
if (($addr = $l10 + 8304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t244 = \ord($__bloodpdfEngineM[$addr]);
$t245 = $t244;
if ($t245) { break 7; }
break 8;
} while (false);
do {
if (($addr = $l12 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t247 = (((int)(($t246 === 0))) === 0);
if ($t247) { break 1; }
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t248;
__storeI64($l10 + 7776, 0);
__storeI64($l10 + 7768, $l30);
__storeI32($l10 + 7764, 0);
__storeI32($l10 + 7760, $l1);
F959::run(($l10 + 7760) & 0xFFFFFFFF, $l30, $l30, 2696491695);
if (($addr = $l10 + 7760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t249;
if (($addr = $l10 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t250;
if (($addr = $l10 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 2568, $t251);
__storeI64($l12 + 2560, $l30);
__storeI32($l12 + 2556, 0);
__storeI32($l12 + 2552, $l1);
} while (false);
__storeI64((((($l1 + $l13) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF), $l27);
break 12;
} while (false);
F48::run(1348245847, 813);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 862);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 871);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 1010);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1148::run($l24, $l22, $l82, $l77, $l41, $l44, $l42, $l57);
__storeI328($l10 + 80, 1);
do {
if (($addr = $l10 + 7152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t252;
$t253 = (($l30 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t253) { break 1; }
F48::run(1348245847, 962);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10 + 7144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t254;
do {
if (($addr = $l10 + 7160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 !== 0);
if ($t256) { break 1; }
__storeI64($l10 + 7776, 0);
__storeI64($l10 + 7768, $l73);
__storeI32($l10 + 7764, 0);
__storeI32($l10 + 7760, $l1);
F148::run(($l10 + 7760) & 0xFFFFFFFF, $l73, $l73, 2696491695);
__storeI32($l10 + 7148, 0);
if (($addr = $l10 + 7776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 7160, $t257);
if (($addr = $l10 + 7768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 7152, $t258);
if (($addr = $l10 + 7760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t259;
__storeI32($l10 + 7144, $l1);
} while (false);
do {
$l1 = ($l1 + (__mul32((($l30 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t260 = \ord($__bloodpdfEngineM[$addr]);
$t261 = ($t260 !== 1);
if ($t261) { break 1; }
F766::run($l1);
} while (false);
__copy($__bloodpdfEngineM, $l1, ($l10 + 80) & 0xFFFFFFFF, 112);
} while (false);
do {
if (($addr = $l46 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t262;
$t263 = ($l1 === 4294967295);
if ($t263) { break 1; }
F872::run(($l10 + 4064) & 0xFFFFFFFF, ($l10 + 7976) & 0xFFFFFFFF, $l1, $l53);
F961::run(($l10 + 4064) & 0xFFFFFFFF, $l8, ($l10 + 7976) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = !(($l2 ^ \PHP_INT_MIN) < ($t264 ^ \PHP_INT_MIN));
if ($t265) { break 1; }
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t266 + $l13) & 0xFFFFFFFF;
$t267 = __loadI32((($l1 + 320) & 0xFFFFFFFF));
$t268 = __loadI64((($l1 + 328) & 0xFFFFFFFF));
$l30 = $t268;
F1149::run(($l10 + 4064) & 0xFFFFFFFF, ($l10 + 7976) & 0xFFFFFFFF, (($l30 === 0)) ? 1298688 : $t267, $l30);
F113::run(($l10 + 8112) & 0xFFFFFFFF, ($l10 + 7976) & 0xFFFFFFFF);
$l50 = $l83;
continue 2;
} while (false);
break;
}
F48::run(1348245847, 996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 514);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10 + 8112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t269;
$l46 = ($l31 + 24) & 0xFFFFFFFF;
if (($addr = $l10 + 8120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t270;
$l71 = ((($l31 + (__mul32((($l73 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
if (($addr = $l10 + 8128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t271;
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = ($t272 + $l13) & 0xFFFFFFFF;
if (($addr = $l12 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t273;
$l4 = 0.0;
$l47 = 0;
$l30 = 0;
if (($addr = $l10 + 4328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t274;
if (($addr = $l10 + 4320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t275;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l46 + (__mul32((($l30 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l29 = ((((((\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30))) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t276 = ($l73 === $l30);
if ($t276) { break 2; }
$t277 = !(($l2 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t277) { break 4; }
$t278 = __loadI64((($l32 + 88) & 0xFFFFFFFF));
$t279 = !__ltu64(((\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30))), $t278);
if ($t279) { break 5; }
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t281 = __loadI32((($l32 + 80) & 0xFFFFFFFF));
$t282 = __loadI328U((($t281 + $l29) & 0xFFFFFFFF));
$l4 = ($t282 & 1) ? $l4 : ((((($l30 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? $l5 : (0.0)) + ($l4 + $t280));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l29 = ($l29 + 32) & 0xFFFFFFFF;
$t283 = ($l73 !== $l30);
if ($t283) { continue 1; }
break;
}
if (($addr = $l71) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t284;
$t285 = ($l1 >= $l51);
if ($t285) { break 5; }
$t286 = __loadI328U((((($l45 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l47 = $t286;
$l30 = $l73;
continue 2;
} while (false);
break;
}
$l68 = $l28 + $l4;
$l4 = $l6 + ($l19 + $l68);
$l11 = $l73;
$l1 = $l31;
do {
$t287 = $l34;
if ($t287) { break 1; }
$l11 = $l73;
$l1 = $l31;
$t288 = ($l4 <= $l21);
if ($t288) { break 1; }
F153::run($l31, $l73, $l75);
$l1 = ($l10 + 7240) & 0xFFFFFFFF;
$l29 = ($l10 + 7264) & 0xFFFFFFFF;
$l32 = ($l10 + 7216) & 0xFFFFFFFF;
do {
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t290 = ($t289 === 0);
if ($t290) { break 1; }
$t291 = __loadI6432U($l10 + 4040);
F85::run($t291);
} while (false);
F457::run($l26, ($l10 + 3960) & 0xFFFFFFFF);
F458::run($l25, $l38);
F472::run($l32, $l37);
F170::run($l29, $l36);
F170::run($l1, $l35);
break 40;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t292 = ($l11 === 0);
if ($t292) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 3856) & 0xFFFFFFFF, $l1, 104);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
F113::run(($l10 + 4016) & 0xFFFFFFFF, ($l10 + 3856) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t293 = __loadI64(0 + 1298456);
$l11 = $t293;
$l30 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l30 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1)))) | ($l11 & -4294967296));
F153::run($l31, ($l31) ? ((($l75 === 0)) ? $l73 : 0) : $l73, $l75);
__storeI6432(0 + 1298456, $l11);
do {
do {
$l1 = $l47 & 255;
$t294 = ($l1 > 6);
if ($t294) { break 1; }
$t295 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 122;
if ($t295) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l27 - $l3) ? $v64 : __sub64($l27, $l3));
$t296 = (($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t296) { break 5; }
$l28 = $l5 + $l68;
$t297 = (($l7 & 1) === 0);
if ($t297) { continue 38; }
$t298 = ($l3 !== ((\is_int($v64 = $l27 - $l11) ? $v64 : __sub64($l27, $l11))));
if ($t298) { continue 38; }
$t299 = ((($l33 | (((int)(($l4 <= $l21))) ^ 1)) & 1) === 0);
if ($t299) { continue 38; }
} while (false);
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t301 = ($t300 === 0);
if ($t301) { break 39; }
$t302 = __loadI6432U($l10 + 4040);
F85::run($t302);
break 39;
} while (false);
F48::run(1962942682, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1962942682, 299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t303 = !(($l52 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t303) { continue 1; }
$l4 = (((1 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? ($l4 + ($l59 * (__u64tof(((\is_int($v64 = $l49 + -1) ? $v64 : __add64($l49, -1))))))) : $l4;
$t304 = ($l68 <= ($l4 + (0.001)));
if ($t304) { continue 1; }
$l68 = $l68 - $l4;
$l48 = 0;
$l75 = (\is_int($v64 = $l52 + 1) ? $v64 : __add64($l52, 1));
$l49 = $l75;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l49;
$t305 = ($l50 === $l30);
if ($t305) { break 2; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30));
$t306 = (($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t306) { break 3; }
$t307 = !(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t307) { break 5; }
$l49 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$t308 = __loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t309 = $t308;
if ($t309) { continue 1; }
$t310 = !(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t310) { break 6; }
$t311 = __loadI648U((($l70 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l48 = (\is_int($v64 = $l48 + $t311) ? $v64 : __add64($l48, $t311));
continue 1;
}
} while (false);
do {
do {
$t312 = ($l48 !== 0);
if ($t312) { break 1; }
$l84 = 0.0;
$l30 = $l52;
$l85 = 0.0;
break 2;
} while (false);
$l32 = ($l52 & 0xFFFFFFFF);
$l1 = ($l46 + $l32) & 0xFFFFFFFF;
$l4 = __fdiv($l68, (__u64tof($l48)));
$l32 = ($l47 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t313 = ($l50 === $l75);
if ($t313) { continue 4; }
$l30 = (\is_int($v64 = $l11 + $l75) ? $v64 : __add64($l11, $l75));
$t314 = (($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t314) { break 7; }
$t315 = !(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t315) { break 8; }
do {
$t316 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t317 = $t316;
if ($t317) { break 1; }
$t318 = !(($l75 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t318) { break 10; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t319 = \ord($__bloodpdfEngineM[$addr]);
$t320 = ($t319 !== 1);
if ($t320) { break 1; }
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l32, $l4 + $t321);
} while (false);
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : __add64($l75, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = ($l30 & 0xFFFFFFFF);
$l1 = ($l71 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t322 = ($l76 === $l30);
if ($t322) { break 2; }
$l73 = (\is_int($v64 = $l11 + $l30) ? $v64 : __add64($l11, $l30));
$t323 = (($l73 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t323) { break 11; }
$t324 = !(($l73 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t324) { break 12; }
$l75 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
do {
do {
$t325 = __loadI328U((((($l29 + (((($l73 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t326 = $t325;
if ($t326) { break 1; }
$t327 = !(($l30 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t327) { break 15; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t328;
$t329 = ($l4 > (0.001));
if ($t329) { break 2; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l30 = $l75;
continue 2;
} while (false);
break;
}
$t330 = __loadI328U((($l72 + $l32) & 0xFFFFFFFF));
$l85 = ($t330) ? $l85 : ($l85 + $l4);
$l84 = $l84 + $l4;
$l30 = $l75;
continue 2;
} while (false);
break;
}
do {
$t331 = (((int)(($l85 > (0.001)))) === 0);
if ($t331) { break 1; }
$l32 = ($l52 & 0xFFFFFFFF);
$l1 = ($l72 + $l32) & 0xFFFFFFFF;
$l32 = ($l71 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t332 = ($l76 === $l52);
if ($t332) { continue 4; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : __add64($l11, $l52));
$t333 = (($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t333) { break 13; }
$t334 = !(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t334) { break 14; }
do {
$t335 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t336 = $t335;
if ($t336) { break 1; }
$t337 = !(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t337) { break 16; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t338 = \ord($__bloodpdfEngineM[$addr]);
$t339 = $t338;
if ($t339) { break 1; }
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t340;
$t341 = (((int)(($l4 > (0.001)))) === 0);
if ($t341) { break 1; }
__storeF64($l32, $l4 + ($l68 * (__fdiv($l4, $l85))));
} while (false);
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : __add64($l52, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t342 = ($l84 <= (0.001));
if ($t342) { break 1; }
$l1 = ($l71 + (((($l52 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t343 = ($l76 === $l52);
if ($t343) { continue 4; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : __add64($l11, $l52));
$t344 = (($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t344) { break 21; }
$t345 = !(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t345) { break 22; }
do {
$t346 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t347 = $t346;
if ($t347) { break 1; }
$t348 = !(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t348) { break 24; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t349;
$t350 = (((int)(($l4 > (0.001)))) === 0);
if ($t350) { break 1; }
__storeF64($l1, $l4 + ($l68 * (__fdiv($l4, $l84))));
} while (false);
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : __add64($l52, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$t351 = (($l52 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t351) { break 1; }
$l30 = (\is_int($v64 = $l11 + $l52) ? $v64 : __add64($l11, $l52));
$l1 = (int)((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
break 3;
} while (false);
$l30 = (\is_int($v64 = $l11 + $l50) ? $v64 : __add64($l11, $l50));
$t352 = (($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t352) { break 16; }
$t353 = !(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t353) { break 17; }
$t354 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t355 = $t354;
if ($t355) { continue 1; }
break;
}
$l1 = (int)((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
$l52 = $l50;
} while (false);
$t356 = $l1 & 1;
if ($t356) { break 16; }
$t357 = !(($l30 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t357) { break 17; }
$t358 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t359 = $t358;
if ($t359) { continue 2; }
$t360 = !(($l52 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t360) { break 18; }
$l1 = ($l71 + (((($l52 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1, $l68 + $t361);
continue 2;
} while (false);
break;
}
F45::run(1348245847, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 573);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 579);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 606);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 612);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 637);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 687);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 691);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 733);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 758);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 772);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 769);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l49 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l1 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t362;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l76 = $t363;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t364;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t365;
$l32 = $l46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t366 = (((int)(($l30 === 0))) === 0);
if ($t366) { break 1; }
$l30 = 0;
break 3;
} while (false);
do {
$l1 = ($l31 + $l32) & 0xFFFFFFFF;
$t367 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l75 = $t367;
$t368 = (($l73 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t368) { break 1; }
$t369 = ($l75 !== $l73);
if ($t369) { break 3; }
$t370 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$t371 = !(($l76 ^ \PHP_INT_MIN) < ($t370 ^ \PHP_INT_MIN));
if ($t371) { break 3; }
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l1 + 32) & 0xFFFFFFFF), $t372);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l1 + 40) & 0xFFFFFFFF), $t373);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l1 + 48) & 0xFFFFFFFF), $t374);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l1 + 56) & 0xFFFFFFFF), $t375);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l32 = ($l32 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l1 + 24, $l4);
__storeI64($l1 + 16, $l76);
__storeI64($l1 + 8, $l73);
__storeI64($l1, $l50);
$l46 = ($l46 + 32) & 0xFFFFFFFF;
$l30 = $l49;
continue 1;
}
} while (false);
F48::run(1348245847, 404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t376;
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$t377 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$l73 = $t377;
$t378 = !(($l11 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t378) { break 4; }
if (($addr = $l10 + 3776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t380 = __loadI32((($l1 + 80) & 0xFFFFFFFF));
$l46 = $t380;
$t381 = __loadI328U((((($l46 + $l31) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$l29 = $t381;
$l68 = $l28 + (($l29) ? (0.0) : $t379);
$l4 = $l6 + ($l19 + $l68);
do {
$t382 = $l34;
if ($t382) { break 1; }
$t383 = ($l4 <= $l21);
if ($t383) { break 1; }
if (($addr = $l10 + 3784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 3800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t384, $t385, $t386);
$l1 = ($l10 + 7240) & 0xFFFFFFFF;
$l29 = ($l10 + 7264) & 0xFFFFFFFF;
$l32 = ($l10 + 7216) & 0xFFFFFFFF;
do {
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($t387 === 0);
if ($t388) { break 1; }
$t389 = __loadI6432U($l10 + 4040);
F85::run($t389);
} while (false);
F457::run($l26, ($l10 + 3960) & 0xFFFFFFFF);
F458::run($l25, $l38);
F472::run($l32, $l37);
F170::run($l29, $l36);
F170::run($l1, $l35);
break 4;
} while (false);
do {
$t390 = (($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t390) { break 1; }
$t391 = __loadI328U((($l1 + 573) & 0xFFFFFFFF));
$t392 = $t391;
if ($t392) { break 1; }
do {
if (($addr = $l12 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t394 = ($t393 !== 0);
if ($t394) { break 1; }
__storeI64($l10 + 96, 0);
__storeI64($l10 + 88, $l39);
__storeI32($l10 + 84, 0);
__storeI32($l10 + 80, $l32);
F959::run(($l10 + 80) & 0xFFFFFFFF, $l39, $l39, 3925885365);
if (($addr = $l10 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t395;
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t396;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 2568, $t397);
__storeI64($l12 + 2560, $l73);
__storeI32($l12 + 2556, 0);
__storeI32($l12 + 2552, $l32);
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$t398 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$l73 = $t398;
$t399 = __loadI32((($l1 + 80) & 0xFFFFFFFF));
$l46 = $t399;
} while (false);
$l39 = (\is_int($v64 = $l11 + -2) ? $v64 : __add64($l11, -2));
$t400 = !(($l39 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t400) { break 6; }
do {
$l1 = ($l32 + $l13) & 0xFFFFFFFF;
$l32 = ($l1 + 96) & 0xFFFFFFFF;
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t402 = ($t401 !== 0);
if ($t402) { break 1; }
__storeI64($l10 + 96, 0);
__storeI64($l10 + 88, $l73);
__storeI32($l10 + 84, 0);
__storeI32($l10 + 80, $l46);
F1150::run(($l10 + 80) & 0xFFFFFFFF, $l73, $l73, 3925885365);
if (($addr = $l10 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t403;
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t404;
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32, $t405);
__storeI64((($l1 + 88) & 0xFFFFFFFF), $l73);
__storeI32((($l1 + 84) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 80) & 0xFFFFFFFF), $l46);
} while (false);
do {
$l1 = ($l46 + (((($l39 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t407 = ($t406 === 0);
if ($t407) { break 1; }
$t408 = __loadI6432U($l1);
F85::run($t408);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
if (($addr = $l12 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI64((((($t409 + $l13) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1)));
} while (false);
if (($addr = $l10 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 3836) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t411;
$t412 = !(($l1 ^ \PHP_INT_MIN) < ($t410 ^ \PHP_INT_MIN));
if ($t412) { break 6; }
do {
do {
if (($addr = $l10 + 4320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t414 = __loadI328U((((($t413 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l1 = $t414;
$t415 = ($l1 > 5);
if ($t415) { break 1; }
$t416 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 58;
if ($t416) { break 2; }
} while (false);
F113::run(($l10 + 4016) & 0xFFFFFFFF, ($l10 + 3752) & 0xFFFFFFFF);
$t417 = ($l1 === 6);
if ($t417) { break 3; }
$l28 = ($l29) ? $l28 : ($l5 + $l68);
$l27 = $l30;
$t418 = (($l7 & 1) === 0);
if ($t418) { continue 2; }
$l27 = $l30;
$t419 = ($l11 !== $l3);
if ($t419) { continue 2; }
$l27 = $l30;
$t420 = ((($l33 | (((int)(($l4 <= $l21))) ^ 1)) & 1) === 0);
if ($t420) { continue 2; }
break 3;
} while (false);
break;
}
F113::run(($l10 + 4016) & 0xFFFFFFFF, ($l10 + 3752) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 === 0);
if ($t422) { break 1; }
$t423 = __loadI6432U($l10 + 4040);
F85::run($t423);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 4064) & 0xFFFFFFFF, 3672);
F754::run(($l10 + 80) & 0xFFFFFFFF, $l12, $l15, $l16, $l17, $l18, $l9, $l8);
if (($addr = $l10 + 4032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t424);
if (($addr = $l10 + 4024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t425);
if (($addr = $l10 + 4016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t426);
break 6;
} while (false);
F48::run(1962942682, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 8384) & 0xFFFFFFFF;
}
}
