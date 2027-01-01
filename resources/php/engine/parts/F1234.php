<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1234 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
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
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5760) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__fill($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, 0, 704);
__fill($__bloodpdfEngineM, ($l11 + 1240) & 0xFFFFFFFF, 0, 72);
do {
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$l13 = ($l12 + 10) & 0xFFFFFFFF;
$t1 = ($l13 < $l12);
if ($t1) { break 1; }
__storeI32($l0 + 3612, $l13);
__storeI64($l11 + 2016, 0);
__storeI64($l11 + 2024, 0);
__storeI64($l11 + 2032, 0);
if (($addr = $l0 + 3328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
F2115::run($l0, $l1, ($l11 + 2016) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$l15 = ($l0 + 3056) & 0xFFFFFFFF;
$l16 = ($l0 + 1472) & 0xFFFFFFFF;
$l17 = ($l0 + 3080) & 0xFFFFFFFF;
$l18 = ($l11 + 1216) & 0xFFFFFFFF;
$l19 = ((($l11 + 2328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = ($l11 + 4584) & 0xFFFFFFFF;
$l21 = ((($l11 + 2176) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l22 = ($l11 + 2012) & 0xFFFFFFFF;
$l23 = ((($l11 + 1160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = ((($l11 + 1160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l11 + 1312) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
$l26 = ($l11 + 1720) & 0xFFFFFFFF;
$l27 = ($l11 + 1696) & 0xFFFFFFFF;
$l28 = ($l11 + 1520) & 0xFFFFFFFF;
$l29 = ($l11 + 1760) & 0xFFFFFFFF;
$l30 = ((($l11 + 1312) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l31 = ($l11 + 1744) & 0xFFFFFFFF;
$l2 = ($l11 + 1600) & 0xFFFFFFFF;
$l5 = ($l11 + 1552) & 0xFFFFFFFF;
$l32 = ($l11 + 1992) & 0xFFFFFFFF;
$l33 = ($l11 + 1888) & 0xFFFFFFFF;
$l34 = ($l11 + 1776) & 0xFFFFFFFF;
$l35 = ($l11 + 1993) & 0xFFFFFFFF;
$l36 = ((($l11 + 1240) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l11 + 1240) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l6 = ($l11 + 1624) & 0xFFFFFFFF;
$l9 = ((($l11 + 1312) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF;
$l38 = ($l11 + 1672) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
if (($addr = $l11 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t3;
$t4 = ($l39 === 0);
if ($t4) { break 1; }
$l40 = (\is_int($v64 = $l39 + -1) ? $v64 : __add64($l39, -1));
__storeI64($l11 + 2024, $l40);
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, ($t5 + (__mul32((($l40 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF, 704);
if (($addr = $l11 + 2003) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 === 0);
if ($t7) { break 5; }
__storeI328($l11 + 2003, 0);
if (($addr = $l11 + 1972) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 2004) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 2005) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2116::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $t8, $t9, $t10, $t11, $t12, $t13);
if (($addr = $l11 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t14;
$t15 = ($l40 === 0);
if ($t15) { break 5; }
if (($addr = $l11 + 1672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
__storeI64($l38, 0);
__storeI64($l38 + 8, 0);
if (($addr = $l11 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t17;
__storeI64($l38 + 16, 0);
if (($addr = $l11 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t18;
$t19 = ($l42 === 0);
if ($t19) { break 2; }
if (($addr = $l11 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t20 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t21 = __loadF64((($l12 + 4294967200) & 0xFFFFFFFF));
$l7 = $t21;
$t22 = __loadF64((($l12 + 4294967192) & 0xFFFFFFFF));
$l4 = $t22;
$l12 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l40 === 0);
if ($t23) { break 2; }
$t24 = __loadI328U((($l12 + 32) & 0xFFFFFFFF));
__storeI328($l11 + 1048, $t24);
$t25 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
__storeF64($l11 + 1040, $t25);
$t26 = __loadF64((($l12 + 16) & 0xFFFFFFFF));
__storeF64($l11 + 1032, $t26);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1016, $l4 + $t27);
$t28 = __loadF64((($l12 + 8) & 0xFFFFFFFF));
__storeF64($l11 + 1024, $l7 + $t28);
F966::run($l6, ($l11 + 1016) & 0xFFFFFFFF);
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = ($l41 === 0);
if ($t29) { break 5; }
break 4;
} while (false);
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2117::run($t30, 0, $t31);
F2118::run($l0, $l14);
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
$l9 = ($l12 + 4294967286) & 0xFFFFFFFF;
$t33 = ($l9 > $l12);
if ($t33) { break 2; }
__storeI32($l0 + 3612, $l9);
$__bloodpdfEngineG0 = ($l11 + 5760) & 0xFFFFFFFF;
return;
} while (false);
$t34 = (((int)(($l41 === 0))) === 0);
if ($t34) { break 2; }
break 3;
} while (false);
F45::run(812440962, 719);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l8);
} while (false);
$l43 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t36;
$t37 = !(($l12 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = __loadI32((($t38 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l43 = $t39;
} while (false);
$l44 = ($l39 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l11 + 2176) & 0xFFFFFFFF, 0, 48);
$l39 = $l43;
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
do {
do {
do {
do {
if (($addr = $l11 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t40;
$l8 = (int)(($l12 !== 4294967295));
$t41 = $l8;
if ($t41) { break 1; }
if (($addr = $l11 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 2; }
} while (false);
if (($addr = $l0 + 3604) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = $t44;
if ($t45) { break 2; }
do {
$t46 = ($l12 === 4294967295);
if ($t46) { break 1; }
if (($addr = $l11 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t47;
$t48 = ($l40 === 0);
if ($t48) { break 1; }
$l8 = ($l40 & 0xFFFFFFFF);
if (($addr = $l11 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t49;
do {
if (($addr = $l11 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l40);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l12);
F474::run(($l11 + 2632) & 0xFFFFFFFF, $l40, $l40, 140877403);
__storeI32($l11 + 1580, 0);
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1592, $t52);
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1584, $t53);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t54;
__storeI32($l11 + 1576, $l12);
} while (false);
$t55 = F1217::run($l0, $l1, ((($l12 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, 0);
} while (false);
__storeI32($l11 + 1968, 4294967295);
do {
if (($addr = $l11 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = ($t56 === 0);
if ($t57) { break 1; }
__storeI64($l11 + 1704, 0);
} while (false);
if (($addr = $l11 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 === 0);
if ($t59) { break 1; }
__storeI64($l11 + 1728, 0);
} while (false);
__storeI328($l11 + 1160, 0);
if (($addr = $l11 + 1514) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 !== 1);
if ($t61) { break 4; }
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F881::run(($l11 + 24) & 0xFFFFFFFF, $l0, $t62);
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t63;
$t64 = (($l40 & 255) !== 1);
if ($t64) { break 3; }
$l40 = (($l40 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = (($l40 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN));
if ($t66) { break 2; }
F48::run(1892763002, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t67 = $l8;
if ($t67) { break 1; }
do {
do {
if (($addr = $l11 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t68;
$t69 = (((int)(($l40 === 0))) === 0);
if ($t69) { break 1; }
$l40 = 1;
break 2;
} while (false);
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
__storeI64($l11 + 1728, $l40);
if (($addr = $l11 + 1720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t71 = __loadI6432U((($t70 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t71 << (32 & 63);
} while (false);
do {
$l40 = ((($l40 & 1) === 0)) ? ($l40 | 1) : 0;
$t72 = (($l40 & 1) === 0);
if ($t72) { break 1; }
$l12 = (((($l40 >> 32) & 4294967295)) & 0xFFFFFFFF);
F881::run(($l11 + 40) & 0xFFFFFFFF, $l0, $l12);
$t73 = __loadI648U($l11 + 40);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1998) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
F1194::run($l0, $l1, $l12, 0, $l5, $t75, $t76, $t77, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t78 | $t79);
} while (false);
do {
do {
if (($addr = $l11 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t80;
$t81 = (((int)(($l40 === 0))) === 0);
if ($t81) { break 1; }
$l40 = 1;
break 2;
} while (false);
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
__storeI64($l11 + 1704, $l40);
if (($addr = $l11 + 1696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t83 = __loadI6432U((($t82 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t83 << (32 & 63);
} while (false);
$l40 = ((($l40 & 1) === 0)) ? ($l40 | 1) : 0;
__storeI32($l11 + 1968, ((($l40 & 1) === 0)) ? 4294967295 : ((((($l40 >> 32) & 4294967295)) & 0xFFFFFFFF)));
continue 13;
} while (false);
do {
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $l12;
$t85 = !(($l40 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN));
if ($t85) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l12 * 28) & 0xFFFFFFFF);
$t87 = __loadI32((((($t86 + $l8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
__storeI32($l11 + 1968, $t87);
if (($addr = $l11 + 1988) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t89 = ($l12 === $t88);
if ($t89) { continue 14; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = __loadI328U((((($t90 + $l8) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l13 = $t91;
$t92 = ($l13 === 3);
if ($t92) { continue 14; }
if (($addr = $l11 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = ($t93 !== 1);
if ($t94) { break 2; }
$t95 = ($l13 !== 1);
if ($t95) { continue 14; }
if (($addr = $l11 + 2002) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$l45 = $t96;
$t97 = F483::run($l16, $l12, 1229216);
$t98 = (($t97 & 1) === 0);
if ($t98) { continue 14; }
$t99 = $l45 & 1;
if ($t99) { continue 14; }
__storeI328($l11 + 2002, 1);
break 13;
} while (false);
__storeI32($l11 + 1968, 4294967295);
if (($addr = $l11 + 1988) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t101 = ($l12 === $t100);
if ($t101) { continue 13; }
F48::run(70438701, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = ($l13 !== 2);
if ($t102) { break 11; }
F471::run(($l11 + 224) & 0xFFFFFFFF, $l16, $l12);
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t103;
__storeI64($l11 + 2520, $l41);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2512, $t104);
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2504, $t105);
do {
if (($addr = $l11 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 !== 0);
if ($t107) { break 1; }
$t108 = F1491::run(($l11 + 2504) & 0xFFFFFFFF);
$t109 = (($t108 & 1) === 0);
if ($t109) { break 1; }
if (($addr = $l11 + 1509) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
$t112 = ($l41 < 1);
if ($t112) { continue 13; }
F64::run(($l11 + 2504) & 0xFFFFFFFF);
continue 13;
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t113;
__storeI64($l11 + 2104, $l41);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2096, $t114);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2088, $t115);
do {
do {
$t116 = ($l41 > 0);
if ($t116) { break 1; }
$t117 = ($l41 !== -5764607523034234880);
if ($t117) { break 2; }
} while (false);
F73::run(($l11 + 2088) & 0xFFFFFFFF);
if (($addr = $l11 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t118;
} while (false);
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = !(($l40 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN));
if ($t120) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t122 = __loadI32((($t121 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t122;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t123;
$l12 = (($l13 === 4294967295)) ? $l43 : ((!(($l13 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN))) ? $l43 : $l13);
$t124 = !(($l12 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t124) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t125 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1185::run(($l11 + 2472) & 0xFFFFFFFF, $l1, $l13);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = !(($l40 ^ \PHP_INT_MIN) < ($t126 ^ \PHP_INT_MIN));
if ($t127) { break 5; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t129 = __loadI32((((($t128 + $l8) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l2, $l1, ($l11 + 2504) & 0xFFFFFFFF, $l13, $l12, $t129, ($l11 + 2088) & 0xFFFFFFFF, 0, 1, ($l11 + 2472) & 0xFFFFFFFF, $l22);
do {
$t130 = ($l41 < 1);
if ($t130) { break 1; }
F64::run(($l11 + 2088) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 < 1);
if ($t132) { continue 12; }
F64::run(($l11 + 2504) & 0xFFFFFFFF);
continue 12;
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t133 + (__mul32((($l40 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l11 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t135 = F252::run(($l12 + 1592) & 0xFFFFFFFF, $t134);
$l7 = $t135;
do {
do {
do {
do {
if (($addr = $l12 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t136 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t136;
$t137 = ($l8 > 8);
if ($t137) { break 1; }
$t138 = ((1 << ($l8 & 31)) & 0xFFFFFFFF) & 336;
if ($t138) { break 2; }
} while (false);
$l13 = 0;
$t139 = (((int)(((\abs($l7)) < (0.001)))) === 0);
if ($t139) { break 3; }
$t140 = ($l8 === 1);
if ($t140) { break 2; }
break 3;
} while (false);
$l13 = 0;
$t141 = (((int)(((\abs($l7)) < (0.001)))) === 0);
if ($t141) { break 2; }
} while (false);
$l13 = 1;
} while (false);
if (($addr = $l12 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
$t144 = ($l8 === 20);
if ($t144) { break 1; }
if (($addr = $l12 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t145;
$t146 = ((((int)(($l44 !== 0))) | $l13) === 0);
if ($t146) { break 1; }
$t147 = F1202::run($l8);
$t148 = $t147 & 1;
if ($t148) { break 1; }
if (($addr = $l12 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$t150 = $t149;
if ($t150) { break 1; }
if (($addr = $l12 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = (($t151 & 6) === 2);
if ($t152) { break 1; }
F1170::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l43);
if (($addr = $l11 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t154;
$t155 = F964::run((($l40 === 0)) ? 1298688 : $t153, $l40, $l44, -1.0E+18);
$l7 = $t155;
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1993) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t158;
$l3 = ($l12) ? ($t156 + $t157) : (0.0);
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l3 + $t159;
do {
$t160 = (((int)(($l7 > (-1.0E+18)))) === 0);
if ($t160) { break 1; }
$t161 = ($l12 === 0);
if ($t161) { break 1; }
if (($addr = $l11 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t163 = (((int)(($l7 >= (($l3 + $t162) + (-0.01))))) === 0);
if ($t163) { break 1; }
$l13 = 1;
} while (false);
do {
$t164 = ($l7 > ($l4 + (0.0001)));
if ($t164) { break 1; }
$t165 = (($l13 & $l12) === 0);
if ($t165) { break 2; }
} while (false);
do {
$t166 = ($l7 > $l4);
if ($t166) { break 1; }
$t167 = ($l4 != $l4);
if ($t167) { break 1; }
do {
$t168 = ($l7 == $l4);
if ($t168) { break 1; }
$l7 = $l4;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI328($l11 + 1993, 0);
__storeF64($l11 + 1888, $l7);
} while (false);
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t173 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1998) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
F1194::run($l0, $l1, $t169, 0, $l5, $t170, $t171, $t172, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t173 | $t174);
} while (false);
do {
do {
if (($addr = $l11 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t176;
$t177 = F1171::run((($l40 === 0)) ? 1298688 : $t175, $l40);
$t178 = (($t177 & 1) === 0);
if ($t178) { break 1; }
F1170::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l43);
break 2;
} while (false);
F1172::run($l2);
if (($addr = $l11 + 1993) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = ($t179 !== 1);
if ($t180) { break 1; }
do {
do {
if (($addr = $l11 + 1508) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$t182 = $t181;
if ($t182) { break 1; }
if (($addr = $l11 + 1998) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
$t184 = (($t183 & 1) === 0);
if ($t184) { break 2; }
} while (false);
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1888, ($t185 + $t186) + $t187);
break 2;
} while (false);
if (($addr = $l11 + 1510) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t188 = \ord($__bloodpdfEngineM[$addr]);
$t189 = $t188;
if ($t189) { break 1; }
if (($addr = $l11 + 1504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$t191 = $t190 & 1;
if ($t191) { break 1; }
do {
do {
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t192 - $t193;
$t194 = (((int)(($l7 >= (0.0)))) === 0);
if ($t194) { break 1; }
$t195 = ($l7 != (0.0));
if ($t195) { break 2; }
} while (false);
$l7 = 0.0;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t197 = !(($l39 ^ \PHP_INT_MIN) < ($t196 ^ \PHP_INT_MIN));
if ($t197) { break 4; }
do {
do {
if (($addr = $l11 + 1408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
$t199 = ($t198 !== 1);
if ($t199) { break 1; }
do {
if (($addr = $l11 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t200 - $t201;
$t202 = (((int)(($l4 >= (0.0)))) === 0);
if ($t202) { break 1; }
$t203 = ($l4 != (0.0));
if ($t203) { break 3; }
} while (false);
$l4 = 0.0;
break 2;
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t204 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t205 = __loadI328U((($l12 + 3035) & 0xFFFFFFFF));
if (($addr = $l11 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t208 = F955::run((int)(($t205 === 14)), $l12, $l7, $t206, $t207, ($l11 + 1312) & 0xFFFFFFFF, $l30);
$l4 = $t208;
} while (false);
$t209 = (((int)(((\abs(($l4 - $l7))) <= (0.001)))) === 0);
if ($t209) { break 1; }
if (($addr = $l11 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l11 + 8) & 0xFFFFFFFF, $t210, $t211, $t212, $t213);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1768, $t214);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1760, $t215);
} while (false);
if (($addr = $l11 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1520, $t216 + $t217);
if (($addr = $l11 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1536, $t218 + $t219);
if (($addr = $l11 + 1506) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$t221 = ($t220 !== 1);
if ($t221) { break 5; }
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t222;
if (($addr = $l11 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t223;
$t224 = !(($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t224) { break 4; }
$l40 = (\is_int($v64 = $l40 - $l39) ? $v64 : __sub64($l40, $l39));
if (($addr = $l11 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ((($t225 + (__mul32((($l39 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t226;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t227 = ($l40 !== 0);
if ($t227) { break 1; }
if (($addr = $l11 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1178::run($t228, $t229, $t230);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
if (($addr = $l11 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 === 0);
if ($t232) { break 1; }
$t233 = __loadI6432U($l11 + 1672);
F85::run($t233);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
if (($addr = $l11 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t235 = ($t234 === 0);
if ($t235) { break 1; }
$t236 = __loadI6432U($l11 + 1696);
F85::run($t236);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
if (($addr = $l11 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t238 = (((int)(($t237 === 0))) === 0);
if ($t238) { break 8; }
break 9;
} while (false);
do {
$t239 = __loadF64((($l12 + 4294967280) & 0xFFFFFFFF));
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t239 + $t240;
$t241 = ($l4 > $l7);
if ($t241) { break 1; }
$t242 = ($l7 != $l7);
if ($t242) { break 1; }
do {
$t243 = ($l4 == $l7);
if ($t243) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeF64($l11 + 1888, $l4);
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(70438701, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 265);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1178::run($t244, $t245, $t246);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
if (($addr = $l11 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t248 = ($t247 === 0);
if ($t248) { break 1; }
$t249 = __loadI6432U($l11 + 1672);
F85::run($t249);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
if (($addr = $l11 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = ($t250 === 0);
if ($t251) { break 1; }
$t252 = __loadI6432U($l11 + 1696);
F85::run($t252);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
if (($addr = $l11 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t254 = (((int)(($t253 === 0))) === 0);
if ($t254) { break 2; }
break 3;
} while (false);
if (($addr = $l11 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1178::run($t255, $t256, $t257);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
if (($addr = $l11 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t259 = ($t258 === 0);
if ($t259) { break 1; }
$t260 = __loadI6432U($l11 + 1672);
F85::run($t260);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
if (($addr = $l11 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t262 = ($t261 === 0);
if ($t262) { break 1; }
$t263 = __loadI6432U($l11 + 1696);
F85::run($t263);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
if (($addr = $l11 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = ($t264 === 0);
if ($t265) { break 2; }
} while (false);
$t266 = __loadI6432U($l11 + 1720);
F85::run($t266);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
do {
do {
do {
do {
do {
if (($addr = $l11 + 1506) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
$t268 = $t267;
if ($t268) { break 1; }
if (($addr = $l11 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t269;
$t270 = ($l41 === 0);
if ($t270) { break 2; }
if (($addr = $l11 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t271;
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t272;
$l39 = ((($l39 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l40 : $l39;
$l12 = __mul32((($l40 & 0xFFFFFFFF)), 40);
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((($t273 + (__mul32((($l41 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 4294966952) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t274 = ($l39 === $l40);
if ($t274) { break 4; }
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = !(($l40 ^ \PHP_INT_MIN) < ($t275 ^ \PHP_INT_MIN));
if ($t276) { break 5; }
if (($addr = $l11 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F966::run($l8, ($t277 + $l12) & 0xFFFFFFFF);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
continue 1;
}
} while (false);
if (($addr = $l11 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = ($t278 === 0);
if ($t279) { break 5; }
break 4;
} while (false);
if (($addr = $l11 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t281 = (((int)(($t280 === 0))) === 0);
if ($t281) { break 3; }
break 4;
} while (false);
if (($addr = $l11 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t283 = (((int)(($t282 === 0))) === 0);
if ($t283) { break 2; }
break 3;
} while (false);
F48::run(812440962, 429);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t284 = __loadI6432U($l11 + 1624);
F85::run($t284);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
if (($addr = $l11 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t285;
if (($addr = $l11 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t286;
__storeI64($l25 + 8, 0);
if (($addr = $l11 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t287;
__storeI64($l25 + 16, 0);
__storeI64($l25, 0);
$l40 = $l41;
$l12 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t288 = ($l40 === 0);
if ($t288) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1056) & 0xFFFFFFFF, $l12, 104);
do {
$t289 = ($l39 !== 0);
if ($t289) { break 1; }
F329::run(($l11 + 1056) & 0xFFFFFFFF);
} while (false);
F113::run($l9, ($l11 + 1056) & 0xFFFFFFFF);
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t290 = __loadI64(0 + 1298456);
$l40 = $t290;
$l42 = $l40 & 4294967295;
__storeI64(0 + 1298456, ((($l42 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l42 + 1) ? $v64 : __add64($l42, 1)))) | ($l40 & -4294967296));
F153::run($l8, ($l8) ? ((($l39 === 0)) ? $l41 : 0) : $l41, $l39);
__storeI6432(0 + 1298456, $l40);
do {
do {
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t291;
if (($addr = $l11 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t292;
$l12 = ($l8 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t293 = ($l12 < $l8);
if ($t293) { break 1; }
__storeI32($l0 + 3608, $l12);
do {
do {
do {
do {
do {
do {
$t294 = ($l40 === 0);
if ($t294) { break 1; }
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
do {
if (($addr = $l11 + 2011) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t295 = \ord($__bloodpdfEngineM[$addr]);
$t296 = ($t295 !== 1);
if ($t296) { break 1; }
if (($addr = $l11 + 1980) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t298 = ($t297 === 4294967295);
if ($t298) { break 1; }
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t299 + (__mul32((($l40 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 699) & 0xFFFFFFFF), 1);
} while (false);
do {
if (($addr = $l11 + 2010) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t300 = \ord($__bloodpdfEngineM[$addr]);
$t301 = ($t300 !== 1);
if ($t301) { break 1; }
if (($addr = $l11 + 1984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t303 = ($t302 !== 4294967295);
if ($t303) { break 3; }
} while (false);
$l12 = ($l40 & 0xFFFFFFFF);
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t304;
break 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t305;
__storeI64($l9, 0);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t306;
__storeI64($l9 + 8, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t307;
__storeI64($l9 + 16, 0);
__storeI64($l11 + 248, $l40);
__storeI64($l11 + 256, $l39);
__storeI64($l11 + 264, $l41);
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2119::run($l0, $l1, $t308, ($l11 + 1312) & 0xFFFFFFFF, $l28, $t309, $t310, $t311, $t312, $l5, ($l11 + 248) & 0xFFFFFFFF, $l10);
do {
if (($addr = $l11 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t314 = ($t313 < 1);
if ($t314) { break 1; }
F64::run($l5);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
if (($addr = $l11 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t317 = (((int)(($t315 > $t316))) === 0);
if ($t317) { break 5; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t318;
$t319 = ($l40 === 0);
if ($t319) { break 5; }
$l13 = ($l40 & 0xFFFFFFFF);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t320;
do {
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t322 = ($t321 !== 0);
if ($t322) { break 1; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l40);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l12);
F474::run(($l11 + 2632) & 0xFFFFFFFF, $l40, $l40, 1624881925);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t323;
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t324;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t325);
__storeI64($l10 + 8, $l40);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l12);
} while (false);
$t326 = F147::run(((($l12 + ((($l13 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l17);
$l40 = $t326;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t327;
$t328 = !(($l40 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t328) { break 8; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t329;
if (($addr = $l11 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t330;
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t332 = ($t331 !== 0);
if ($t332) { break 4; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l39);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l13);
F148::run(($l11 + 2632) & 0xFFFFFFFF, $l39, $l39, 1624881925);
break 3;
} while (false);
if (($addr = $l11 + 2016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t333;
$l12 = ($l40 & 0xFFFFFFFF);
__storeI328((((($l13 + ((($l12 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 698) & 0xFFFFFFFF), 1);
} while (false);
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t334;
$l12 = ($l13 + ((($l12 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l12 + 488) & 0xFFFFFFFF), $t335);
__storeI64((($l12 + 480) & 0xFFFFFFFF), $l40);
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t336;
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l12 + 504) & 0xFFFFFFFF), $t337);
__storeI64((($l12 + 496) & 0xFFFFFFFF), $l40);
__storeI328((($l12 + 682) & 0xFFFFFFFF), 1);
if (($addr = $l11 + 1995) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t338 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t338;
__storeI328((($l12 + 684) & 0xFFFFFFFF), 1);
__storeI328((($l12 + 685) & 0xFFFFFFFF), $l13 ^ 1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t339;
__storeI64($l9, 0);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t340;
__storeI64($l9 + 8, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t341;
__storeI64($l9 + 16, 0);
if (($addr = $l11 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t342;
if (($addr = $l11 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t343;
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t344;
if (($addr = $l11 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t345;
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t346;
__storeI64($l11 + 288, $l41);
__storeI64($l11 + 280, $l39);
__storeI64($l11 + 272, $l40);
$l43 = ($l12 + 264) & 0xFFFFFFFF;
F2119::run($l0, $l1, $l13, ($l11 + 1312) & 0xFFFFFFFF, $l28, $l4, $l7, $l46, $l42, $l5, ($l11 + 272) & 0xFFFFFFFF, $l43);
do {
if (($addr = $l11 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t348 = ($t347 < 1);
if ($t348) { break 1; }
F64::run($l5);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
if (($addr = $l11 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t351 = (((int)(($t349 > $t350))) === 0);
if ($t351) { break 3; }
$l45 = ($l12 + 272) & 0xFFFFFFFF;
if (($addr = $l45) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t352;
$t353 = ($l40 === 0);
if ($t353) { break 3; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t354;
$l44 = ($l40 & 0xFFFFFFFF);
do {
$l47 = ($l12 + 280) & 0xFFFFFFFF;
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t356 = ($t355 !== 0);
if ($t356) { break 1; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l40);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l13);
F474::run(($l11 + 2632) & 0xFFFFFFFF, $l40, $l40, 1624881925);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t357;
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t358;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l47, $t359);
__storeI64($l45, $l40);
__storeI32((($l12 + 268) & 0xFFFFFFFF), 0);
__storeI32($l43, $l13);
} while (false);
$t360 = F147::run(((($l13 + ((($l44 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l17);
$l40 = $t360;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t361;
$t362 = !(($l40 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t362) { break 5; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t363;
if (($addr = $l11 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t364;
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t366 = ($t365 !== 0);
if ($t366) { break 2; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l39);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l13);
F148::run(($l11 + 2632) & 0xFFFFFFFF, $l39, $l39, 1624881925);
} while (false);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t367;
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t368;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t369);
__storeI64($l0 + 3088, $l39);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l13);
} while (false);
$l12 = __mul32((($l40 & 0xFFFFFFFF)), 696);
__storeF64((((($l13 + $l12) & 0xFFFFFFFF) + 608) & 0xFFFFFFFF), $l7);
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t370 + $l12) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF), $t371);
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t372 + $l12) & 0xFFFFFFFF) + 624) & 0xFFFFFFFF), $t373);
} while (false);
__storeI32($l0 + 3608, $l8);
do {
if (($addr = $l11 + 2009) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t374 = \ord($__bloodpdfEngineM[$addr]);
$t375 = ($t374 !== 1);
if ($t375) { break 1; }
if (($addr = $l11 + 1976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3604, $t376);
} while (false);
if (($addr = $l11 + 1956) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1356::run($l0, $t377);
if (($addr = $l11 + 2006) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t378 = \ord($__bloodpdfEngineM[$addr]);
F1525::run($l0, $t378);
continue 6;
} while (false);
F45::run(812440962, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F873::run(($l11 + 200) & 0xFFFFFFFF, $l16, $l12);
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t379;
__storeI64($l11 + 2464, $l41);
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t380;
__storeI64($l11 + 2456, $l42);
if (($addr = $l11 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 2452, $t381);
if (($addr = $l11 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t382;
__storeI32($l11 + 2448, $l45);
do {
do {
$t383 = ($l13 !== 1);
if ($t383) { break 1; }
$t384 = F1353::run(($l11 + 2448) & 0xFFFFFFFF);
$t385 = (($t384 & 1) === 0);
if ($t385) { break 2; }
} while (false);
$t386 = ($l41 < 1);
if ($t386) { continue 2; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
continue 2;
} while (false);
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
if (($addr = $l11 + 1504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t387 = \ord($__bloodpdfEngineM[$addr]);
$t388 = $t387;
if ($t388) { break 1; }
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t389;
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t390;
$l48 = $l47;
$t391 = !(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t391) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t393 = __loadI32((($t392 + (($l47 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t393;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t394;
$t395 = !(($l13 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t395) { break 7; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t396;
$l13 = ($l50 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t398 = ($t397 > (0.001));
if ($t398) { break 1; }
if (($addr = $l13 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t399 = \ord($__bloodpdfEngineM[$addr]);
$t400 = ($t399 === 14);
if ($t400) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t401;
$t402 = !(($l48 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t402) { break 6; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t403;
$t404 = __loadI32((($l52 + ((($l47 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l53 = $t404;
$t405 = ($l53 === 4294967295);
if ($t405) { break 1; }
$l47 = 0;
do {
$t406 = !(($l53 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t406) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t408 = __loadI32((($t407 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t408;
} while (false);
$t409 = !(($l47 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t409) { break 6; }
do {
$t410 = __loadI328U((((($l50 + ((($l47 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t411 = ($t410 + 4294967292) & 0xFFFFFFFF;
if ($t411 === 0) { break 3; } elseif ($t411 === 1) { break 3; } elseif ($t411 === 2) { break 3; } elseif ($t411 === 3) { break 3; } elseif ($t411 === 4) { break 2; } elseif ($t411 === 5) { break 2; } elseif ($t411 === 6) { break 2; } elseif ($t411 === 7) { break 2; } elseif ($t411 === 8) { break 2; } elseif ($t411 === 9) { break 2; } elseif ($t411 === 10) { break 1; } else { break 2; }
} while (false);
$t412 = __loadI328U((($l13 + 1488) & 0xFFFFFFFF));
$l47 = $t412;
$t413 = ($l47 === 2);
if ($t413) { break 2; }
$t414 = ($l47 !== 3);
if ($t414) { break 1; }
$t415 = __loadF64((($l13 + 1480) & 0xFFFFFFFF));
$t416 = ($t415 != (0.0));
if ($t416) { break 2; }
} while (false);
$l13 = 0;
do {
$t417 = !(($l40 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t417) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t419 = __loadI32((($t418 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t419;
} while (false);
$t420 = !(($l13 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t420) { break 4; }
$l47 = ($l50 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l47 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t421 = \ord($__bloodpdfEngineM[$addr]);
$t422 = (($t421 & 6) === 2);
if ($t422) { break 1; }
do {
$t423 = __loadI328U((($l47 + 1488) & 0xFFFFFFFF));
$l50 = $t423;
$t424 = ($l50 === 2);
if ($t424) { break 1; }
do {
$t425 = ($l50 !== 3);
if ($t425) { break 1; }
$t426 = __loadF64((($l47 + 1480) & 0xFFFFFFFF));
$t427 = ($t426 != (0.0));
if ($t427) { break 2; }
} while (false);
$t428 = __loadI328U((($l47 + 1560) & 0xFFFFFFFF));
$l50 = $t428;
$t429 = ($l50 === 2);
if ($t429) { break 1; }
do {
$t430 = ($l50 !== 3);
if ($t430) { break 1; }
$t431 = __loadF64((($l47 + 1552) & 0xFFFFFFFF));
$t432 = ($t431 != (0.0));
if ($t432) { break 2; }
} while (false);
$t433 = __loadI328U((($l47 + 1584) & 0xFFFFFFFF));
$l50 = $t433;
$t434 = ($l50 === 2);
if ($t434) { break 1; }
$t435 = ($l50 !== 3);
if ($t435) { break 2; }
$t436 = __loadF64((($l47 + 1576) & 0xFFFFFFFF));
$t437 = ($t436 == (0.0));
if ($t437) { break 2; }
} while (false);
$t438 = !(($l40 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t438) { break 3; }
$t439 = __loadI328U((((($l52 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l47 = $t439;
F873::run(($l11 + 176) & 0xFFFFFFFF, $l16, $l12);
if (($addr = $l11 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t440;
__storeI64($l11 + 2544, $l46);
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2536, $t441);
if (($addr = $l11 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2528, $t442);
$t443 = F1166::run(($l11 + 2528) & 0xFFFFFFFF, $l47);
$l47 = $t443;
do {
$t444 = ($l46 < 1);
if ($t444) { break 1; }
F64::run(($l11 + 2528) & 0xFFFFFFFF);
} while (false);
$t445 = $l47 & 1;
if ($t445) { break 1; }
do {
if (($addr = $l0 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t447 = ($t446 === 0);
if ($t447) { break 1; }
$t448 = F74::run($l15, 8, 339561363);
$l47 = $t448;
__storeI32($l47 + 4, $l13);
__storeI32($l47, $l12);
} while (false);
$t449 = F1535::run($l0, $l13, 0);
$l47 = $t449;
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t450;
$t451 = !(($l40 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t451) { break 2; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t452;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t454 = ($t453 !== 0);
if ($t454) { break 1; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l46);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l13);
F527::run(($l11 + 2632) & 0xFFFFFFFF, $l46, $l46, 339561363);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t455;
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t456;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t457);
__storeI64($l0 + 1424, $l46);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l13);
} while (false);
__storeI32((($l13 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l47);
} while (false);
F2120::run($l0, $l12, 1);
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t459 = !(($l40 ^ \PHP_INT_MIN) < ($t458 ^ \PHP_INT_MIN));
if ($t459) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t461 = __loadI32((($t460 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t461;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t463 = !(($l13 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN));
if ($t463) { break 1; }
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t464 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t465 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t465;
$t466 = ($l47 + 4294967277) & 0xFFFFFFFF;
if ($t466 === 0) { break 2; } elseif ($t466 === 1) { break 1; } else { break 3; }
} while (false);
$t467 = ($l41 < 1);
if ($t467) { continue 14; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
continue 14;
} while (false);
do {
$t468 = ($l41 < 1);
if ($t468) { break 1; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
F880::run(($l11 + 160) & 0xFFFFFFFF, $l0, $l12);
do {
$t469 = __loadI648U($l11 + 160);
$t470 = ($t469 === 0);
if ($t470) { break 1; }
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t474 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1998) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t475 = \ord($__bloodpdfEngineM[$addr]);
F1194::run($l0, $l1, $l12, 1, $l5, $t471, $t472, $t473, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t474 | $t475);
} while (false);
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t477 = !(($l40 ^ \PHP_INT_MIN) < ($t476 ^ \PHP_INT_MIN));
if ($t477) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t479 = __loadI32((((($t478 + $l8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t479;
$t480 = ($l8 === 4294967295);
if ($t480) { break 1; }
if (($addr = $l11 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run($l27, $t481);
F133::run($l26, $l12);
__storeI32($l11 + 1968, $l8);
continue 14;
} while (false);
F881::run(($l11 + 144) & 0xFFFFFFFF, $l0, $l12);
$t482 = __loadI648U($l11 + 144);
$t483 = ($t482 === 0);
if ($t483) { continue 13; }
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t487 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1998) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t488 = \ord($__bloodpdfEngineM[$addr]);
F1194::run($l0, $l1, $l12, 0, $l5, $t484, $t485, $t486, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t487 | $t488);
continue 13;
} while (false);
if (($addr = $l13 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t489 = \ord($__bloodpdfEngineM[$addr]);
$l53 = $t489;
if (($addr = $l13 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
$l52 = $t490;
if (($addr = $l13 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t491 = \ord($__bloodpdfEngineM[$addr]);
$l50 = $t491;
do {
do {
do {
do {
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t493 = ($t492 > 559);
if ($t493) { break 1; }
if (($addr = $l11 + 2001) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t494 = \ord($__bloodpdfEngineM[$addr]);
$t495 = (($t494 & 1) === 0);
if ($t495) { break 1; }
$l13 = (int)(($l41 < -6917529027641081856));
$t496 = ((($l13) ? (((($l41 >> 56) & 255)) & 31) : $l42) !== 6);
if ($t496) { break 1; }
$t497 = F21::run(($l13) ? (($l11 + 2448) & 0xFFFFFFFF) : $l45, 1059315, 6);
if (($addr = $l11 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t499 = ((int)(($t497 !== 0))) | ((int)(($t498 !== 0)));
if ($t499) { break 1; }
$t500 = (($l50 & 6) === 2);
if ($t500) { break 1; }
do {
$t501 = ($l41 < 1);
if ($t501) { break 1; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t502;
$l8 = ($l13 + $l44) & 0xFFFFFFFF;
$t503 = ($l8 < $l13);
if ($t503) { break 4; }
__storeI32($l0 + 3608, $l8);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t505 = !(($l39 ^ \PHP_INT_MIN) < ($t504 ^ \PHP_INT_MIN));
if ($t505) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t507 = __loadI328U((((($t506 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l47 = $t507;
if (($addr = $l11 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t508;
if (($addr = $l11 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t509;
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t510;
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t511;
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1360::run(($l11 + 2632) & 0xFFFFFFFF, $l0, $l1, $l12, $l3, $t512, $l5);
$l8 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t514 = !(($l40 ^ \PHP_INT_MIN) < ($t513 ^ \PHP_INT_MIN));
if ($t514) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t516 = __loadI32((($t515 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t516;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t518 = !(($l8 ^ \PHP_INT_MIN) < ($t517 ^ \PHP_INT_MIN));
if ($t518) { break 2; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t519 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t520 = __loadI328U((($l12 + 1632) & 0xFFFFFFFF));
$l8 = $t520;
do {
do {
$t521 = __loadI328U((($l12 + 1680) & 0xFFFFFFFF));
$l45 = $t521;
$t522 = $l45;
if ($t522) { break 1; }
$l56 = 0.0;
$t523 = (($l8 & 255) === 0);
if ($t523) { break 2; }
break 16;
} while (false);
$t524 = F252::run(($l12 + 1664) & 0xFFFFFFFF, $l3);
$l56 = $t524;
$t525 = $l8 & 255;
if ($t525) { break 15; }
if (($addr = $l11 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t526;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t527;
break 16;
} while (false);
$l56 = 0.0;
if (($addr = $l11 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t528;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t529;
$l3 = ($l3 - $l57) * (0.5);
$t530 = (((int)(($l3 >= (0.0)))) === 0);
if ($t530) { break 15; }
$t531 = ($l3 == (0.0));
if ($t531) { break 15; }
$l56 = $l3;
break 15;
} while (false);
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t532;
$l58 = ($l13 + $l44) & 0xFFFFFFFF;
$t533 = ($l58 < $l13);
if ($t533) { break 1; }
__storeI32($l0 + 3608, $l58);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2064, $t534);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2072, $t535);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t536;
__storeI64($l11 + 2080, $l46);
do {
do {
$t537 = ($l46 > 0);
if ($t537) { break 1; }
$t538 = ($l46 !== -5764607523034234880);
if ($t538) { break 2; }
} while (false);
F73::run(($l11 + 2064) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2440, $t539);
if (($addr = $l11 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2432, $t540);
if (($addr = $l11 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2424, $t541);
$t542 = F2121::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l50, $l52, $l53, $l43, ($l11 + 2424) & 0xFFFFFFFF);
$l50 = $t542;
do {
if (($addr = $l11 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t544 = ($t543 < 1);
if ($t544) { break 1; }
F64::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
do {
$t545 = (($l50 & 1) === 0);
if ($t545) { break 1; }
$t546 = ($l41 < 1);
if ($t546) { break 14; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
break 14;
} while (false);
$t547 = ((($l47 + 4294967286) & 0xFFFFFFFF) > 7);
if ($t547) { break 12; }
do {
$t548 = ($l41 < 1);
if ($t548) { break 1; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l13);
F1170::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l43);
F75::run(($l11 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, 140877403);
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t549;
if (($addr = $l11 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t550;
__storeI32($l8, $l12);
__storeI64($l11 + 2408, 1);
__storeI32($l11 + 2404, 0);
__storeI64($l11 + 2416, $l40);
__storeI32($l11 + 2400, $l8);
if (($addr = $l11 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t551;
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
do {
do {
do {
do {
$t552 = ($l8 !== 4294967295);
if ($t552) { break 1; }
if (($addr = $l11 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t553;
$t554 = ($l40 === 0);
if ($t554) { break 2; }
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : __add64($l40, -1));
__storeI64($l11 + 1704, $l40);
if (($addr = $l11 + 1696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t556 = __loadI32((($t555 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t556;
break 14;
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $l8;
$t558 = !(($l40 ^ \PHP_INT_MIN) < ($t557 ^ \PHP_INT_MIN));
if ($t558) { break 2; }
do {
do {
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = (($l8 * 28) & 0xFFFFFFFF);
$l13 = ($t559 + $l45) & 0xFFFFFFFF;
$t560 = __loadI328U((($l13 + 26) & 0xFFFFFFFF));
$t561 = $t560;
if ($t561 === 0) { break 4; } elseif ($t561 === 1) { break 3; } elseif ($t561 === 2) { break 2; } elseif ($t561 === 3) { break 1; } else { break 4; }
} while (false);
$t562 = __loadI32((($l13 + 8) & 0xFFFFFFFF));
$l8 = $t562;
break 15;
} while (false);
F471::run(($l11 + 56) & 0xFFFFFFFF, $l16, $l8);
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t563;
__storeI64($l11 + 2144, $l41);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2136, $t564);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2128, $t565);
$t566 = F1491::run(($l11 + 2128) & 0xFFFFFFFF);
$l8 = $t566;
do {
$t567 = ($l41 < 1);
if ($t567) { break 1; }
F64::run(($l11 + 2128) & 0xFFFFFFFF);
} while (false);
$t568 = (($l8 & 1) === 0);
if ($t568) { break 2; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t570 = !(($l40 ^ \PHP_INT_MIN) < ($t569 ^ \PHP_INT_MIN));
if ($t570) { break 13; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t572 = __loadI32((((($t571 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t572;
break 14;
} while (false);
F873::run(($l11 + 80) & 0xFFFFFFFF, $l16, $l8);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t573;
__storeI64($l11 + 2392, $l41);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2384, $t574);
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2376, $t575);
$t576 = F1353::run(($l11 + 2376) & 0xFFFFFFFF);
$l13 = $t576;
do {
$t577 = ($l41 < 1);
if ($t577) { break 1; }
F64::run(($l11 + 2376) & 0xFFFFFFFF);
} while (false);
do {
$t578 = (($l13 & 1) === 0);
if ($t578) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t580 = !(($l40 ^ \PHP_INT_MIN) < ($t579 ^ \PHP_INT_MIN));
if ($t580) { break 13; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t582 = __loadI32((((($t581 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t582;
break 14;
} while (false);
$l13 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t584 = !(($l40 ^ \PHP_INT_MIN) < ($t583 ^ \PHP_INT_MIN));
if ($t584) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t586 = __loadI32((($t585 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t586;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t588 = !(($l13 ^ \PHP_INT_MIN) < ($t587 ^ \PHP_INT_MIN));
if ($t588) { break 3; }
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t589 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t590 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t590;
$t591 = ($l47 + 4294967277) & 0xFFFFFFFF;
if ($t591 === 0) { break 2; } elseif ($t591 === 1) { break 1; } else { break 3; }
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t593 = !(($l40 ^ \PHP_INT_MIN) < ($t592 ^ \PHP_INT_MIN));
if ($t593) { break 14; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t595 = __loadI32((((($t594 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t595;
break 15;
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t597 = !(($l40 ^ \PHP_INT_MIN) < ($t596 ^ \PHP_INT_MIN));
if ($t597) { break 13; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t598 + $l45) & 0xFFFFFFFF;
$t599 = __loadI32((($l8 + 8) & 0xFFFFFFFF));
$l13 = $t599;
do {
$t600 = __loadI32((($l8 + 4) & 0xFFFFFFFF));
$l8 = $t600;
$t601 = ($l8 !== 4294967295);
if ($t601) { break 1; }
$l8 = $l13;
break 15;
} while (false);
F133::run($l27, $l13);
break 14;
} while (false);
if (($addr = $l13 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t602 = \ord($__bloodpdfEngineM[$addr]);
$t603 = (($t602 & 6) === 2);
if ($t603) { break 1; }
if (($addr = $l13 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t604 = \ord($__bloodpdfEngineM[$addr]);
$t605 = $t604;
if ($t605) { break 1; }
$t606 = ((($l47 + 4294967286) & 0xFFFFFFFF) > 7);
if ($t606) { break 1; }
F133::run(($l11 + 2400) & 0xFFFFFFFF, $l8);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t608 = !(($l40 ^ \PHP_INT_MIN) < ($t607 ^ \PHP_INT_MIN));
if ($t608) { break 12; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t610 = __loadI32((((($t609 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t610;
break 13;
} while (false);
if (($addr = $l11 + 1992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t611 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t612 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t611 | $t612;
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t613;
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t614;
do {
do {
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t615;
$t616 = (((int)(($l40 === 0))) === 0);
if ($t616) { break 1; }
$l56 = 0.0;
break 2;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t618 = !(($l39 ^ \PHP_INT_MIN) < ($t617 ^ \PHP_INT_MIN));
if ($t618) { break 4; }
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1993) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t620 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t624 = __loadI328U((((($t623 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
if (($addr = $l11 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1221::run(($l11 + 2328) & 0xFFFFFFFF, $l0, $l12, 8, $t619, $l4, $l7, $t620, $t621, $t622, $l13, $t624, $t625, $l40);
if (($addr = $l11 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t626;
if (($addr = $l11 + 2336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t627;
if (($addr = $l11 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t628;
F2122::run($l19);
} while (false);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1864, $t629);
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1872, $t630);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t631;
$l12 = ($l8 + $l44) & 0xFFFFFFFF;
$t632 = ($l12 < $l8);
if ($t632) { break 4; }
__storeI32($l0 + 3608, $l12);
do {
$t633 = ($l12 <= 255);
if ($t633) { break 1; }
do {
if (($addr = $l11 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t635 = ($t634 === 0);
if ($t635) { break 1; }
$t636 = __loadI6432U($l11 + 2400);
F85::run($t636);
} while (false);
F1222::run($l9);
break 8;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t638 = !(($l39 ^ \PHP_INT_MIN) < ($t637 ^ \PHP_INT_MIN));
if ($t638) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t639;
F842::run(($l11 + 2632) & 0xFFFFFFFF);
__storeI328($l11 + 5667, 8);
$l12 = ($l12 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 5660, $t640);
if (($addr = $l12 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2528, $t641);
if (($addr = $l12 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2536, $t642);
if (($addr = $l12 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2544, $t643);
F994::run(($l11 + 2528) & 0xFFFFFFFF);
if (($addr = $l11 + 4584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t644, $t645, $t646);
if (($addr = $l11 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t647);
if (($addr = $l11 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t648);
if (($addr = $l11 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t649);
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 5440, $t650);
if (($addr = $l12 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l11 + 5644, $t651);
if (($addr = $l12 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t652 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5681, $t652);
if (($addr = $l12 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 5448, $t653);
if (($addr = $l12 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t654 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5684, $t654);
if (($addr = $l12 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t655 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5736, $t655);
if (($addr = $l12 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t656 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5687, $t656);
if (($addr = $l12 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t657 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5673, $t657);
if (($addr = $l12 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t658 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5711, $t658);
if (($addr = $l12 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 5536, $t659);
if (($addr = $l12 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 5544, $t660);
if (($addr = $l12 + 3081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t661 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5713, $t661);
if (($addr = $l12 + 3094) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t662 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 5726, $t662);
$t663 = F139::run($l0, ($l11 + 2632) & 0xFFFFFFFF);
$l45 = $t663;
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t664;
$l47 = ($l12 + 17) & 0xFFFFFFFF;
$t665 = ($l47 >= $l12);
if ($t665) { break 6; }
F45::run(70438701, 914);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 711);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 895);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(43617594, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 3612, $l47);
if (($addr = $l11 + 2400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t666;
if (($addr = $l11 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t667;
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F936::run(($l11 + 2224) & 0xFFFFFFFF, $l0, $l1, 4294967295, $l45, (($l40 === 0)) ? 1298688 : $l12, $l40, $l4, $t668, $l5, 0, 0.0, 0, 0.0);
do {
if (($addr = $l11 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t670 = ($t669 === 0);
if ($t670) { break 1; }
F85::run($l12);
} while (false);
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t671;
$l45 = ($l12 + 4294967279) & 0xFFFFFFFF;
$t672 = ($l45 > $l12);
if ($t672) { break 2; }
__storeI32($l0 + 3612, $l45);
F113::run($l9, ($l11 + 2224) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l8);
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t673;
$l59 = $l3;
do {
$l12 = (int)(($l7 > ($l3 + (0.0001))));
$t674 = ($l12 === 0);
if ($t674) { break 1; }
__storeF64($l11 + 1888, $l7);
$l59 = $l7;
} while (false);
if (($addr = $l11 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t675;
$t676 = ($l41 === 0);
if ($t676) { continue 22; }
__storeI328($l11 + 1996, 0);
__storeI328($l11 + 1994, 0);
do {
do {
if (($addr = $l11 + 1993) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t677 = \ord($__bloodpdfEngineM[$addr]);
$t678 = ($t677 !== 1);
if ($t678) { break 1; }
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t679;
$l57 = (($l7 > (0.0))) ? $l7 : (0.0);
do {
do {
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t680;
$t681 = ($l7 < (0.0));
if ($t681) { break 1; }
$l3 = 0.0;
$t682 = ($l7 != (0.0));
if ($t682) { break 2; }
} while (false);
$l3 = $l7;
} while (false);
$l7 = $l57 + $l3;
break 2;
} while (false);
$l7 = 0.0;
$t683 = ($l13 | ($l12 ^ 4294967295)) & 1;
if ($t683) { break 1; }
$t684 = ($l59 > $l3);
if ($t684) { break 1; }
$t685 = ($l3 != $l3);
if ($t685) { break 1; }
do {
$t686 = ($l59 == $l3);
if ($t686) { break 1; }
$l59 = $l3;
break 2;
} while (false);
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1];
} while (false);
$l7 = $l59 + $l7;
__storeF64($l11 + 1888, $l7);
$l12 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t688;
$t689 = !(($l8 ^ \PHP_INT_MIN) < ($t687 ^ \PHP_INT_MIN));
if ($t689) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t691 = __loadI32((($t690 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t691;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t693 = !(($l12 ^ \PHP_INT_MIN) < ($t692 ^ \PHP_INT_MIN));
if ($t693) { break 2; }
$l40 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t695 = __loadI328U((((($t694 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t696 = ($t695 === 0);
if ($t696) { break 1; }
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t699;
$t700 = __loadF64((((($l12 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l4 = (((($l4 > (0.0))) ? $l4 : $t697) + ($l56 + $t698)) - $t700;
break 2;
} while (false);
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l56 + $t701;
if (($addr = $l11 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t702;
} while (false);
$l8 = __mul32((($l40 & 0xFFFFFFFF)), 104);
$l13 = ($l12 + $l8) & 0xFFFFFFFF;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l7 - $t703;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 - $t704;
do {
if (($addr = $l11 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t706 = ($t705 !== 0);
if ($t706) { break 1; }
__storeI64($l11 + 2648, 0);
__storeI64($l11 + 2640, $l41);
__storeI32($l11 + 2636, 0);
__storeI32($l11 + 2632, $l12);
F474::run(($l11 + 2632) & 0xFFFFFFFF, $l41, $l41, 2005120881);
__storeI32($l11 + 1580, 0);
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1592, $t707);
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1584, $t708);
if (($addr = $l11 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t709;
__storeI32($l11 + 1576, $l12);
} while (false);
F112::run($l0, ($l12 + $l8) & 0xFFFFFFFF, $l4, $l7);
if (($addr = $l11 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2123::run($l0, $t710, $t711, $l4, $l7);
if (($addr = $l11 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t713 = !(($l40 ^ \PHP_INT_MIN) < ($t712 ^ \PHP_INT_MIN));
if ($t713) { break 3; }
if (($addr = $l11 + 1576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t715 = __loadF64((((($t714 + $l8) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t715;
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI328($l11 + 1995, 1);
__storeI328($l11 + 1998, 0);
__storeI3216($l11 + 1992, 257);
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1888, $l7 + $t716);
continue 22;
} while (false);
F45::run(70438701, 937);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1002560440, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1002560440, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 4294967295;
} while (false);
__storeI32($l11 + 1968, $l8);
continue 1;
}
} while (false);
F45::run(70438701, 556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(883426625, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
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
$t717 = F1202::run($l47);
$t718 = $t717 & 1;
if ($t718) { break 1; }
$l50 = (int)(($l41 < -6917529027641081856));
$l46 = __add64((($l50) ? (((($l41 >> 56) & 255)) & 31) : $l42), -2);
$t719 = ((1 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t719) { break 2; }
$l50 = ($l50) ? (($l11 + 2448) & 0xFFFFFFFF) : $l45;
do {
do {
$t720 = ($l46 & 0xFFFFFFFF);
if ($t720 === 0) { break 2; } elseif ($t720 === 1) { break 1; } else { break 2; }
} while (false);
$t721 = F21::run($l50, 1053963, 3);
$t722 = ($t721 === 0);
if ($t722) { break 2; }
break 3;
} while (false);
if (($addr = $l50) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t724 = ($t723 !== 29282);
if ($t724) { break 2; }
} while (false);
$t725 = $l47;
if ($t725 === 0) { break 3; } elseif ($t725 === 1) { break 4; } elseif ($t725 === 2) { break 2; } else { break 4; }
} while (false);
$t726 = F1228::run(($l11 + 2448) & 0xFFFFFFFF);
$l50 = $t726;
$t727 = ($l47 === 0);
if ($t727) { break 2; }
$t728 = (($l50 & 1) === 0);
if ($t728) { break 2; }
$t729 = ($l47 !== 2);
if ($t729) { break 3; }
} while (false);
$l47 = (int)(($l41 < -6917529027641081856));
$l42 = __add64((($l47) ? (((($l41 >> 56) & 255)) & 31) : $l42), -2);
$t730 = ((1 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t730) { break 12; }
$l45 = ($l47) ? (($l11 + 2448) & 0xFFFFFFFF) : $l45;
$t731 = ($l42 & 0xFFFFFFFF);
if ($t731 === 0) { break 3; } elseif ($t731 === 1) { break 4; } else { break 3; }
} while (false);
do {
$t732 = ($l41 < 1);
if ($t732) { break 1; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l13);
F1170::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l43);
if (($addr = $l11 + 1507) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t733 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t733;
if (($addr = $l11 + 1992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t734 = \ord($__bloodpdfEngineM[$addr]);
$l45 = $t734;
do {
do {
if (($addr = $l11 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t735;
$t736 = (((int)(($l7 > (0.0)))) === 0);
if ($t736) { break 1; }
$l50 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t738 = !(($l40 ^ \PHP_INT_MIN) < ($t737 ^ \PHP_INT_MIN));
if ($t738) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t740 = __loadI32((($t739 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l50 = $t740;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t742 = !(($l50 ^ \PHP_INT_MIN) < ($t741 ^ \PHP_INT_MIN));
if ($t742) { break 8; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t744 = __loadI328U((((($t743 + ((($l50 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t745 = $t744;
if ($t745) { break 2; }
} while (false);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t746;
} while (false);
$l45 = $l45 | $l13;
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t747 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t747;
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t748 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t748;
$t749 = (((int)(($l41 === 0))) === 0);
if ($t749) { break 4; }
$l57 = 0.0;
$l46 = 0;
$l50 = 0;
$l53 = 0;
$l42 = 0;
break 5;
} while (false);
$t750 = ($l41 < 1);
if ($t750) { break 13; }
break 12;
} while (false);
if (($addr = $l45) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t752 = ($t751 === 29282);
if ($t752) { break 10; }
break 9;
} while (false);
$t753 = F21::run($l45, 1053963, 3);
$t754 = $t753;
if ($t754) { break 8; }
$t755 = ($l41 >= 1);
if ($t755) { break 10; }
break 11;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t757 = !(($l39 ^ \PHP_INT_MIN) < ($t756 ^ \PHP_INT_MIN));
if ($t757) { break 3; }
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1993) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t760 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t764 = __loadI328U((((($t763 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
if (($addr = $l11 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1221::run(($l11 + 2176) & 0xFFFFFFFF, $l0, $l12, $l47, $t758, $t759, $l4, $t760, $t761, $t762, $l45, $t764, $t765, $l41);
if (($addr = $l11 + 2204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t766;
if (($addr = $l11 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t767;
__storeI64($l21, 0);
if (($addr = $l11 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t768 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t768;
__storeI64($l21 + 8, 0);
if (($addr = $l11 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t769 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t769;
__storeI64($l21 + 16, 0);
if (($addr = $l11 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t770;
if (($addr = $l11 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t771;
if (($addr = $l11 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t772;
} while (false);
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t773;
F1167::run(($l11 + 2152) & 0xFFFFFFFF, $l0, $l12);
if (($addr = $l11 + 2168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t774;
if (($addr = $l11 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t775;
if (($addr = $l11 + 2152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t776 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t776;
F873::run(($l11 + 120) & 0xFFFFFFFF, $l16, $l12);
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t777 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t777;
__storeI64($l11 + 2648, $l41);
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2640, $t778);
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2632, $t779);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t781 = !(($l40 ^ \PHP_INT_MIN) < ($t780 ^ \PHP_INT_MIN));
if ($t781) { break 3; }
$l13 = (int)(($l13 === 1));
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t783 = __loadI328U((((($t782 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t784 = F1166::run(($l11 + 2632) & 0xFFFFFFFF, $t783);
$l8 = $t784;
do {
$t785 = ($l41 < 1);
if ($t785) { break 1; }
F64::run(($l11 + 2632) & 0xFFFFFFFF);
} while (false);
$l7 = ($l13) ? $l56 : $l7;
$l3 = ($l13) ? $l59 : $l3;
do {
$t786 = $l8 & 1;
if ($t786) { break 1; }
$l8 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t788 = !(($l40 ^ \PHP_INT_MIN) < ($t787 ^ \PHP_INT_MIN));
if ($t788) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t790 = __loadI32((($t789 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t790;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t792 = !(($l8 ^ \PHP_INT_MIN) < ($t791 ^ \PHP_INT_MIN));
if ($t792) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t794 = __loadI328U((((($t793 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l8 = $t794;
$t795 = (((($l8 + 4294967292) & 0xFFFFFFFF) & 255) <= 4);
if ($t795) { break 1; }
$t796 = (($l8 & 255) === 9);
if ($t796) { break 1; }
if (($addr = $l0 + 3664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t797 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t797;
__storeI328($l0 + 3664, 0);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t798);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 8, $t799);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 16, $t800);
__storeI328($l11 + 2004, $l47);
__storeI32($l11 + 1972, $l12);
__storeF64($l11 + 1944, $l7);
__storeF64($l11 + 1936, $l4);
__storeF64($l11 + 1928, $l57);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1864, $t801);
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1872, $t802);
__storeI328($l11 + 2008, $l8);
__storeI328($l11 + 2003, 1);
__storeI328($l11 + 2005, $l45 & 1);
do {
do {
if (($addr = $l11 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t803;
$t804 = ($l40 > 0);
if ($t804) { break 1; }
$t805 = ($l40 !== -5764607523034234880);
if ($t805) { break 2; }
} while (false);
F73::run($l23);
} while (false);
__storeI64($l11 + 1232, $l42);
__storeI64($l11 + 1224, $l46);
__storeI32($l11 + 1220, $l53);
__storeI32($l11 + 1216, $l50);
__storeF64($l11 + 1184, $l3);
__storeF64($l11 + 1176, $l7);
__storeI32($l11 + 1168, $l12);
__storeI328($l11 + 1160, 1);
__copy($__bloodpdfEngineM, ($l11 + 1240) & 0xFFFFFFFF, $l24, 72);
__copy($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, ($l11 + 1312) & 0xFFFFFFFF, 704);
__fill($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, 0, 704);
$t806 = F68::run(($l11 + 2016) & 0xFFFFFFFF, 704, 1624881925);
__copy($__bloodpdfEngineM, $t806, ($l11 + 296) & 0xFFFFFFFF, 704);
__storeI64($l37, 0);
__storeI64($l37 + 8, 0);
__storeI64($l37 + 16, 0);
__storeI64($l11 + 1000, 0);
__storeI64($l11 + 1008, 0);
if (($addr = $l11 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t809 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2115::run($l0, $l1, ($l11 + 2016) & 0xFFFFFFFF, $t807, $t808, $t809, $l36, 0, 0.0, ($l11 + 1000) & 0xFFFFFFFF, $l18, $l10);
do {
if (($addr = $l11 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t811 = ($t810 < 1);
if ($t811) { break 1; }
F64::run($l36);
} while (false);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
continue 15;
} while (false);
do {
$t812 = ($l42 === 0);
if ($t812) { break 1; }
F85::run($l50);
} while (false);
if (($addr = $l0 + 3664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t813 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t813;
__storeI328($l0 + 3664, 0);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1864, $t814);
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1872, $t815);
__storeI328($l11 + 2008, $l8);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t816;
$l13 = ($l8 + $l44) & 0xFFFFFFFF;
$t817 = ($l13 < $l8);
if ($t817) { break 5; }
__storeI32($l0 + 3608, $l13);
do {
do {
$t818 = ($l13 < 256);
if ($t818) { break 1; }
F1222::run($l9);
break 2;
} while (false);
if (($addr = $l0 + 3667) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t819 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t819;
if (($addr = $l11 + 2007) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t820 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l11 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI328($l0 + 3667, $t820 & ((int)(($t821 === 0))));
__storeI64($l11 + 2112, 0);
__storeI64($l11 + 2120, 0);
F1223::run($l0, $l1, $l12, $l7, $l3, $l5, 0, 0.0, ($l11 + 2112) & 0xFFFFFFFF, $l9);
__storeI328($l0 + 3667, $l13);
} while (false);
__storeI32($l0 + 3608, $l8);
F2116::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l47, $l45, $l57, $l4, $l7);
continue 13;
} while (false);
F48::run(70438701, 1087);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 1122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1200480702, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1200480702, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 1283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t823 = !(($l40 ^ \PHP_INT_MIN) < ($t822 ^ \PHP_INT_MIN));
if ($t823) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t825 = __loadI328U((((($t824 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t826 = F1166::run(($l11 + 2448) & 0xFFFFFFFF, $t825);
$l8 = $t826;
do {
$t827 = ($l41 < 1);
if ($t827) { break 1; }
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
$t828 = $l8 & 1;
if ($t828) { break 4; }
$t829 = F2124::run($l0, $l12, 0);
$t830 = (($t829 & 1) === 0);
if ($t830) { break 4; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t831;
__storeI64($l11 + 2056, $l40);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2048, $t832);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2040, $t833);
do {
do {
$t834 = ($l40 > 0);
if ($t834) { break 1; }
$t835 = ($l40 !== -5764607523034234880);
if ($t835) { break 2; }
} while (false);
F73::run(($l11 + 2040) & 0xFFFFFFFF);
if (($addr = $l11 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t836 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t836;
} while (false);
F2125::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l43, ($l11 + 2040) & 0xFFFFFFFF);
$t837 = ($l40 < 1);
if ($t837) { break 5; }
F64::run(($l11 + 2040) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(70438701, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t838 = ($l41 < 1);
if ($t838) { break 2; }
} while (false);
F64::run(($l11 + 2448) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t840 = (($l39 ^ \PHP_INT_MIN) < ($t839 ^ \PHP_INT_MIN));
if ($t840) { break 1; }
F48::run(70438701, 1031);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t841 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t842;
if (($addr = $l11 + 1504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t843 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t845 = __loadI328U((((($t844 + ((($l43 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1352::run($l0, $l1, $l2, $l12, $l43, $t841, $l7, ($t843) ? $l7 : (-1.0), $t845, $l5, $l22);
} while (false);
__storeI32($l0 + 3608, $l13);
continue 3;
} while (false);
$t846 = F252::run(($l12 + 1616) & 0xFFFFFFFF, $l3);
$l59 = $t846;
if (($addr = $l11 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t847;
if (($addr = $l11 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t848 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t848;
do {
do {
$t849 = ($l45 === 0);
if ($t849) { break 1; }
$t850 = (($l47 & 255) === 0);
if ($t850) { break 3; }
$t851 = (($l8 & 255) === 0);
if ($t851) { break 3; }
$l56 = 0.0;
$l3 = ($l3 - $l57) - $l59;
$t852 = (((int)(($l3 >= (0.0)))) === 0);
if ($t852) { break 3; }
$t853 = ($l3 == (0.0));
if ($t853) { break 2; }
$l56 = $l3;
break 3;
} while (false);
$l56 = 0.0;
$l3 = ($l3 - $l57) - $l59;
$t854 = (((int)(($l3 >= (0.0)))) === 0);
if ($t854) { break 2; }
$t855 = ($l3 == (0.0));
if ($t855) { break 1; }
$l56 = $l3;
break 2;
} while (false);
$l56 = 0.0;
} while (false);
$l59 = 0.0;
do {
$l3 = ($l7 - $l4) * (0.5);
$t856 = (((int)(($l3 >= (0.0)))) === 0);
if ($t856) { break 1; }
$l59 = $l3;
$t857 = ($l3 != (0.0));
if ($t857) { break 1; }
$l59 = 0.0;
} while (false);
$l3 = $l55 + $l56;
$l56 = (\floor((($l59 * (1.3333333333333333)) + (0.5)))) * (0.75);
do {
do {
$l59 = ($l4 - $l7) * (0.5);
$t858 = (((int)(($l59 >= (0.0)))) === 0);
if ($t858) { break 1; }
$t859 = ($l59 != (0.0));
if ($t859) { break 2; }
} while (false);
$l59 = 0.0;
} while (false);
if (($addr = $l11 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l11 + 2632) & 0xFFFFFFFF, $l3 - $t860, $l59 - $t861);
__storeF64($l11 + 1920, $l57 + $l3);
__storeF64($l11 + 1912, $l3);
__storeF64($l11 + 1904, $l56);
do {
$t862 = ($l4 > $l7);
if ($t862) { break 1; }
$t863 = ($l7 != $l7);
if ($t863) { break 1; }
do {
$t864 = ($l4 == $l7);
if ($t864) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
do {
$l7 = $l54 + $l4;
if (($addr = $l11 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t866 = (((int)(($l7 > $t865))) === 0);
if ($t866) { break 1; }
__storeF64($l11 + 1888, $l7);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 2528) & 0xFFFFFFFF, ($l11 + 2632) & 0xFFFFFFFF, 104);
F113::run($l25, ($l11 + 2528) & 0xFFFFFFFF);
__storeI32($l0 + 3608, $l13);
continue 1;
}
break;
}
} while (false);
F45::run(812440962, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
