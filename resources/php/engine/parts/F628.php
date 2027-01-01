<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F628 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 11632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
__fill($__bloodpdfEngineM, ($l17 + 8256) & 0xFFFFFFFF, 0, 3376);
__fill($__bloodpdfEngineM, ($l17 + 4880) & 0xFFFFFFFF, 0, 48);
do {
do {
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1;
$t2 = !(($l18 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t3 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 > 1);
if ($t5) { break 1; }
if (($addr = $l18 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 === 0);
if ($t7) { break 2; }
} while (false);
do {
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F446::run($l16);
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F326::run($t10, $t11, $t12);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F325::run($t13, $t14, $t15);
F629::run($l7);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F331::run($t16, $t17, $t18);
F442::run($l5);
F440::run($l4);
F438::run($l3);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t19, $t20, $t21);
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t22, $t23, $t24);
$l1 = 0;
break 2;
} while (false);
$l19 = ($l0 + 8) & 0xFFFFFFFF;
$l20 = ($l17 + 4568) & 0xFFFFFFFF;
$l21 = ($l17 + 4544) & 0xFFFFFFFF;
$l22 = ($l17 + 4400) & 0xFFFFFFFF;
$l23 = ($l17 + 4216) & 0xFFFFFFFF;
F630::run(($l17 + 8256) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14, $l15);
__copy($__bloodpdfEngineM, ($l17 + 4992) & 0xFFFFFFFF, ($l17 + 8256) & 0xFFFFFFFF, 3264);
__storeI64($l17 + 4936, 0);
__storeI64($l17 + 4944, 0);
__storeI64($l17 + 4952, 0);
if (($addr = $l17 + 11536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4984, $t25);
if (($addr = $l17 + 11528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4976, $t26);
if (($addr = $l17 + 11520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4968, $t27);
if (($addr = $l17 + 11592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l17 + 4960, $t28);
if (($addr = $l17 + 11560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t29;
if (($addr = $l17 + 11576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t30;
if (($addr = $l17 + 11584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t31;
if (($addr = $l17 + 11625) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t32;
if (($addr = $l17 + 11608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t33;
if (($addr = $l17 + 11568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t34;
if (($addr = $l17 + 11600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t35;
if (($addr = $l17 + 11544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t36;
if (($addr = $l17 + 11552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t37;
if (($addr = $l17 + 11624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l17 + 4935, $t38);
if (($addr = $l17 + 11616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t39;
F631::run(($l17 + 4880) & 0xFFFFFFFF, (($l31 === 0)) ? 1298688 : $l30, $l31, ($l17 + 4992) & 0xFFFFFFFF);
$l14 = (($l12 === 0)) ? 1298688 : $l11;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t41;
$l6 = (($l33 === 0)) ? 1298688 : $t40;
$l34 = $l28 + $l29;
if (($addr = $l17 + 4880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t42;
$l3 = ($l35 + 8) & 0xFFFFFFFF;
if (($addr = $l17 + 4904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t43;
$l15 = ($l36 + 8) & 0xFFFFFFFF;
$l37 = ($l17 + 6888) & 0xFFFFFFFF;
$l38 = ($l17 + 7136) & 0xFFFFFFFF;
if (($addr = $l17 + 4920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t44;
if (($addr = $l17 + 4912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t45;
if (($addr = $l17 + 4896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t46;
if (($addr = $l17 + 4888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t47;
$l1 = $l30;
$l43 = 0;
$l44 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t48 = ($l31 === $l43);
if ($t48) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 4776) & 0xFFFFFFFF, $l1, 104);
do {
$t49 = ($l24 !== 0);
if ($t49) { break 1; }
F329::run(($l17 + 4776) & 0xFFFFFFFF);
} while (false);
if (($addr = $l17 + 6560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 4860) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t51;
$t52 = (($l7 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN));
if ($t52) { break 2; }
F48::run(1823821022, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t53 = ($l39 === 0);
if ($t53) { break 1; }
F85::run($l36);
} while (false);
do {
$t54 = ($l41 === 0);
if ($t54) { break 1; }
F85::run($l35);
} while (false);
$t55 = __loadI64(0 + 1298456);
$l43 = $t55;
$l12 = $l43 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l43 & -4294967296));
F153::run($l30, ($l30) ? ((($l24 === 0)) ? $l31 : 0) : $l31, $l24);
__storeI6432(0 + 1298456, $l43);
if (($addr = $l17 + 7104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t56;
if (($addr = $l17 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t57;
if (($addr = $l17 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t58;
if (($addr = $l17 + 6968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t59;
if (($addr = $l17 + 6992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t60;
if (($addr = $l17 + 7016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t61;
if (($addr = $l17 + 7040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t62;
if (($addr = $l17 + 7616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t63;
F632::run($l23, 6, 0);
__storeI32($l17 + 4764, 0);
__fill($__bloodpdfEngineM, $l22, 0, 144);
__copy($__bloodpdfEngineM, ($l17 + 32) & 0xFFFFFFFF, ($l17 + 4992) & 0xFFFFFFFF, 3264);
if (($addr = $l17 + 4984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t64);
if (($addr = $l17 + 4976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t65);
if (($addr = $l17 + 4968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t66);
if (($addr = $l17 + 4936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t67);
if (($addr = $l17 + 4944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t68);
if (($addr = $l17 + 4952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t69);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4376, $t70);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4384, $t71);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4392, $t72);
__storeI328($l17 + 4770, 0);
__storeI3216($l17 + 4768, 0);
__storeF64($l17 + 4624, $l27);
__storeF64($l17 + 4616, $l29);
__storeI64($l17 + 4608, 0);
__storeF64($l17 + 4600, $l28);
__storeF64($l17 + 4592, $l28);
__fill($__bloodpdfEngineM, ($l17 + 4632) & 0xFFFFFFFF, 0, 48);
__storeI32($l17 + 4752, 0);
__storeI64($l17 + 4680, $l42);
__storeI64($l17 + 4368, $l24);
__storeI64($l17 + 4360, $l31);
__storeI64($l17 + 4352, $l46);
__storeI64($l17 + 4344, $l45);
__storeI64($l17 + 4336, $l33);
__storeI64($l17 + 4328, $l12);
__storeI64($l17 + 4320, $l43);
__storeI64($l17 + 4688, 0);
__storeI64($l17 + 4696, 0);
__storeI328($l17 + 4773, 0);
__storeI3216($l17 + 4771, 257);
__storeI64($l17 + 4704, 0);
__storeI64($l17 + 4712, 0);
__storeI64($l17 + 4756, -1);
__storeI64($l17 + 4720, 0);
__copy($__bloodpdfEngineM, ((($l17 + 32) & 0xFFFFFFFF) + 3264) & 0xFFFFFFFF, $l16, 920);
__storeI64($l17 + 4736, 0);
__storeI64($l17 + 4728, 0);
$l1 = 1;
__storeI328($l17 + 4774, 1);
__storeF64($l17 + 4744, $l44);
F633::run(($l17 + 32) & 0xFFFFFFFF, $l13);
__copy($__bloodpdfEngineM, $l19, ($l17 + 32) & 0xFFFFFFFF, 4744);
break 4;
} while (false);
if (($addr = $l17 + 4879) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t73;
if (($addr = $l17 + 4868) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t74;
if (($addr = $l17 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t75;
if (($addr = $l17 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t76;
if (($addr = $l17 + 4808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t77;
if (($addr = $l17 + 4800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t78;
if (($addr = $l17 + 4784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t79;
if (($addr = $l17 + 6552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t80 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t81;
do {
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t82;
$t83 = (($l7 & 6) === 2);
if ($t83) { break 1; }
if (($addr = $l17 + 4864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t84;
F634::run(($l17 + 4992) & 0xFFFFFFFF, $l48 - $l32, 1, ($l17 + 4935) & 0xFFFFFFFF, $l26, $l25, $l18, ($l17 + 4960) & 0xFFFFFFFF, 1);
F110::run($l17, $l8, $l38);
$l32 = $l48 + $l47;
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t85;
if (($addr = $l17 + 4960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 == (0.0));
if ($t87) { break 1; }
$t88 = F635::run(($l17 + 4776) & 0xFFFFFFFF, $l37, $l48);
$l49 = $t88;
$t89 = (((int)(($l49 > (0.0)))) === 0);
if ($t89) { break 1; }
F636::run(($l17 + 4992) & 0xFFFFFFFF, ($l17 + 4968) & 0xFFFFFFFF, ($l17 + 4960) & 0xFFFFFFFF, $l49);
} while (false);
$l43 = (\is_int($v64 = $l43 + 1) ? $v64 : __add64($l43, 1));
do {
do {
do {
$t90 = F637::run(($l17 + 4992) & 0xFFFFFFFF, $l47, $l5, $l7, $l34, $l27, ($l17 + 4936) & 0xFFFFFFFF, $l6, $l33, $l10, $l14, $l12);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 1; }
F473::run($l4, $l46, $l45);
break 2;
} while (false);
do {
$t92 = (($l11 & 255) !== 2);
if ($t92) { break 1; }
$t93 = !(($l43 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
if (($addr = $l17 + 8246) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = $t94 & 1;
if ($t95) { break 1; }
$t96 = !(($l43 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t96) { break 3; }
$t97 = !(($l43 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t97) { break 5; }
do {
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t98 - ($l48 + $l47);
$t99 = (((int)(($l48 >= (0.0)))) === 0);
if ($t99) { break 1; }
$t100 = ($l48 != (0.0));
if ($t100) { break 2; }
} while (false);
$l48 = 0.0;
} while (false);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = ($l48 + $l47) + $t101;
$t102 = F414::run(($l17 + 4992) & 0xFFFFFFFF);
$t103 = (((int)(($l47 > ($t102 + (0.02))))) === 0);
if ($t103) { break 1; }
$t104 = F403::run(($l17 + 4992) & 0xFFFFFFFF);
$t105 = (((int)(($l47 <= ($t104 + (0.02))))) === 0);
if ($t105) { break 1; }
F417::run(($l17 + 4992) & 0xFFFFFFFF);
} while (false);
F407::run(($l17 + 4992) & 0xFFFFFFFF, ($l17 + 4776) & 0xFFFFFFFF, ($l9 & 16) ? (0.0) : $l28, $l6, $l33, $l10, $l14, $l12);
$t106 = __loadI6432U($l17 + 8200);
F420::run(($l17 + 4992) & 0xFFFFFFFF, $l6, $l33, $l10, $l14, $l12, $t106);
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1823821022, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1823821022, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l17 + 11632) & 0xFFFFFFFF;
}
}
