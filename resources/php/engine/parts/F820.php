<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F820 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l5 = ($__bloodpdfEngineG0 - 6416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l3 === 0))) { goto B33; }
if (((($l2 & 255) === 0))) { goto B33; }
$l6 = (namespace\__loadI64($l0 + 2648));
$l2 = (namespace\__loadI32($l0 + 3224));
$l7 = $l2;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B33; }
$l8 = (namespace\__loadI32($l0 + 2640));
$l9 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64((($l9 + 600) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B33; }
$t8 = namespace\__loadI32((($l9 + 592) & 0xFFFFFFFF));
$l10 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l11 = ($l10 & 0xFFFFFFFF);
$l9 = ($t8 + ((($l11 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l9 + 102) & 0xFFFFFFFF))) !== 10))) { goto B33; }
$l12 = (namespace\__loadI32((($l9 + 92) & 0xFFFFFFFF)));
if ((($l12 === 4294967295))) { goto B60; }
$l3 = (namespace\__loadI64($l0 + 2624));
$l13 = $l12;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B60; }
$l14 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI328U((($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B60; }
if (($l4 & 1)) { goto B33; }
if ((((namespace\__loadI64($l0 + 2632)) === 0))) { goto B77; }
$l4 = 0;
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l2, 0);
goto B59;
B77:
namespace\__store24($l5 + 6392, 0, $l3, $l14);
namespace\f149(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l14 = (namespace\__loadI32($l5 + 6392));
$l3 = (namespace\__loadI64($l5 + 6400));
$l15 = (namespace\__loadI64($l5 + 6408));
namespace\__store24($l0 + 2616, $l15, $l3, $l14);
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l2));
namespace\__storeI328($l2, 0);
if ((($l4 === 0))) { goto B33; }
$l4 = (int)(($l15 === 0));
goto B59;
B60:
$l3 = (namespace\__loadI64($l0 + 1568));
$l4 = (namespace\__loadI32($l1 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B123; }
$l16 = ($l0 + 1304) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l0 + 1560));
$l4 = ($l14 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 6388, (namespace\__loadI3216U((($l4 + 2709) & 0xFFFFFFFF))));
namespace\__storeI328($l5 + 6390, (namespace\__loadI328U((($l4 + 2711) & 0xFFFFFFFF))));
$l12 = (namespace\__loadI328U((($l4 + 2708) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B138; }
if ((($l12 === 1))) { goto B138; }
$l17 = (namespace\__loadF64((($l4 + 2696) & 0xFFFFFFFF)));
if (((((int)(($l17 > (0.0)))) === 0))) { goto B138; }
$l9 = (namespace\__loadI32((($l9 + 84) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B122; }
$l18 = (namespace\__loadI32((($l4 + 2704) & 0xFFFFFFFF)));
$l4 = ($l14 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U((($l4 + 2740) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l4 + 2728) & 0xFFFFFFFF)));
$t42 = F2158::run($l17, $l12);
$t43 = F2158::run($l19, $l14);
if (((($t42 >= 0x80000000 ? $t42 - 0x100000000 : $t42) <= ($t43 >= 0x80000000 ? $t43 - 0x100000000 : $t43)))) { goto B138; }
F561::run(($l5 + 3256) & 0xFFFFFFFF, $l16, $l9);
namespace\__storeI328($l5 + 5996, $l12);
namespace\__storeI32($l5 + 5992, $l18);
namespace\__storeF64($l5 + 5984, $l17);
namespace\__storeI3216($l5 + 5997, (namespace\__loadI3216U($l5 + 6388)));
namespace\__storeI328($l5 + 5999, (namespace\__loadI328U($l5 + 6390)));
$l12 = (F140::run($l16, ($l5 + 3256) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B121; }
$l8 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B180; }
namespace\__store24($l5 + 6392, 0, $l6, $l8);
F618::run(($l5 + 6392) & 0xFFFFFFFF, $l6, $l6, 1381128693);
$l8 = (namespace\__loadI32($l5 + 6392));
$l6 = (namespace\__loadI64($l5 + 6400));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 6408)), $l6, $l8);
B180:
$l4 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64((($l4 + 600) & 0xFFFFFFFF)));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B120; }
$l9 = (namespace\__loadI32((($l4 + 592) & 0xFFFFFFFF)));
$l14 = ($l4 + 608) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14)) !== 0))) { goto B206; }
namespace\__store24($l5 + 6392, 0, $l3, $l9);
namespace\f539(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l9 = (namespace\__loadI32($l5 + 6392));
$l3 = (namespace\__loadI64($l5 + 6400));
namespace\__storeI64($l14, (namespace\__loadI64($l5 + 6408)));
namespace\__storeI64((($l4 + 600) & 0xFFFFFFFF), $l3);
namespace\__storeI32((($l4 + 596) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l4 + 592) & 0xFFFFFFFF), $l9);
B206:
namespace\__storeI32((((($l9 + ((($l11 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l12);
B138:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B119; }
$l20 = (($l2 * 920) & 0xFFFFFFFF);
$l2 = ($l8 + $l20) & 0xFFFFFFFF;
$t65 = namespace\__loadI64((($l2 + 600) & 0xFFFFFFFF));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B118; }
$t67 = namespace\__loadI32((($l2 + 592) & 0xFFFFFFFF));
$l21 = (($l11 * 104) & 0xFFFFFFFF);
$l2 = ($t67 + $l21) & 0xFFFFFFFF;
$t68 = namespace\__loadF64($l2);
$t69 = namespace\__loadF64($l1);
$l22 = $t68 - $t69;
$l23 = (namespace\__loadI64($l2 + 40));
$l24 = ((($l5 + 120) & 0xFFFFFFFF) + 2741) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l1 + 40));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (namespace\__loadI32($l0 + 1560));
$l26 = (namespace\__loadI64($l0 + 1568));
$l27 = ($l8 + $l20) & 0xFFFFFFFF;
$l18 = ($l27 + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l25;
if ((($l15 === $l23))) { goto B33; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B117; }
$t76 = namespace\__loadI64($l18);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t76 ^ \PHP_INT_MIN)))) { goto B116; }
$l2 = ((namespace\__loadI32((($l27 + 592) & 0xFFFFFFFF))) + $l21) & 0xFFFFFFFF;
$t79 = namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B115; }
$l25 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$t81 = namespace\__loadI32((($l2 + 32) & 0xFFFFFFFF));
$l28 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 104);
$l9 = ($t81 + $l28) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 102)) !== 11))) { continue 1; }
$l2 = (namespace\__loadI32($l9 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B114; }
$l2 = ($l11 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 3252, (namespace\__loadI3216U((($l2 + 2741) & 0xFFFFFFFF))));
namespace\__storeI328($l5 + 3254, (namespace\__loadI328U((($l2 + 2743) & 0xFFFFFFFF))));
$l17 = (namespace\__loadF64($l9));
$l29 = $l17 + (0.5);
$t89 = namespace\__loadF64($l9 + 16);
$l19 = ($l17 + $t89) + (-0.5);
$l30 = (namespace\__loadI32((($l2 + 2736) & 0xFFFFFFFF)));
$l3 = 0;
$l31 = (namespace\__loadF64((($l2 + 2728) & 0xFFFFFFFF)));
$l32 = (namespace\__loadI328U((($l2 + 2740) & 0xFFFFFFFF)));
$l33 = (F2158::run($l31, $l32));
$l8 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = namespace\__mul32((($l3 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l3))) { goto B304; }
$l4 = ((namespace\__loadI32($l1 + 32)) + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + 102) & 0xFFFFFFFF))) !== 11))) { goto B310; }
$t98 = namespace\__loadF64($l4);
$l17 = $l22 + $t98;
if (((((int)(($l17 < $l19))) === 0))) { goto B310; }
$t100 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
if (((((int)((($l17 + $t100) > $l29))) === 0))) { goto B310; }
$l4 = (namespace\__loadI32((($l4 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B113; }
$l4 = ($l11 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 3248, (namespace\__loadI3216U((($l4 + 2709) & 0xFFFFFFFF))));
namespace\__storeI328($l5 + 3250, (namespace\__loadI328U((($l4 + 2711) & 0xFFFFFFFF))));
$l12 = (namespace\__loadI32((($l4 + 2704) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l4 + 2696) & 0xFFFFFFFF)));
$l4 = (namespace\__loadI328U((($l4 + 2708) & 0xFFFFFFFF)));
$l14 = (F2158::run($l17, $l4));
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8)))) { goto B309; }
B310:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
B309:
break;
}
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
namespace\__storeI328($l5 + 3254, (namespace\__loadI328U($l5 + 3250)));
namespace\__storeI3216($l5 + 3252, (namespace\__loadI3216U($l5 + 3248)));
$l30 = $l12;
$l31 = $l17;
$l32 = $l4;
$l8 = $l14;
continue 1;
B304:
break;
}
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) <= ($l33 >= 0x80000000 ? $l33 - 0x100000000 : $l33)))) { continue 1; }
break;
}
$t114 = namespace\__loadI32($l9 + 84);
F561::run(($l5 + 120) & 0xFFFFFFFF, $l16, $t114);
namespace\__storeI3216($l24, (namespace\__loadI3216U($l5 + 3252)));
namespace\__storeI328($l24 + 2, (namespace\__loadI328U($l5 + 3254)));
namespace\__storeI328($l5 + 2860, $l32);
namespace\__storeI32($l5 + 2856, $l30);
namespace\__storeF64($l5 + 2848, $l31);
$l9 = (F140::run($l16, ($l5 + 120) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B112; }
$l8 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B383; }
namespace\__store24($l5 + 6392, 0, $l6, $l8);
F618::run(($l5 + 6392) & 0xFFFFFFFF, $l6, $l6, 1381128693);
$l8 = (namespace\__loadI32($l5 + 6392));
$l6 = (namespace\__loadI64($l5 + 6400));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 6408)), $l6, $l8);
B383:
$l2 = ($l8 + $l20) & 0xFFFFFFFF;
$l11 = ($l2 + 600) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l11));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B111; }
$l12 = ($l2 + 592) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l12));
$l14 = ($l2 + 608) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14)) !== 0))) { goto B411; }
namespace\__store24($l5 + 6392, 0, $l3, $l4);
namespace\f539(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l4 = (namespace\__loadI32($l5 + 6392));
$l3 = (namespace\__loadI64($l5 + 6400));
namespace\__storeI64($l14, (namespace\__loadI64($l5 + 6408)));
namespace\__storeI64($l11, $l3);
namespace\__storeI32((($l2 + 596) & 0xFFFFFFFF), 0);
namespace\__storeI32($l12, $l4);
B411:
$l2 = ($l4 + $l21) & 0xFFFFFFFF;
$l11 = ($l2 + 40) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l11));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B110; }
$l12 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l12));
$l14 = ($l2 + 48) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14)) !== 0))) { goto B440; }
namespace\__store24($l5 + 6392, 0, $l3, $l4);
namespace\f539(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l4 = (namespace\__loadI32($l5 + 6392));
$l3 = (namespace\__loadI64($l5 + 6400));
namespace\__storeI64($l14, (namespace\__loadI64($l5 + 6408)));
namespace\__storeI64($l11, $l3);
namespace\__storeI32((($l2 + 36) & 0xFFFFFFFF), 0);
namespace\__storeI32($l12, $l4);
B440:
namespace\__storeI32((((($l4 + $l28) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l9);
continue 1;
}
B123:
namespace\f48(690564346, 120);
namespace\__trap();
B122:
namespace\f48(690564346, 156);
namespace\__trap();
B121:
namespace\f48(690564346, 179);
namespace\__trap();
B120:
namespace\f48(690564346, 179);
namespace\__trap();
B119:
namespace\f48(690564346, 196);
namespace\__trap();
B118:
namespace\f48(690564346, 196);
namespace\__trap();
B117:
namespace\f48(690564346, 234);
namespace\__trap();
B116:
namespace\f48(690564346, 234);
namespace\__trap();
B115:
namespace\f48(690564346, 226);
namespace\__trap();
B114:
namespace\f48(690564346, 257);
namespace\__trap();
B113:
namespace\f48(690564346, 312);
namespace\__trap();
B112:
namespace\f48(690564346, 351);
namespace\__trap();
B111:
namespace\f48(690564346, 351);
namespace\__trap();
B110:
namespace\f48(690564346, 351);
namespace\__trap();
B59:
namespace\__storeI3216($l5 + 12, (namespace\__loadI3216U($l2 + 110)));
namespace\__storeI32($l5 + 8, (namespace\__loadI32($l2 + 106)));
namespace\__copy($__bloodpdfEngineM, ($l5 + 23) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 97);
if (((($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B511; }
namespace\f48(690564346, 105);
namespace\__trap();
B511:
if (($l4)) { goto B518; }
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B517;
B518:
namespace\__store24($l5 + 6392, 0, $l3, $l14);
namespace\f149(($l5 + 6392) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l2 = (namespace\__loadI32($l5 + 6392));
$l3 = (namespace\__loadI64($l5 + 6400));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l5 + 6408)), $l3, $l2);
$l2 = ($l2 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B517; }
F761::run($l2);
B517:
namespace\__storeI328($l2, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 104);
namespace\__storeI328($l2 + 105, 1);
namespace\__storeI32($l2 + 106, (namespace\__loadI32($l5 + 8)));
namespace\__storeI3216($l2 + 110, (namespace\__loadI3216U($l5 + 12)));
B33:
$__bloodpdfEngineG0 = ($l5 + 6416) & 0xFFFFFFFF;
}
}
