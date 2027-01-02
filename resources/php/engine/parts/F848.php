<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F848 {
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
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l5 = ($__bloodpdfEngineG0 - 6464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l3 === 0))) { goto B32; }
if (((($l2 & 255) === 0))) { goto B32; }
$l6 = (namespace\__loadI64($l0 + 2872));
$l2 = (namespace\__loadI32($l0 + 3448));
$l7 = $l2;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B32; }
$l8 = (namespace\__loadI32($l0 + 2864));
$l9 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64((($l9 + 600) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B32; }
$t8 = namespace\__loadI32($l9 + 592);
$l10 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l11 = ($l10 & 0xFFFFFFFF);
$l9 = ($t8 + ((($l11 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 106)) !== 10))) { goto B32; }
$l12 = (namespace\__loadI32($l9 + 92));
if ((($l12 === 4294967295))) { goto B59; }
$l3 = (namespace\__loadI64($l0 + 2848));
$l13 = $l12;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B59; }
$l14 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI328U((($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B59; }
if (($l4 & 1)) { goto B32; }
if ((((namespace\__loadI64($l0 + 2856)) === 0))) { goto B76; }
$l4 = 0;
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l2, 0);
goto B58;
B76:
namespace\__store24($l5 + 6440, 0, $l3, $l14);
namespace\f144(($l5 + 6440) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l14 = (namespace\__loadI32($l5 + 6440));
$l3 = (namespace\__loadI64($l5 + 6448));
$l15 = (namespace\__loadI64($l5 + 6456));
namespace\__store24($l0 + 2840, $l15, $l3, $l14);
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l2));
namespace\__storeI328($l2, 0);
if ((($l4 === 0))) { goto B32; }
$l4 = (int)(($l15 === 0));
goto B58;
B59:
$l3 = (namespace\__loadI64($l0 + 1592));
$l4 = (namespace\__loadI32($l1 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B122; }
$l16 = ($l0 + 1328) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l0 + 1584));
$l4 = ($l14 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 6436, (namespace\__loadI3216U($l4 + 2733)));
namespace\__storeI328($l5 + 6438, (namespace\__loadI328U($l4 + 2735)));
$l12 = (namespace\__loadI328U($l4 + 2732));
if ((($l12 === 0))) { goto B137; }
if ((($l12 === 1))) { goto B137; }
$l17 = (namespace\__loadF64($l4 + 2720));
if (((((int)(($l17 > (0.0)))) === 0))) { goto B137; }
$l9 = (namespace\__loadI32($l9 + 84));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B121; }
$l18 = (namespace\__loadI32($l4 + 2728));
$l4 = ($l14 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l4 + 2764));
$l20 = (namespace\__loadF64($l4 + 2752));
$t42 = F851::run($l17, $l12);
$t43 = F851::run($l20, $l19);
if (((($t42 >= 0x80000000 ? $t42 - 0x100000000 : $t42) <= ($t43 >= 0x80000000 ? $t43 - 0x100000000 : $t43)))) { goto B137; }
F554::run(($l5 + 3280) & 0xFFFFFFFF, $l14, $l3, $l9);
namespace\__storeI328($l5 + 6044, $l12);
namespace\__storeI32($l5 + 6040, $l18);
namespace\__storeF64($l5 + 6032, $l17);
namespace\__storeI3216($l5 + 6045, (namespace\__loadI3216U($l5 + 6436)));
namespace\__storeI328($l5 + 6047, (namespace\__loadI328U($l5 + 6438)));
$l12 = (F134::run($l16, ($l5 + 3280) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B120; }
$l8 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B179; }
namespace\__store24($l5 + 6440, 0, $l6, $l8);
F619::run(($l5 + 6440) & 0xFFFFFFFF, $l6, $l6, 1381128693);
$l8 = (namespace\__loadI32($l5 + 6440));
$l6 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l5 + 6456)), $l6, $l8);
B179:
$l4 = ($l8 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l4 + 600));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B119; }
$l9 = (namespace\__loadI32($l4 + 592));
if ((((namespace\__loadI64($l4 + 608)) !== 0))) { goto B205; }
namespace\__store24($l5 + 6440, 0, $l3, $l9);
namespace\f528(($l5 + 6440) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l9 = (namespace\__loadI32($l5 + 6440));
$l3 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l4 + 592, (namespace\__loadI64($l5 + 6456)), $l3, $l9);
B205:
namespace\__storeI32((($l9 + ((($l11 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84, $l12);
B137:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B118; }
$l21 = (($l2 * 920) & 0xFFFFFFFF);
$l2 = ($l8 + $l21) & 0xFFFFFFFF;
$t65 = namespace\__loadI64($l2 + 600);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B117; }
$t67 = namespace\__loadI32($l2 + 592);
$l18 = (($l11 * 112) & 0xFFFFFFFF);
$l2 = ($t67 + $l18) & 0xFFFFFFFF;
$t68 = namespace\__loadF64($l2);
$t69 = namespace\__loadF64($l1);
$l22 = $t68 - $t69;
$l23 = (namespace\__loadI64($l2 + 40));
$l24 = ($l5 + 2885) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l1 + 40));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l8 + $l21) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 1584));
$l26 = (namespace\__loadI64($l0 + 1592));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l25;
if ((($l15 === $l23))) { goto B32; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B116; }
$t76 = namespace\__loadI64($l12 + 600);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t76 ^ \PHP_INT_MIN)))) { goto B115; }
$l2 = ((namespace\__loadI32($l12 + 592)) + $l18) & 0xFFFFFFFF;
$t79 = namespace\__loadI64($l2 + 40);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B114; }
$l25 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$t81 = namespace\__loadI32($l2 + 32);
$l27 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 112);
$l9 = ($t81 + $l27) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 106)) !== 11))) { continue 1; }
$l2 = (namespace\__loadI32($l9 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B113; }
$l2 = ($l11 + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 3276, (namespace\__loadI3216U($l2 + 2765)));
namespace\__storeI328($l5 + 3278, (namespace\__loadI328U($l2 + 2767)));
$l17 = (namespace\__loadF64($l9));
$l28 = $l17 + (0.5);
$t89 = namespace\__loadF64($l9 + 16);
$l20 = ($l17 + $t89) + (-0.5);
$l29 = (namespace\__loadI32($l2 + 2760));
$l3 = 0;
$l30 = (namespace\__loadF64($l2 + 2752));
$l31 = (namespace\__loadI328U($l2 + 2764));
$l32 = (F851::run($l30, $l31));
$l8 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = namespace\__mul32((($l3 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l3))) { goto B301; }
$l4 = ((namespace\__loadI32($l1 + 32)) + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + 106) & 0xFFFFFFFF))) !== 11))) { goto B307; }
$t98 = namespace\__loadF64($l4);
$l17 = $l22 + $t98;
if (((((int)(($l17 < $l20))) === 0))) { goto B307; }
$t100 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
if (((((int)((($l17 + $t100) > $l28))) === 0))) { goto B307; }
$l4 = (namespace\__loadI32((($l4 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B112; }
$l4 = ($l11 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l5 + 3272, (namespace\__loadI3216U($l4 + 2733)));
namespace\__storeI328($l5 + 3274, (namespace\__loadI328U($l4 + 2735)));
$l14 = (namespace\__loadI32($l4 + 2728));
$l17 = (namespace\__loadF64($l4 + 2720));
$l4 = (namespace\__loadI328U($l4 + 2732));
$l19 = (F851::run($l17, $l4));
if (((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) > ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8)))) { goto B306; }
B307:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
B306:
break;
}
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
namespace\__storeI328($l5 + 3278, (namespace\__loadI328U($l5 + 3274)));
namespace\__storeI3216($l5 + 3276, (namespace\__loadI3216U($l5 + 3272)));
$l29 = $l14;
$l30 = $l17;
$l31 = $l4;
$l8 = $l19;
continue 1;
B301:
break;
}
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) <= ($l32 >= 0x80000000 ? $l32 - 0x100000000 : $l32)))) { continue 1; }
break;
}
$t114 = namespace\__loadI32($l9 + 84);
F554::run(($l5 + 120) & 0xFFFFFFFF, $l11, $l26, $t114);
namespace\__storeI3216($l24, (namespace\__loadI3216U($l5 + 3276)));
namespace\__storeI328($l24 + 2, (namespace\__loadI328U($l5 + 3278)));
namespace\__storeI328($l5 + 2884, $l31);
namespace\__storeI32($l5 + 2880, $l29);
namespace\__storeF64($l5 + 2872, $l30);
$l9 = (F134::run($l16, ($l5 + 120) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B111; }
$l8 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B380; }
namespace\__store24($l5 + 6440, 0, $l6, $l8);
F619::run(($l5 + 6440) & 0xFFFFFFFF, $l6, $l6, 1381128693);
$l8 = (namespace\__loadI32($l5 + 6440));
$l6 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l5 + 6456)), $l6, $l8);
B380:
$l2 = ($l8 + $l21) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l2 + 600));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B110; }
$l4 = (namespace\__loadI32($l2 + 592));
if ((((namespace\__loadI64($l2 + 608)) !== 0))) { goto B406; }
namespace\__store24($l5 + 6440, 0, $l3, $l4);
namespace\f528(($l5 + 6440) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l4 = (namespace\__loadI32($l5 + 6440));
$l3 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l2 + 592, (namespace\__loadI64($l5 + 6456)), $l3, $l4);
B406:
$l2 = ($l4 + $l18) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l2 + 40));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B109; }
$l4 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B432; }
namespace\__store24($l5 + 6440, 0, $l3, $l4);
namespace\f528(($l5 + 6440) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l4 = (namespace\__loadI32($l5 + 6440));
$l3 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l2 + 32, (namespace\__loadI64($l5 + 6456)), $l3, $l4);
B432:
namespace\__storeI32((($l4 + $l27) & 0xFFFFFFFF) + 84, $l9);
continue 1;
}
B122:
namespace\f48(690564346, 120);
namespace\__trap();
B121:
namespace\f48(690564346, 156);
namespace\__trap();
B120:
namespace\f48(690564346, 179);
namespace\__trap();
B119:
namespace\f48(690564346, 179);
namespace\__trap();
B118:
namespace\f48(690564346, 196);
namespace\__trap();
B117:
namespace\f48(690564346, 196);
namespace\__trap();
B116:
namespace\f48(690564346, 234);
namespace\__trap();
B115:
namespace\f48(690564346, 234);
namespace\__trap();
B114:
namespace\f48(690564346, 226);
namespace\__trap();
B113:
namespace\f48(690564346, 257);
namespace\__trap();
B112:
namespace\f48(690564346, 312);
namespace\__trap();
B111:
namespace\f48(690564346, 351);
namespace\__trap();
B110:
namespace\f48(690564346, 351);
namespace\__trap();
B109:
namespace\f48(690564346, 351);
namespace\__trap();
B58:
namespace\__storeI3216($l5 + 12, (namespace\__loadI3216U($l2 + 110)));
namespace\__storeI32($l5 + 8, (namespace\__loadI32($l2 + 106)));
namespace\__copy($__bloodpdfEngineM, ($l5 + 23) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 97);
if (((($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B502; }
namespace\f48(690564346, 105);
namespace\__trap();
B502:
if (($l4)) { goto B509; }
$l2 = ($l14 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B508;
B509:
namespace\__store24($l5 + 6440, 0, $l3, $l14);
namespace\f144(($l5 + 6440) & 0xFFFFFFFF, $l3, $l3, 1381128693);
$l2 = (namespace\__loadI32($l5 + 6440));
$l3 = (namespace\__loadI64($l5 + 6448));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l5 + 6456)), $l3, $l2);
$l2 = ($l2 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B508; }
F791::run($l2);
B508:
namespace\__storeI328($l2, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 104);
namespace\__storeI328($l2 + 105, 1);
namespace\__storeI32($l2 + 106, (namespace\__loadI32($l5 + 8)));
namespace\__storeI3216($l2 + 110, (namespace\__loadI3216U($l5 + 12)));
B32:
$__bloodpdfEngineG0 = ($l5 + 6464) & 0xFFFFFFFF;
}
}
