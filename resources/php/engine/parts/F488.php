<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F488 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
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
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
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
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0;
$l85 = 0.0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1744) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l0 + 3275)) !== 1))) { goto B88; }
if (((namespace\__loadI32($l0 + 3248)))) { goto B88; }
$l8 = (namespace\__loadI64($l0 + 2648));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l8 : $l6;
$l10 = ($l0 + 48) & 0xFFFFFFFF;
$l11 = ($l0 + 512) & 0xFFFFFFFF;
$l12 = ($l0 + 488) & 0xFFFFFFFF;
$l13 = ($l0 + 1616) & 0xFFFFFFFF;
$l14 = ($l0 + 2976) & 0xFFFFFFFF;
$l15 = ($l0 + 2952) & 0xFFFFFFFF;
$l16 = ($l0 + 2928) & 0xFFFFFFFF;
$l17 = ($l0 + 2904) & 0xFFFFFFFF;
$l18 = ($l0 + 2144) & 0xFFFFFFFF;
$l19 = ($l0 + 3264) & 0xFFFFFFFF;
$l20 = ($l0 + 632) & 0xFFFFFFFF;
$l21 = ($l0 + 568) & 0xFFFFFFFF;
$l22 = ($l0 + 2808) & 0xFFFFFFFF;
$l23 = ($l0 + 1304) & 0xFFFFFFFF;
$l24 = ($l0 + 2616) & 0xFFFFFFFF;
$l25 = ($l0 + 2040) & 0xFFFFFFFF;
$l26 = ($l0 + 1992) & 0xFFFFFFFF;
$l27 = ($l0 + 1896) & 0xFFFFFFFF;
$l28 = ($l0 + 2832) & 0xFFFFFFFF;
$l29 = ((($l7 + 317) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l30 = ((($l7 + 144) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l31 = ((($l7 + 105) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l32 = ((($l7 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l33 = ($l7 + 240) & 0xFFFFFFFF;
$l34 = ($l7 + 216) & 0xFFFFFFFF;
$l35 = ((($l7 + 144) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l36 = ((($l7 + 144) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l7 + 1688) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l38 = ((($l7 + 1656) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 1672) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ((($l7 + 1704) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l0 + 3192));
$l42 = ((($l7 + 352) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l43 = ($l7 + 1262) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l41 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B88; }
$t7 = namespace\__loadI64($l0 + 3200);
if ((((16777216 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B146; }
$l44 = (namespace\__loadI64($l0 + 2888));
$l45 = (int)(($l44 === 0));
if (($l45)) { goto B145; }
if (((((F101::run((namespace\__loadI32($l0 + 2880)))) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B144; }
B146:
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B142; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B166; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B166:
$l46 = ($l46 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$l47 = ($l46 + 592) & 0xFFFFFFFF;
$t22 = namespace\__loadI32($l47);
$l48 = ($l46 + 600) & 0xFFFFFFFF;
$t23 = namespace\__loadI64($l48);
$l46 = ($l46 + 608) & 0xFFFFFFFF;
$t24 = namespace\__loadI64($l46);
namespace\f154($t22, $t23, $t24);
namespace\__storeI64($l46, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l47, 0);
$t25 = namespace\__loadI64($l0 + 3192);
$l41 = (\is_int($v64 = $t25 + 1) ? $v64 : namespace\__add64($t25, 1));
if ((($l41 === 0))) { goto B143; }
goto B137;
B145:
$l6 = (namespace\__loadI64($l0 + 2840));
if (((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B144; }
$l8 = (namespace\__loadI64($l0 + 2848));
if (((($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B206; }
$t31 = namespace\__loadI6432U($l0 + 2832);
$l49 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l50 = $l8 << (1 & 63);
namespace\f78(($l7 + 80) & 0xFFFFFFFF, $t31, $l6, $l8, 168, (($l8 < 1)) ? $l49 : (((($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l49 : $l50), 0, 1164100693);
$l6 = (namespace\__loadI64($l7 + 80));
namespace\__storeI64($l0 + 2848, (namespace\__loadI64($l7 + 96)));
namespace\__storeI32($l0 + 2836, 0);
namespace\__storeI6432($l0 + 2832, $l6);
$l6 = (namespace\__loadI64($l0 + 2840));
B206:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B144; }
namespace\__storeI328((namespace\f281($l28, 168, 1895740777)), 0);
$t37 = namespace\__loadI64($l0 + 2840);
$l6 = (\is_int($v64 = $t37 + 1) ? $v64 : namespace\__add64($t37, 1));
namespace\__storeI64($l0 + 2840, $l6);
continue 1;
}
B144:
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B236; }
$t40 = namespace\__loadI32($l0 + 2640);
$l51 = ($l41 & 0xFFFFFFFF);
$l52 = (($l51 * 920) & 0xFFFFFFFF);
$l46 = ($t40 + $l52) & 0xFFFFFFFF;
$l53 = (namespace\__loadF64($l46 + 472));
$l54 = (namespace\__loadF64($l46 + 464));
$l8 = (namespace\__loadI64($l0 + 3008));
if ((($l8 === 0))) { goto B253; }
if (((namespace\__loadI328U((($l46 + 916) & 0xFFFFFFFF))))) { goto B253; }
$l6 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l55 = ($l51 + 1) & 0xFFFFFFFF;
$l47 = ((namespace\__mul32((($l8 & 0xFFFFFFFF)), 240)) + 4294967056) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B264; }
$t48 = namespace\__loadI64($l0 + 3008);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B249; }
$l56 = (namespace\__loadI32($l0 + 3000));
$l46 = ($l56 + $l47) & 0xFFFFFFFF;
$l48 = (namespace\__loadI32((($l46 + 224) & 0xFFFFFFFF)));
if ((($l48 > $l51))) { goto B272; }
if ((((namespace\__loadI32((($l46 + 228) & 0xFFFFFFFF))) > $l51))) { goto B272; }
$t55 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B250; }
$t58 = namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + $l52) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
$t59 = namespace\__loadF64((($l46 + 216) & 0xFFFFFFFF));
$l57 = (int)(($l48 === $l51));
$l58 = (namespace\__loadF64((((($l56 + (($l57) ? 168 : 208)) & 0xFFFFFFFF) + $l47) & 0xFFFFFFFF)));
$l59 = ($t58 - $t59) - $l58;
if (((((int)(($l59 >= (0.0)))) === 0))) { goto B287; }
if ((($l59 != (0.0)))) { goto B286; }
B287:
$l59 = 0.0;
B286:
$l8 = (\is_int($v64 = $l41 - $l48) ? $v64 : namespace\__sub64($l41, $l48));
if (((($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B251; }
$t64 = namespace\__loadI64((($l46 + 144) & 0xFFFFFFFF));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B306; }
$l8 = (namespace\__loadI64((((namespace\__loadI32((($l46 + 136) & 0xFFFFFFFF))) + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B305;
B306:
$l8 = 0;
if ((($l48 !== $l51))) { goto B305; }
$l8 = (namespace\__loadI64((($l46 + 176) & 0xFFFFFFFF)));
B305:
$t70 = namespace\__loadF64((($l46 + 104) & 0xFFFFFFFF));
$t71 = namespace\__loadF64((($l46 + 120) & 0xFFFFFFFF));
$t72 = namespace\__loadF64((($l46 + 160) & 0xFFFFFFFF));
$t73 = namespace\__loadF64((($l46 + 184) & 0xFFFFFFFF));
$t74 = namespace\__loadF64((($l46 + 192) & 0xFFFFFFFF));
$t75 = namespace\__loadI328U((($l46 + 232) & 0xFFFFFFFF));
$l48 = (namespace\__loadI328U((($l46 + 233) & 0xFFFFFFFF)));
$t77 = namespace\__loadF64((($l46 + 200) & 0xFFFFFFFF));
$t78 = namespace\__loadI328U((($l46 + 234) & 0xFFFFFFFF));
F791::run($l0, $l46, $t70, $t71, $t72, $l51, $l58, $l59, $l8, $t73, $t74, $t75, $l48, $l57 | $l48, $l48, $t77, $t78, 1, 0, 0.0, 0.0);
$l8 = (namespace\__loadI64($l0 + 3008));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B252; }
$l46 = (namespace\__loadI32($l0 + 3000));
if ((((namespace\__loadI64($l0 + 3016)) !== 0))) { goto B338; }
namespace\__store24($l7 + 680, 0, $l8, $l46);
F789::run(($l7 + 680) & 0xFFFFFFFF, $l8, $l8, 1045736429);
$l46 = (namespace\__loadI32($l7 + 680));
$l8 = (namespace\__loadI64($l7 + 688));
namespace\__store24($l0 + 3000, (namespace\__loadI64($l7 + 696)), $l8, $l46);
B338:
namespace\__storeI32((((($l46 + $l47) & 0xFFFFFFFF) + 228) & 0xFFFFFFFF), $l55);
B272:
$l47 = ($l47 + 4294967056) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
}
B264:
$l6 = (namespace\__loadI64($l0 + 2648));
B253:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B367; }
$l46 = (namespace\__loadI32($l0 + 2640));
F750::run(($l7 + 648) & 0xFFFFFFFF, ($l46 + $l52) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B373; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B373:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 592) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 600) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 608) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l7 + 640, $l49);
namespace\__storeI64($l7 + 632, $l8);
namespace\__storeI64($l7 + 624, $l6);
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B408; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B415; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B415:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 784) & 0xFFFFFFFF;
$l60 = (namespace\__loadI32($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 792) & 0xFFFFFFFF;
$l61 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 800) & 0xFFFFFFFF;
$l62 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
if ((($l61 === 0))) { goto B452; }
$l6 = $l61;
$l46 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B452; }
$t111 = namespace\__loadI64($l0 + 2112);
$l48 = (namespace\__loadI32($l46));
$l8 = $l48;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN)))) { goto B461; }
F1157::run(($l7 + 680) & 0xFFFFFFFF, $l27, $l8);
$t114 = namespace\__loadI3216U($l7 + 710);
F142::run(($l7 + 1248) & 0xFFFFFFFF, $l27, $t114);
$t115 = namespace\__loadI3216U($l7 + 1258);
F2326::run(($l7 + 64) & 0xFFFFFFFF, $l27, $t115);
$t116 = namespace\__loadI3216U($l7 + 1256);
$t117 = namespace\__loadF32($l7 + 1248);
$t118 = namespace\__loadF32($l7 + 688);
$t119 = namespace\__loadF64($l7 + 680);
$t120 = namespace\__loadF64($l7 + 64);
$t121 = namespace\__loadF64($l7 + 72);
$t122 = namespace\__loadI3216U($l7 + 1260);
$l56 = (F127::run($l3, $l27, $t116, ($l46 + 8) & 0xFFFFFFFF, $t117, $l43, $t118, $t119, $t120, $t121, $t122, 0, 0, 0));
$l49 = (namespace\__loadI64($l0 + 2112));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B461; }
$l50 = $l56;
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B461; }
F1157::run(($l7 + 680) & 0xFFFFFFFF, $l27, $l50);
$l49 = (($l8 >> 9) & 36028797018963967);
$l50 = (namespace\__loadI64($l0 + 1904));
if ((!(($l49 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B447; }
$l8 = $l8 & 511;
$l47 = (namespace\__loadI32($l0 + 1896));
$l63 = (namespace\__loadI32($l7 + 696));
if ((((namespace\__loadI64($l0 + 1912)) !== 0))) { goto B500; }
namespace\__store24($l7 + 1352, 0, $l50, $l47);
F107::run(($l7 + 1352) & 0xFFFFFFFF, $l50, $l50, 3830956009);
$l47 = (namespace\__loadI32($l7 + 1352));
$l50 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 1896, (namespace\__loadI64($l7 + 1368)), $l50, $l47);
B500:
$l47 = ($l47 + (namespace\__mul32((($l49 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l47 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B448; }
$l55 = (namespace\__loadI32($l47));
if ((((namespace\__loadI64($l47 + 16)) !== 0))) { goto B526; }
namespace\__store24($l7 + 1352, 0, $l49, $l55);
F108::run(($l7 + 1352) & 0xFFFFFFFF, $l49, $l49, 3830956009);
$l55 = (namespace\__loadI32($l7 + 1352));
$l49 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l47, (namespace\__loadI64($l7 + 1368)), $l49, $l55);
B526:
$l57 = ((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((((($l55 + $l57) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l63);
$l49 = (namespace\__loadI64($l47 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B449; }
$l55 = (namespace\__loadI32($l47));
$l63 = (namespace\__loadI3216U($l7 + 708));
if ((((namespace\__loadI64($l47 + 16)) !== 0))) { goto B555; }
namespace\__store24($l7 + 1352, 0, $l49, $l55);
F108::run(($l7 + 1352) & 0xFFFFFFFF, $l49, $l49, 3830956009);
$l55 = (namespace\__loadI32($l7 + 1352));
$l49 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l47, (namespace\__loadI64($l7 + 1368)), $l49, $l55);
B555:
namespace\__storeI3216((((($l55 + $l57) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF), $l63);
$l49 = (namespace\__loadI64($l47 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B450; }
$l55 = (namespace\__loadI32($l47));
$l63 = (namespace\__loadI32($l7 + 700));
if ((((namespace\__loadI64($l47 + 16)) !== 0))) { goto B583; }
namespace\__store24($l7 + 1352, 0, $l49, $l55);
F108::run(($l7 + 1352) & 0xFFFFFFFF, $l49, $l49, 3830956009);
$l55 = (namespace\__loadI32($l7 + 1352));
$l49 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l47, (namespace\__loadI64($l7 + 1368)), $l49, $l55);
B583:
namespace\__storeI32((((($l55 + $l57) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF), $l63);
$l49 = (namespace\__loadI64($l47 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B451; }
$l64 = (namespace\__loadF32($l7 + 692));
$l55 = (namespace\__loadI32($l47));
if ((((namespace\__loadI64($l47 + 16)) !== 0))) { goto B611; }
namespace\__store24($l7 + 1352, 0, $l49, $l55);
F108::run(($l7 + 1352) & 0xFFFFFFFF, $l49, $l49, 3830956009);
$l55 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l47, (namespace\__loadI64($l7 + 1368)), $l8, $l55);
B611:
namespace\__storeF32((((($l55 + $l57) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF), $l64);
$t171 = namespace\__loadI32($l0 + 1992);
$l8 = (namespace\__loadI64($l0 + 2000));
F1159::run(($l7 + 680) & 0xFFFFFFFF, (($l8 === 0)) ? 1299072 : $t171, $l8, $l56);
if ((((namespace\__loadI328U($l7 + 680)) !== 1))) { goto B636; }
$t175 = namespace\__loadI32($l7 + 684);
$t176 = namespace\__loadI3216U($l7 + 688);
F1892::run($l26, $l48, $t175, $t176);
goto B635;
B636:
F2332::run($l26, $l48);
B635:
$t177 = namespace\__loadI32($l0 + 2040);
$l8 = (namespace\__loadI64($l0 + 2048));
F1159::run(($l7 + 1352) & 0xFFFFFFFF, (($l8 === 0)) ? 1299072 : $t177, $l8, $l56);
if ((((namespace\__loadI328U($l7 + 1352)) !== 1))) { goto B651; }
$t181 = namespace\__loadI32($l7 + 1356);
$t182 = namespace\__loadI3216U($l7 + 1360);
F1892::run($l25, $l48, $t181, $t182);
goto B461;
B651:
F2332::run($l25, $l48);
B461:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 32) & 0xFFFFFFFF;
continue 1;
}
B452:
F1392::run($l60, $l61, $l62);
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B668; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B675; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B675:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 736) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 744) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 752) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l7 + 616, $l49);
namespace\__storeI64($l7 + 608, $l8);
namespace\__storeI64($l7 + 600, $l6);
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B710; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B717; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B717:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 760) & 0xFFFFFFFF;
$l65 = (namespace\__loadI32($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 768) & 0xFFFFFFFF;
$l66 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 776) & 0xFFFFFFFF;
$l67 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
$l48 = 0;
$l47 = 0;
$l61 = (namespace\__loadI64($l7 + 608));
$l55 = (int)(($l61 === 0));
if (($l55)) { goto B751; }
$t207 = namespace\__loadI32($l7 + 600);
$t208 = namespace\__loadI32($l0 + 2616);
$l6 = (namespace\__loadI64($l0 + 2624));
$l47 = (F463::run($t207, $l61, $l23, (($l6 === 0)) ? 1299072 : $t208, $l6, 0));
B751:
$l46 = (namespace\__loadI32($l0 + 3240));
if ((($l46 === 4294967295))) { goto B764; }
$t213 = namespace\__loadI64($l0 + 1568);
if ((!(($l46 ^ \PHP_INT_MIN) < ($t213 ^ \PHP_INT_MIN)))) { goto B764; }
$l48 = (F2013::run(((namespace\__loadI32($l0 + 1560)) + ((($l46 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF));
B764:
$l57 = 0;
if ((($l44 !== 0))) { goto B778; }
$l57 = 1;
$t218 = namespace\__loadI328U($l0 + 3277);
if ((($l47 | ($l48 | $t218)) & 1)) { goto B778; }
$t220 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t220 ^ \PHP_INT_MIN)))) { goto B777; }
$l63 = ((namespace\__loadI32($l0 + 2640)) + $l52) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l63 + 328));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l49))) { goto B793; }
$l50 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l47 = ((namespace\__loadI32($l63 + 320)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t226 = namespace\__loadI64((($l47 + 304) & 0xFFFFFFFF));
$l6 = (\is_int($v64 = $t226 + 1) ? $v64 : namespace\__add64($t226, 1));
$l46 = 456;
$l56 = ($l47 + 296) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l48 = ($l46 + 472) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B808; }
$l6 = $l50;
continue 2;
B808:
$l47 = ((namespace\__loadI32($l56)) + $l46) & 0xFFFFFFFF;
$l46 = $l48;
$l8 = (namespace\__loadI64($l47));
$t230 = namespace\__loadI64((($l47 + 4294967288) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t230) === 0))) { continue 1; }
goto B778;
}
break;
}
B793:
$l57 = 1;
$t232 = namespace\__loadI32($l7 + 624);
$l6 = (namespace\__loadI64($l7 + 632));
$l46 = (($l6 === 0)) ? 1299072 : $t232;
$t234 = namespace\__loadI32($l0 + 2616);
$l8 = (namespace\__loadI64($l0 + 2624));
if (((F463::run($l46, $l6, $l23, (($l8 === 0)) ? 1299072 : $t234, $l8, 0)) & 1)) { goto B778; }
$l57 = (F2333::run($l46, $l6, $l27, 0));
B778:
F517::run($l22, 0);
$t239 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t239 ^ \PHP_INT_MIN)))) { goto B843; }
$l68 = (namespace\__loadI64($l0 + 2624));
$l69 = (namespace\__loadI64($l0 + 2112));
$l46 = (namespace\__loadI32($l0 + 2640));
$l47 = ($l46 + $l52) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l47 + 916)))) { goto B852; }
if ((($l2 === 0))) { goto B859; }
$t247 = namespace\__loadI328U($l0 + 1888);
$l56 = ((int)(($l41 !== 0))) & $t247;
$l59 = (namespace\__loadF64($l47 + 816));
$l58 = (namespace\__loadF64($l47 + 808));
namespace\__zero24($l7 + 1624);
namespace\__storeI64($l7 + 1592, 0);
namespace\__storeI64($l7 + 1600, 0);
namespace\__storeI64($l7 + 1608, 0);
$l6 = $l2;
$l46 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B876; }
F110::run(($l7 + 1456) & 0xFFFFFFFF, $l46, $l27, $l24);
if ((($l56 === 0))) { goto B882; }
F760::run(($l7 + 1456) & 0xFFFFFFFF, $l27);
B882:
F615::run(($l7 + 1456) & 0xFFFFFFFF, $l58, $l59, $l27, $l24);
$l47 = (namespace\__loadI32($l7 + 1548));
if ((($l47 === 4294967295))) { goto B889; }
$t254 = namespace\__loadI64($l0 + 2624);
if ((!(($l47 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN)))) { goto B889; }
$l48 = ($l7 + 1592) & 0xFFFFFFFF;
if ((((namespace\__loadI32((((((namespace\__loadI32($l24)) + ((($l47 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF))) !== 2294967296))) { goto B888; }
B889:
$l48 = ($l7 + 1624) & 0xFFFFFFFF;
B888:
namespace\f474($l48, ($l7 + 1456) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B876:
$l49 = (namespace\__loadI64($l7 + 1632));
if ((($l49 === 0))) { goto B911; }
$l8 = (namespace\__loadI64($l7 + 640));
$l47 = (namespace\__loadI32($l7 + 624));
$l50 = (namespace\__loadI64($l7 + 632));
$l44 = (namespace\__loadI64($l7 + 1600));
namespace\f78(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 104, namespace\__add64(((\is_int($v64 = $l50 + $l49) ? $v64 : namespace\__add64($l50, $l49))), $l44), 0, 2727007945);
namespace\__storeI64($l7 + 1568, 0);
namespace\__storeI32($l7 + 1564, 0);
namespace\__storeI64($l7 + 1576, (namespace\__loadI64($l7 + 56)));
namespace\__storeI6432($l7 + 1560, (namespace\__loadI64($l7 + 40)));
$l62 = (namespace\__loadI64($l7 + 1640));
$l6 = $l49;
$l48 = (namespace\__loadI32($l7 + 1624));
$l46 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B937; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 680) & 0xFFFFFFFF, $l46, 104);
$t270 = namespace\f74(($l7 + 1560) & 0xFFFFFFFF, 104, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t270, ($l7 + 680) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B937:
$l6 = (namespace\__loadI64(0 + 1298840));
$l70 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l70 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l70 + 1) ? $v64 : namespace\__add64($l70, 1)))) | ($l6 & -4294967296));
namespace\f154($l48, ($l48) ? ((($l62 === 0)) ? $l49 : 0) : $l49, $l62);
namespace\__storeI6432(0 + 1298840, $l6);
$l6 = $l50;
$l46 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B958; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1352) & 0xFFFFFFFF, $l46, 104);
if ((($l8 !== 0))) { goto B964; }
F331::run(($l7 + 1352) & 0xFFFFFFFF);
B964:
$t274 = namespace\f74(($l7 + 1560) & 0xFFFFFFFF, 104, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t274, ($l7 + 1352) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B958:
$l6 = (namespace\__loadI64(0 + 1298840));
$l49 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l49 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1)))) | ($l6 & -4294967296));
namespace\f154($l47, ($l47) ? ((($l8 === 0)) ? $l50 : 0) : $l50, $l8);
namespace\__storeI6432(0 + 1298840, $l6);
$l8 = (namespace\__loadI64($l7 + 1608));
$l6 = $l44;
$l47 = (namespace\__loadI32($l7 + 1592));
$l46 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B988; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1248) & 0xFFFFFFFF, $l46, 104);
$t279 = namespace\f74(($l7 + 1560) & 0xFFFFFFFF, 104, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t279, ($l7 + 1248) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B988:
$l6 = (namespace\__loadI64(0 + 1298840));
$l49 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l49 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1)))) | ($l6 & -4294967296));
namespace\f154($l47, ($l47) ? ((($l8 === 0)) ? $l44 : 0) : $l44, $l8);
namespace\__storeI6432(0 + 1298840, $l6);
namespace\f154(0, 0, 0);
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1576)));
namespace\__storeI64($l7 + 632, (namespace\__loadI64($l7 + 1568)));
namespace\__storeI64($l7 + 624, (namespace\__loadI64($l7 + 1560)));
goto B859;
B911:
$t284 = namespace\__loadI32($l7 + 1624);
$t285 = namespace\__loadI64($l7 + 1640);
namespace\f154($t284, 0, $t285);
$l8 = (namespace\__loadI64($l7 + 1608));
$l49 = (namespace\__loadI64($l7 + 1600));
$l6 = $l49;
$l47 = (namespace\__loadI32($l7 + 1592));
$l46 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B1027; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 680) & 0xFFFFFFFF, $l46, 104);
$t290 = namespace\f74(($l7 + 624) & 0xFFFFFFFF, 104, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t290, ($l7 + 680) & 0xFFFFFFFF, 104);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B1027:
$l6 = (namespace\__loadI64(0 + 1298840));
$l50 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l50 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1)))) | ($l6 & -4294967296));
namespace\f154($l47, ($l47) ? ((($l8 === 0)) ? $l49 : 0) : $l49, $l8);
namespace\__storeI6432(0 + 1298840, $l6);
B859:
$t292 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN)))) { goto B851; }
$l46 = (namespace\__loadI32($l0 + 2640));
B852:
$l59 = (namespace\__loadF64((((($l46 + $l52) & 0xFFFFFFFF) + 808) & 0xFFFFFFFF)));
$t296 = namespace\f1588($l59);
$l58 = $l59 - $t296;
if (((((int)(((\abs($l58)) > (1.0E-5)))) === 0))) { goto B1056; }
$l59 = -$l58;
$l6 = 0;
$l46 = 0;
$l48 = (namespace\__loadI32($l7 + 628));
$l50 = (namespace\__loadI64($l7 + 640));
$l47 = (namespace\__loadI32($l7 + 624));
$l49 = (namespace\__loadI64($l7 + 632));
$l8 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 === $l6))) { goto B1073; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1055; }
if ((($l50 !== 0))) { goto B1080; }
namespace\__storeI64($l7 + 1368, 0);
namespace\__storeI64($l7 + 1360, $l8);
$l48 = 0;
namespace\__storeI32($l7 + 1356, 0);
namespace\__storeI32($l7 + 1352, $l47);
namespace\f539(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l50 = (namespace\__loadI64($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1360));
$l47 = (namespace\__loadI32($l7 + 1352));
B1080:
F615::run(($l47 + $l46) & 0xFFFFFFFF, $l59, 0.0, $l27, $l24);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B1073:
namespace\__storeI64($l7 + 640, $l50);
namespace\__storeI64($l7 + 632, $l8);
namespace\__storeI32($l7 + 624, $l47);
namespace\__storeI32($l7 + 628, $l48);
namespace\__storeF64($l7 + 648, (namespace\__loadF64($l7 + 648)) - $l58);
B1056:
if (((($l57 & 1) === 0))) { goto B141; }
$t310 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t310 ^ \PHP_INT_MIN)))) { goto B1111; }
$t312 = namespace\__loadI32($l0 + 2640);
$t313 = namespace\__loadI32($l0 + 3240);
$t314 = namespace\__loadI32($l0 + 3244);
$t315 = namespace\__loadI32($l0 + 2616);
$l6 = (namespace\__loadI64($l0 + 2624));
F2334::run($l22, ($t312 + $l52) & 0xFFFFFFFF, $l19, $t313, $t314, $l23, (($l6 === 0)) ? 1299072 : $t315, $l6);
F332::run($l22, ($l7 + 624) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 648) & 0xFFFFFFFF);
if (($l55)) { goto B1125; }
$t318 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t318 ^ \PHP_INT_MIN)))) { goto B1123; }
$t320 = namespace\__loadI32($l0 + 2640);
F2335::run($l22, ($t320 + $l52) & 0xFFFFFFFF, ($l7 + 600) & 0xFFFFFFFF, (($l66 === 0)) ? 1299072 : $l65, $l66, $l23, $l18, $l27, $l24, $l3, $l4, $l5);
if ((($l67 === 0))) { goto B1124; }
namespace\f85($l65);
goto B1124;
B1125:
if ((($l67 === 0))) { goto B1138; }
namespace\f85($l65);
B1138:
$t323 = namespace\__loadI32($l7 + 600);
$t324 = namespace\__loadI64($l7 + 616);
namespace\f154($t323, 0, $t324);
B1124:
$t325 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t325 ^ \PHP_INT_MIN)))) { goto B1147; }
F1409::run($l22);
F2336::run($l0, $l4, $l5);
$l56 = (namespace\__loadI32($l0 + 2812));
$l47 = (namespace\__loadI32($l0 + 2808));
$l6 = 0;
namespace\__storeI64($l22, 0);
$l8 = (namespace\__loadI64($l0 + 2816));
namespace\__storeI64($l22 + 8, 0);
$l61 = (namespace\__loadI64($l0 + 2824));
namespace\__storeI64($l22 + 16, 0);
$l48 = ($l47 + 4294966672) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l0 + 3200));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l46 = ($l48 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B1173; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 624) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 25))) { continue 1; }
break;
}
$l50 = (namespace\__loadI64($l46 + 144));
$t336 = namespace\__loadI64($l46 + 136);
$t337 = namespace\__loadI64($l46 + 160);
$t338 = namespace\__loadI64($l46 + 184);
$t339 = namespace\__loadI64($l46 + 208);
$l50 = namespace\__add64($l49, (namespace\__add64((namespace\__add64((namespace\__add64(((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t336), ($t337 << (1 & 63)))), ($t338 << (3 & 63)))), ($t339 << (2 & 63)))));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1172; }
namespace\f45(947870388, 410);
namespace\__trap();
B1173:
namespace\__zero24($l29);
$l6 = (namespace\__loadI64($l0 + 2840));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1171; }
$l46 = (namespace\__loadI32($l0 + 2832));
if ((((namespace\__loadI64($l0 + 2848)) !== 0))) { goto B1206; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F516::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2832, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B1206:
$l46 = ($l46 + ((($l51 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 1))) { goto B1225; }
F2337::run($l46);
B1225:
namespace\__storeI328($l46, 1);
namespace\__storeI64($l46 + 1, (namespace\__loadI64($l7 + 317)));
namespace\__storeI64($l46 + 9, (namespace\__loadI64($l7 + 325)));
namespace\__storeI64($l46 + 17, (namespace\__loadI64($l7 + 333)));
namespace\__storeI64($l46 + 24, (namespace\__loadI64($l7 + 340)));
namespace\__fill($__bloodpdfEngineM, ($l46 + 32) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l46 + 104, 0);
namespace\__storeI64($l46 + 96, $l61);
namespace\__storeI64($l46 + 88, $l8);
namespace\__storeI32($l46 + 84, $l56);
namespace\__storeI32($l46 + 80, $l47);
namespace\__storeI64($l46 + 112, 0);
namespace\__storeI64($l46 + 120, 0);
namespace\__storeI3216($l46 + 164, 0);
namespace\__storeI328($l46 + 160, 0);
namespace\__storeI64($l46 + 152, 1);
namespace\__storeI64($l46 + 144, 0);
namespace\__storeF64($l46 + 136, $l53);
namespace\__storeF64($l46 + 128, $l54);
goto B140;
B1172:
namespace\__storeI64($l0 + 3200, $l50);
$l49 = $l50;
continue 1;
B1171:
break;
}
namespace\f48(947870388, 435);
namespace\__trap();
B1147:
namespace\f48(947870388, 387);
namespace\__trap();
B1123:
namespace\f48(947870388, 369);
namespace\__trap();
B1111:
namespace\f48(947870388, 332);
namespace\__trap();
B1055:
namespace\f48(947870388, 310);
namespace\__trap();
B851:
namespace\f48(947870388, 291);
namespace\__trap();
B843:
namespace\f48(947870388, 253);
namespace\__trap();
B777:
namespace\f48(947870388, 216);
namespace\__trap();
B710:
namespace\f48(947870388, 165);
namespace\__trap();
B668:
namespace\f48(947870388, 158);
namespace\__trap();
B451:
namespace\f48(1915478004, 57);
namespace\__trap();
B450:
namespace\f48(1915478004, 47);
namespace\__trap();
B449:
namespace\f48(1915478004, 37);
namespace\__trap();
B448:
namespace\f48(1915478004, 27);
namespace\__trap();
B447:
namespace\f48(1915478004, 27);
namespace\__trap();
B408:
namespace\f48(947870388, 139);
namespace\__trap();
B367:
namespace\f48(947870388, 121);
namespace\__trap();
B252:
namespace\f48(522868214, 182);
namespace\__trap();
B251:
namespace\f45(522868214, 87);
namespace\__trap();
B250:
namespace\f48(522868214, 70);
namespace\__trap();
B249:
namespace\f48(522868214, 33);
namespace\__trap();
B236:
namespace\f48(947870388, 103);
namespace\__trap();
B143:
namespace\f45(947870388, 58);
namespace\__trap();
B142:
namespace\f48(947870388, 48);
namespace\__trap();
B141:
if (($l45)) { goto B1338; }
$l6 = (namespace\__loadI64($l0 + 2888));
if (((((int)(($l6 === 0))) === 0))) { goto B1337; }
goto B1336;
B1338:
F527::run($l0, $l3);
goto B1336;
B1337:
$l46 = (namespace\__loadI32($l0 + 2880));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B1352; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F752::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B1352:
namespace\__storeI32($l0 + 656, (F70::run($l3)));
$l71 = (F100::run(($l46 + 280) & 0xFFFFFFFF));
namespace\__storeI328($l46 + 273, 0);
namespace\__storeI32($l46 + 264, $l71);
$t366 = namespace\__loadI328U($l0 + 272);
$t367 = namespace\__loadI328U($l46 + 864);
namespace\__storeI328($l46 + 272, ($t366 | $t367) & 1);
if ((((namespace\__loadI64($l46 + 56)) === 0))) { goto B1380; }
namespace\__storeI64($l46 + 56, 0);
B1380:
namespace\__storeI64($l46 + 8, 0);
namespace\__storeI64($l46, 4607182418800017408);
namespace\__storeI64($l46 + 16, 0);
namespace\__storeI64($l46 + 32, 0);
namespace\__storeI64($l46 + 24, 4607182418800017408);
namespace\__storeI64($l46 + 40, 0);
if ((((namespace\__loadI64($l46 + 248)) === 0))) { goto B1392; }
namespace\__storeI64($l46 + 248, 0);
B1392:
F448::run($l21);
namespace\__fill($__bloodpdfEngineM, $l21, 0, 59);
if ((((namespace\__loadI64($l0 + 640)) === 0))) { goto B1335; }
namespace\__storeI64($l0 + 640, 0);
goto B1335;
B1336:
$l71 = 0;
B1335:
$t374 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t374 ^ \PHP_INT_MIN)))) { goto B1410; }
$t376 = namespace\__loadI32($l0 + 2640);
$t377 = namespace\__loadI32($l0 + 3240);
$t378 = namespace\__loadI32($l0 + 3244);
$t379 = namespace\__loadI32($l0 + 2616);
$l6 = (namespace\__loadI64($l0 + 2624));
F2334::run($l22, ($t376 + $l52) & 0xFFFFFFFF, $l19, $t377, $t378, $l23, (($l6 === 0)) ? 1299072 : $t379, $l6);
$t381 = namespace\__loadI32($l7 + 624);
$l72 = (namespace\__loadI64($l7 + 632));
$l46 = (($l72 === 0)) ? 1299072 : $t381;
$t383 = namespace\__loadI32($l0 + 2616);
$l6 = (namespace\__loadI64($l0 + 2624));
if (((F1701::run($l46, $l72, $l23, (($l6 === 0)) ? 1299072 : $t383, $l6, 0)) & 1)) { goto B1409; }
namespace\__storeI64($l42, 0);
namespace\__storeI64($l42 + 8, 0);
namespace\__storeI32($l42 + 16, 0);
namespace\__storeI64($l7 + 352, 0);
namespace\__storeI64($l7 + 360, 0);
namespace\__storeI64($l7 + 368, 0);
namespace\__storeI64($l7 + 376, -4436860832214679552);
$t387 = namespace\__loadI32($l0 + 2616);
$l6 = (namespace\__loadI64($l0 + 2624));
$l46 = (F1702::run($l46, $l72, $l23, (($l6 === 0)) ? 1299072 : $t387, $l6, $l27, $l3, ($l7 + 352) & 0xFFFFFFFF, 0));
$t390 = namespace\__loadI32($l7 + 352);
$t391 = namespace\__loadI64($l7 + 368);
F1703::run($t390, $t391);
if (($l46 & 1)) { goto B1409; }
$l73 = (\is_int($v64 = $l72 + -1) ? $v64 : namespace\__add64($l72, -1));
$l50 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l50 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B1453; }
$l74 = (namespace\__loadI64($l7 + 632));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B1457; }
$l75 = (namespace\__loadI32($l7 + 624));
$l48 = ($l50 & 0xFFFFFFFF);
$l76 = (($l48 * 104) & 0xFFFFFFFF);
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
if (((((F2338::run($l46, $l23)) & 1) === 0))) { goto B1456; }
$l8 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l49 = (\is_int($v64 = $l74 + -1) ? $v64 : namespace\__add64($l74, -1));
$l56 = ($l46 + 206) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64($l46 + 8));
$l62 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l47 = $l56;
$l6 = $l8;
$l44 = $l62;
if ((($l44 !== $l73))) { goto B1481; }
$l44 = $l73;
$l62 = $l72;
goto B1452;
B1481:
if ((($l44 === $l49))) { goto B1476; }
$l58 = (namespace\__loadF64((($l75 + ((($l48 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
$l62 = (\is_int($v64 = $l44 + 1) ? $v64 : namespace\__add64($l44, 1));
$l48 = ($l62 & 0xFFFFFFFF);
$l46 = ($l75 + ((($l48 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l57 = ($l46 + 102) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l57)) !== 10))) { goto B1495; }
if ((((namespace\__loadI32($l46 + 92)) !== 4294967295))) { goto B1495; }
if (((namespace\__loadI3216U($l46 + 100)))) { goto B1495; }
$t409 = namespace\__loadI32($l46 + 84);
$l60 = ($l75 + (namespace\__mul32((($l44 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t410 = namespace\__loadI32($l60 + 84);
if ((($t409 !== $t410))) { goto B1495; }
$l8 = (namespace\__loadI64($l46 + 40));
$t413 = namespace\__loadI64($l60 + 40);
if ((($l8 !== $t413))) { goto B1495; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l56 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B1494; }
$l55 = ((namespace\__loadI32($l46 + 32)) + $l56) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l55 + 18) & 0xFFFFFFFF))) !== 11))) { goto B1495; }
if ((((namespace\__loadI64((($l55 + 4294967252) & 0xFFFFFFFF))) !== 0))) { goto B1495; }
if ((((namespace\__loadI32((($l55 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B1495; }
$l63 = ((namespace\__loadI32($l60 + 32)) + $l56) & 0xFFFFFFFF;
$l56 = ($l56 + 104) & 0xFFFFFFFF;
$t424 = namespace\__loadI32($l55);
$t425 = namespace\__loadI32($l63);
if ((($t424 === $t425))) { continue 1; }
break;
}
B1495:
if (((((F2338::run($l46, $l23)) & 1) === 0))) { goto B1493; }
B1494:
$l58 = $l59 + $l58;
$l8 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l56 = ($l47 + 104) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64($l46 + 8));
if ((($l59 >= ($l58 + (-0.01))))) { continue 1; }
B1493:
break;
}
if ((((namespace\__loadI328U($l57)) !== 10))) { goto B1452; }
$l8 = ((($l6 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN))) ? $l72 : $l6;
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN))) ? $l74 : $l6;
$l49 = ((($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l62))) { goto B1571; }
if ((($l6 === $l62))) { goto B1570; }
if (((((((namespace\__loadI328U($l47)) + 4294967289) & 0xFFFFFFFF) & 255) <= 3))) { goto B1569; }
$l49 = $l62;
B1571:
F2339::run($l0, ($l7 + 624) & 0xFFFFFFFF, $l50, $l49, $l54, $l53, $l3, $l4, $l5, ($l7 + 648) & 0xFFFFFFFF);
$l50 = $l49;
continue 2;
B1570:
namespace\f48(947870388, 632);
namespace\__trap();
B1569:
$l47 = ($l47 + 104) & 0xFFFFFFFF;
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : namespace\__add64($l62, 1));
continue 1;
}
B1476:
namespace\f48(947870388, 569);
namespace\__trap();
B1457:
namespace\f48(947870388, 538);
namespace\__trap();
B1456:
$l55 = (namespace\__loadI328U((($l46 + 102) & 0xFFFFFFFF)));
$t438 = $l55;
if ($t438 === 0) { goto B1606; } elseif ($t438 === 1) { goto B1602; } elseif ($t438 === 2) { goto B1602; } elseif ($t438 === 3) { goto B1606; } elseif ($t438 === 4) { goto B1602; } elseif ($t438 === 5) { goto B1602; } elseif ($t438 === 6) { goto B1602; } elseif ($t438 === 7) { goto B1605; } elseif ($t438 === 8) { goto B1605; } elseif ($t438 === 9) { goto B1605; } elseif ($t438 === 10) { goto B1605; } else { goto B1602; }
B1606:
$t439 = namespace\__loadI32((($l46 + 92) & 0xFFFFFFFF));
$t440 = namespace\__loadI32($l0 + 2616);
$l8 = (namespace\__loadI64($l0 + 2624));
$l57 = (($l8 === 0)) ? 1299072 : $t440;
if (((F1979::run($t439, $l57, $l8)) & 1)) { goto B1602; }
$t444 = namespace\__loadI64($l0 + 1568);
$l47 = (namespace\__loadI32($l46 + 84));
if ((!(($l47 ^ \PHP_INT_MIN) < ($t444 ^ \PHP_INT_MIN)))) { goto B1604; }
$l47 = ((namespace\__loadI32($l0 + 1560)) + ((($l47 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2340::run($l47)) & 1) === 0))) { goto B1602; }
if (((namespace\__loadI328U((($l47 + 3027) & 0xFFFFFFFF))))) { goto B1602; }
if ((((namespace\__loadF64($l47 + 2696)) > (0.0)))) { goto B1602; }
if ((((namespace\__loadF64($l47 + 2712)) > (0.0)))) { goto B1602; }
if ((((namespace\__loadF64($l47 + 2728)) > (0.0)))) { goto B1602; }
if ((((namespace\__loadF64($l47 + 2744)) > (0.0)))) { goto B1602; }
if (((F153::run($l47)) & 1)) { goto B1602; }
$l56 = ($l46 + 40) & 0xFFFFFFFF;
$t462 = namespace\__loadI64($l56);
$l6 = (\is_int($v64 = $t462 + 1) ? $v64 : namespace\__add64($t462, 1));
$l48 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B1601; }
$l47 = ((namespace\__loadI32((($l46 + 32) & 0xFFFFFFFF))) + $l48) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l47)) !== 3))) { goto B1657; }
if ((((namespace\__loadI64((($l47 + 4294967234) & 0xFFFFFFFF))) !== 0))) { goto B1657; }
$t469 = namespace\__loadI32((($l47 + 4294967278) & 0xFFFFFFFF));
$t470 = namespace\__loadI32($l0 + 1608);
if ((($t469 !== $t470))) { goto B1657; }
$l48 = ($l48 + 104) & 0xFFFFFFFF;
if (((((F1979::run((namespace\__loadI32((($l47 + 4294967286) & 0xFFFFFFFF))), $l57, $l8)) & 1) === 0))) { continue 1; }
B1657:
break;
}
if ((((($l55 + 4294967289) & 0xFFFFFFFF) > 3))) { goto B1602; }
B1605:
$l49 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l8 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l49;
if ((($l72 !== $l6))) { goto B1686; }
$l6 = $l72;
goto B1683;
B1686:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B1603; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((((((namespace\__loadI328U((($l46 + 206) & 0xFFFFFFFF))) + 4294967289) & 0xFFFFFFFF) & 255) <= 3))) { goto B1696; }
$l6 = $l8;
goto B1683;
B1696:
$l49 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
if (((((F2338::run($l46, $l23)) & 1) === 0))) { continue 1; }
break;
}
B1683:
F2339::run($l0, ($l7 + 624) & 0xFFFFFFFF, $l50, $l6, $l54, $l53, $l3, $l4, $l5, ($l7 + 648) & 0xFFFFFFFF);
$l50 = $l6;
continue 1;
B1604:
namespace\f48(197464832, 19);
namespace\__trap();
B1603:
namespace\f48(947870388, 760);
namespace\__trap();
B1602:
F691::run(($l7 + 680) & 0xFFFFFFFF, 0, 0);
if (((((int)(((namespace\__loadI64($l7 + 640)) === 0))) === 0))) { goto B1722; }
namespace\__store24($l7 + 1352, 0, $l74, $l75);
namespace\f539(($l7 + 1352) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 628, 0);
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l7 + 632, (namespace\__loadI64($l7 + 1360)));
$l75 = (namespace\__loadI32($l7 + 1352));
namespace\__storeI32($l7 + 624, $l75);
B1722:
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 496) & 0xFFFFFFFF, $l46, 104);
namespace\__copy($__bloodpdfEngineM, $l46, ($l7 + 680) & 0xFFFFFFFF, 104);
F751::run($l22, ($l7 + 496) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 648) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l0 + 2816)) ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B1600; }
F2336::run($l0, $l4, $l5);
F2329::run($l0, $l54, $l53);
goto B1600;
B1601:
if ((((namespace\__loadI64($l0 + 2816)) === 0))) { goto B1751; }
F2329::run($l0, $l54, $l53);
B1751:
F2328::run($l0, $l46, $l54, $l53, $l3, ($l7 + 648) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l56));
$l6 = 0;
$l47 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B1762; }
$t493 = namespace\__loadI64($l56);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t493 ^ \PHP_INT_MIN)))) { goto B1599; }
$t495 = namespace\__loadI32((($l46 + 32) & 0xFFFFFFFF));
F2328::run($l0, ($t495 + $l47) & 0xFFFFFFFF, $l54, $l53, $l3, ($l7 + 648) & 0xFFFFFFFF);
$l47 = ($l47 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B1762:
if ((((namespace\__loadI64($l7 + 640)) !== 0))) { goto B1777; }
namespace\__store24($l7 + 1352, 0, $l74, $l75);
namespace\f539(($l7 + 1352) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 628, 0);
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l7 + 632, (namespace\__loadI64($l7 + 1360)));
$l75 = (namespace\__loadI32($l7 + 1352));
namespace\__storeI32($l7 + 624, $l75);
B1777:
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
$l47 = ($l46 + 32) & 0xFFFFFFFF;
$t501 = namespace\__loadI32($l47);
$l48 = ($l46 + 40) & 0xFFFFFFFF;
$t502 = namespace\__loadI64($l48);
$l46 = ($l46 + 48) & 0xFFFFFFFF;
$t503 = namespace\__loadI64($l46);
namespace\f154($t501, $t502, $t503);
namespace\__storeI64($l46, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l47, 0);
B1600:
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
B1599:
namespace\f48(947870388, 726);
namespace\__trap();
B1453:
$t504 = namespace\__loadI32($l7 + 624);
$t505 = namespace\__loadI64($l7 + 632);
$t506 = namespace\__loadI64($l7 + 640);
namespace\f154($t504, $t505, $t506);
$l61 = (namespace\__loadI64($l7 + 608));
goto B1408;
B1452:
if ((((namespace\__loadI64($l0 + 2816)) === 0))) { goto B1821; }
F2329::run($l0, $l54, $l53);
B1821:
$l77 = ((($l74 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l50 : $l74;
$l70 = ((($l50 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l50;
$l61 = 0;
$l8 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== $l70))) { goto B1833; }
$l78 = (\is_int($v64 = $l70 - $l50) ? $v64 : namespace\__sub64($l70, $l50));
$l79 = (\is_int($v64 = $l77 - $l50) ? $v64 : namespace\__sub64($l77, $l50));
$l48 = ((($l75 + $l76) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 !== $l61))) { goto B1844; }
$l6 = $l50;
goto B1841;
B1844:
$l80 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l47 = namespace\__mul32((($l49 & 0xFFFFFFFF)), 104);
$l6 = $l78;
$l8 = $l79;
$l46 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B1857; }
$l49 = $l80;
continue 2;
B1857:
if ((($l8 === 0))) { goto B1840; }
$t514 = namespace\__loadI64((($l46 + 8) & 0xFFFFFFFF));
if ((!(($l49 ^ \PHP_INT_MIN) < ($t514 ^ \PHP_INT_MIN)))) { goto B1865; }
$t516 = namespace\__loadI32($l46);
F2328::run($l0, ($t516 + $l47) & 0xFFFFFFFF, $l54, $l53, $l3, ($l7 + 648) & 0xFFFFFFFF);
B1865:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1841:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l70))) { goto B1883; }
if ((($l6 === $l77))) { goto B1886; }
$l8 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__fill($__bloodpdfEngineM, ($l7 + 1352) & 0xFFFFFFFF, 0, 37);
namespace\__fill($__bloodpdfEngineM, ($l7 + 1248) & 0xFFFFFFFF, 0, 37);
$l55 = ($l75 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l55 + 40) & 0xFFFFFFFF)));
$l47 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B1882; }
$l46 = ((namespace\__loadI32((($l55 + 32) & 0xFFFFFFFF))) + $l47) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64((($l46 + 4294967228) & 0xFFFFFFFF)));
if ((($l59 <= (0.0)))) { goto B1900; }
$l81 = (namespace\__loadF64((($l46 + 4294967236) & 0xFFFFFFFF)));
if ((($l81 <= (0.0)))) { goto B1900; }
$t526 = namespace\__loadI64($l0 + 1568);
$l48 = (namespace\__loadI32($l46));
if ((!(($l48 ^ \PHP_INT_MIN) < ($t526 ^ \PHP_INT_MIN)))) { goto B1911; }
$l82 = (namespace\__loadF64((($l46 + 4294967220) & 0xFFFFFFFF)));
$l58 = (namespace\__loadF64((($l46 + 4294967212) & 0xFFFFFFFF)));
$l46 = ((namespace\__loadI32($l0 + 1560)) + ((($l48 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1851::run(($l7 + 1704) & 0xFFFFFFFF, ($l46 + 2696) & 0xFFFFFFFF);
F1851::run(($l7 + 1688) & 0xFFFFFFFF, ($l46 + 2712) & 0xFFFFFFFF);
F1851::run(($l7 + 1672) & 0xFFFFFFFF, ($l46 + 2728) & 0xFFFFFFFF);
F1851::run(($l7 + 1656) & 0xFFFFFFFF, ($l46 + 2744) & 0xFFFFFFFF);
$l56 = 0;
$l48 = 0;
$l83 = (namespace\__loadF64($l7 + 1704));
$l84 = (int)(($l83 > (0.0)));
if ((($l84 === 0))) { goto B1929; }
$l48 = 0;
if (((((namespace\__loadI328U($l7 + 1716)) & 255) !== 2))) { goto B1929; }
$l48 = (int)(((namespace\__loadI328U($l7 + 1715)) !== 0));
B1929:
$l85 = (namespace\__loadF64($l7 + 1672));
$l86 = (int)(($l85 > (0.0)));
if ((($l86 === 0))) { goto B1942; }
if (((((namespace\__loadI328U($l7 + 1684)) & 255) !== 2))) { goto B1942; }
$l56 = (int)(((namespace\__loadI328U($l7 + 1683)) !== 0));
B1942:
$l57 = 0;
$l46 = 0;
$l87 = (namespace\__loadF64($l7 + 1656));
$l63 = (int)(($l87 > (0.0)));
if ((($l63 === 0))) { goto B1956; }
$l46 = 0;
if (((((namespace\__loadI328U($l7 + 1668)) & 255) !== 2))) { goto B1956; }
$l46 = (int)(((namespace\__loadI328U($l7 + 1667)) !== 0));
B1956:
$l88 = (namespace\__loadF64($l7 + 1688));
$l60 = (int)(($l88 > (0.0)));
if ((($l60 === 0))) { goto B1969; }
if (((((namespace\__loadI328U($l7 + 1700)) & 255) !== 2))) { goto B1969; }
$l57 = (int)(((namespace\__loadI328U($l7 + 1699)) !== 0));
B1969:
if ((($l48 | $l56) | $l46)) { goto B1981; }
if ((($l57 === 0))) { goto B1900; }
B1981:
$l59 = $l58 + $l59;
$l89 = $l58 + ($l87 * (-0.5));
$l58 = (namespace\f1588(($l63) ? $l89 : $l58));
if ((($l60 === 0))) { goto B1992; }
$t556 = namespace\f1588($l59 + ($l88 * (-0.5)));
$l90 = $l88 + $t556;
goto B1991;
B1992:
$l90 = (namespace\f1588($l59));
B1991:
if ((($l48 === 0))) { goto B2002; }
$t559 = namespace\f1588($l82 + ($l83 * (-0.5)));
F2109::run($l0, ($l7 + 1352) & 0xFFFFFFFF, $l58, $t559, $l90, $l83, $l40, $l53);
B2002:
if ((($l56 === 0))) { goto B2008; }
$t561 = namespace\f1588(($l82 + $l81) + ($l85 * (-0.5)));
F2109::run($l0, ($l7 + 1248) & 0xFFFFFFFF, $l58, $t561, $l90, $l85, $l39, $l53);
B2008:
if (((($l46 | $l57) !== 1))) { goto B1900; }
$l81 = $l82 + $l81;
$l58 = (namespace\f1588(($l84) ? ($l82 + ($l83 * (-0.5))) : $l82));
if ((($l86 === 0))) { goto B2020; }
$t565 = namespace\f1588($l81 + ($l85 * (-0.5)));
$l82 = $l85 + $t565;
goto B2019;
B2020:
$l82 = (namespace\f1588($l81));
B2019:
$l82 = $l82 - $l58;
if (((((int)(($l82 > (0.0)))) === 0))) { goto B1900; }
if ((($l46 === 0))) { goto B2033; }
namespace\__storeF64($l7 + 1616, $l82);
namespace\__storeF64($l7 + 1608, $l87);
namespace\__storeF64($l7 + 1600, $l58);
namespace\__storeF64($l7 + 1592, (namespace\f1588($l89)));
F2107::run($l0, ($l7 + 1592) & 0xFFFFFFFF, $l38, $l53);
B2033:
if ((($l57 === 0))) { goto B1900; }
namespace\__storeF64($l7 + 1584, $l82);
namespace\__storeF64($l7 + 1576, $l88);
namespace\__storeF64($l7 + 1568, $l58);
namespace\__storeF64($l7 + 1560, (namespace\f1588($l59 + ($l88 * (-0.5)))));
F2107::run($l0, ($l7 + 1560) & 0xFFFFFFFF, $l37, $l53);
goto B1900;
B1911:
namespace\f48(2043122376, 177);
namespace\__trap();
B1900:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l47 = ($l47 + 104) & 0xFFFFFFFF;
continue 1;
}
B1886:
namespace\f48(2043122376, 142);
namespace\__trap();
B1883:
$l47 = ($l76 + 32) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7 + 640));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l44 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2068; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B2067; }
if ((($l6 !== 0))) { goto B2075; }
namespace\__store24($l7 + 1352, 0, $l74, $l75);
namespace\f539(($l7 + 1352) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 628, 0);
$l6 = (namespace\__loadI64($l7 + 1368));
$l74 = (namespace\__loadI64($l7 + 1360));
$l75 = (namespace\__loadI32($l7 + 1352));
B2075:
$l46 = ($l75 + $l47) & 0xFFFFFFFF;
$t579 = namespace\__loadI32($l46);
$t580 = namespace\__loadI64($l46 + 8);
$t581 = namespace\__loadI64($l46 + 16);
namespace\f154($t579, $t580, $t581);
namespace\__zero24($l46);
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l47 = ($l47 + 104) & 0xFFFFFFFF;
continue 1;
}
B2068:
namespace\__storeI64($l7 + 640, $l6);
namespace\__storeI64($l7 + 632, $l74);
namespace\__storeI32($l7 + 624, $l75);
$l50 = $l62;
continue 3;
B2067:
namespace\f48(947870388, 673);
namespace\__trap();
B1882:
F2110::run($l0, ($l7 + 1352) & 0xFFFFFFFF, $l53);
F2110::run($l0, ($l7 + 1248) & 0xFFFFFFFF, $l53);
$l6 = $l8;
continue 1;
}
B1840:
namespace\f48(2043122376, 116);
namespace\__trap();
B1833:
if ((($l8 === $l77))) { goto B2125; }
$t583 = namespace\__loadI64($l0 + 1568);
$l56 = ($l75 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l46 = (namespace\__loadI32($l56 + 84));
if ((!(($l46 ^ \PHP_INT_MIN) < ($t583 ^ \PHP_INT_MIN)))) { goto B2124; }
$l6 = (namespace\__loadI64($l56 + 40));
$l47 = (int)((($l61 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$l46 = ((namespace\__loadI32($l0 + 1560)) + ((($l46 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l46 + 3027) & 0xFFFFFFFF))) === 0))) { goto B2137; }
F1547::run(($l7 + 1624) & 0xFFFFFFFF, $l56);
F2107::run($l0, ($l7 + 1624) & 0xFFFFFFFF, ($l46 + 3024) & 0xFFFFFFFF, $l53);
B2137:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l61 = ($l47) ? $l6 : $l61;
$l46 = 0;
namespace\__fill($__bloodpdfEngineM, ($l7 + 680) & 0xFFFFFFFF, 0, 37);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B2122; }
$t591 = namespace\__loadI64($l0 + 1568);
$l48 = ((namespace\__loadI32($l56 + 32)) + $l46) & 0xFFFFFFFF;
$l47 = (namespace\__loadI32((($l48 + 84) & 0xFFFFFFFF)));
if ((!(($l47 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN)))) { goto B2123; }
$l47 = ((namespace\__loadI32($l0 + 1560)) + ((($l47 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l47 + 3027) & 0xFFFFFFFF))) === 0))) { goto B2161; }
F1547::run(($l7 + 1352) & 0xFFFFFFFF, $l48);
$l59 = (namespace\__loadF64($l7 + 1352));
$t599 = namespace\__loadF64($l7 + 1360);
$t600 = namespace\__loadF64($l7 + 1368);
$t601 = namespace\__loadF64($l7 + 1376);
F2109::run($l0, ($l7 + 680) & 0xFFFFFFFF, $l59, $t599, $l59 + $t600, $t601, ($l47 + 3024) & 0xFFFFFFFF, $l53);
B2161:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
continue 1;
}
B2125:
namespace\f48(2043122376, 18);
namespace\__trap();
B2124:
namespace\f48(2043122376, 35);
namespace\__trap();
B2123:
namespace\f48(2043122376, 71);
namespace\__trap();
B2122:
F2110::run($l0, ($l7 + 680) & 0xFFFFFFFF, $l53);
continue 1;
}
break;
}
B1410:
namespace\f48(947870388, 480);
namespace\__trap();
B1409:
F332::run($l22, ($l7 + 624) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 648) & 0xFFFFFFFF);
B1408:
if ((($l61 === 0))) { goto B2214; }
$t603 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t603 ^ \PHP_INT_MIN)))) { goto B2212; }
$t605 = namespace\__loadI32($l0 + 2640);
F2335::run($l22, ($t605 + $l52) & 0xFFFFFFFF, ($l7 + 600) & 0xFFFFFFFF, (($l66 === 0)) ? 1299072 : $l65, $l66, $l23, $l18, $l27, $l24, $l3, $l4, $l5);
if ((($l67 === 0))) { goto B2213; }
namespace\f85($l65);
goto B2213;
B2214:
if ((($l67 === 0))) { goto B2227; }
namespace\f85($l65);
B2227:
$t608 = namespace\__loadI32($l7 + 600);
$t609 = namespace\__loadI64($l7 + 616);
namespace\f154($t608, 0, $t609);
B2213:
$t610 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t610 ^ \PHP_INT_MIN)))) { goto B2211; }
F1409::run($l22);
F2336::run($l0, $l4, $l5);
F2329::run($l0, $l54, $l53);
if (($l45)) { goto B2245; }
F442::run(0, 0, 0);
$t613 = namespace\__loadI64($l0 + 2792);
$l6 = (\is_int($v64 = $t613 + 1) ? $v64 : namespace\__add64($t613, 1));
$l46 = ((namespace\__loadI32($l0 + 2784)) + 60) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B2244; }
$l47 = (namespace\__loadI32($l46));
$l46 = ($l46 + 64) & 0xFFFFFFFF;
if ((($l47 !== $l51))) { continue 1; }
break;
}
$l46 = 1;
goto B2243;
B2245:
$t618 = namespace\__loadI64($l0 + 2648);
if (((($l41 ^ \PHP_INT_MIN) < ($t618 ^ \PHP_INT_MIN)))) { goto B2242; }
namespace\f48(947870388, 1051);
namespace\__trap();
B2244:
$l46 = (namespace\__loadI328U($l0 + 3278));
B2243:
$l6 = (namespace\__loadI64($l0 + 2888));
if ((($l6 === 0))) { goto B140; }
namespace\__storeI3216($l7 + 349, 257);
namespace\__storeI328($l7 + 351, $l46 & 1);
$l48 = (namespace\__loadI328U($l0 + 3276));
namespace\__storeI328($l7 + 348, $l48);
$l46 = (namespace\__loadI32($l0 + 2880));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B2288; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F752::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B2288:
F447::run($l21, $l20);
F443::run($l46);
if ((((namespace\__loadI328U($l46 + 272)) !== 1))) { goto B2309; }
$l6 = (namespace\__loadI64($l46 + 48));
namespace\__storeI64($l46 + 48, 0);
$l8 = (namespace\__loadI64($l46 + 56));
namespace\__storeI64($l46 + 56, 0);
$l49 = (namespace\__loadI64($l46 + 64));
namespace\__storeI64($l46 + 64, 0);
namespace\__storeI64($l7 + 696, $l49);
namespace\__storeI64($l7 + 688, $l8);
namespace\__storeI64($l7 + 680, $l6);
$l47 = ($l46 + 664) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l46 + 680)) === 0))) { goto B2326; }
namespace\f85((namespace\__loadI6432U($l47)));
B2326:
namespace\__storeI64($l47 + 16, (namespace\__loadI64($l7 + 696)));
namespace\__storeI64($l47 + 8, (namespace\__loadI64($l7 + 688)));
namespace\__storeI64($l47, (namespace\__loadI64($l7 + 680)));
namespace\__storeI328($l46 + 864, 1);
B2309:
$t641 = namespace\__loadI32($l0 + 632);
$l6 = (namespace\__loadI64($l0 + 640));
$l47 = (($l6 === 0)) ? 1299072 : $t641;
if (((($l48 & 1) === 0))) { goto B2346; }
F2187::run($l47, $l6, 0, ($l46 + 280) & 0xFFFFFFFF);
$l48 = (namespace\__loadI32($l46 + 308));
$l47 = (namespace\__loadI32($l46 + 304));
namespace\__storeI64($l46 + 304, 0);
$l6 = (namespace\__loadI64($l46 + 312));
namespace\__storeI64($l46 + 312, 0);
$l8 = (namespace\__loadI64($l46 + 320));
namespace\__storeI64($l46 + 320, 0);
F444::run(($l7 + 484) & 0xFFFFFFFF, $l46, $l71, 1, $l54, $l53, (($l6 === 0)) ? 1299072 : $l47, $l6, 1299072, 0, ($l7 + 348) & 0xFFFFFFFF, 1299072, 0);
if ((((namespace\__loadI64($l46 + 320)) === 0))) { goto B2362; }
namespace\f85((namespace\__loadI6432U((($l46 + 304) & 0xFFFFFFFF))));
B2362:
namespace\__storeI64($l46 + 320, $l8);
namespace\__storeI64($l46 + 312, $l6);
namespace\__storeI32($l46 + 308, $l48);
namespace\__storeI32($l46 + 304, $l47);
goto B2345;
B2346:
F444::run(($l7 + 484) & 0xFFFFFFFF, $l46, $l71, 1, $l54, $l53, $l47, $l6, 1299072, 0, ($l7 + 348) & 0xFFFFFFFF, 1299072, 0);
B2345:
$l61 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2210; }
$l86 = (namespace\__loadI32($l7 + 492));
$l45 = (namespace\__loadI32($l7 + 488));
$l65 = (namespace\__loadI32($l7 + 484));
$l46 = ((namespace\__loadI32($l0 + 2344)) + 911) & 0xFFFFFFFF;
$l60 = (namespace\__loadI32($l0 + 2640));
$l55 = ($l60 + $l52) & 0xFFFFFFFF;
$l75 = (namespace\__loadI328U((($l55 + 916) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI64($l0 + 2352));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== $l6))) { goto B2400; }
$l6 = $l8;
goto B2397;
B2400:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l47 = (namespace\__loadI328U($l46));
$l46 = ($l46 + 920) & 0xFFFFFFFF;
if ((($l47 !== 1))) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
B2397:
$l63 = ($l55 + 568) & 0xFFFFFFFF;
$l48 = (int)(($l41 === 0));
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2419; }
$l6 = (namespace\__loadI64($l55 + 584));
$t665 = namespace\__loadI64($l55 + 576);
$l46 = (int)(($l6 < -6917529027641081856));
$l49 = ($l46) ? (((($l6 >> 56) & 255)) & 31) : $t665;
$l56 = ($l49 & 0xFFFFFFFF);
$t666 = namespace\__loadI32($l55 + 568);
$l57 = ($l46) ? $l63 : $t666;
$l46 = (namespace\__loadI32($l0 + 2928));
$l50 = (namespace\__loadI64($l0 + 2936));
$l6 = 0;
$l84 = $l51 & 1;
$l76 = $l75 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l6))) { goto B2419; }
$l8 = (namespace\__loadI64((($l46 + 16) & 0xFFFFFFFF)));
$t671 = namespace\__loadI64((($l46 + 8) & 0xFFFFFFFF));
$l47 = (int)(($l8 < -6917529027641081856));
if ((((($l47) ? (((($l8 >> 56) & 255)) & 31) : $t671) !== $l49))) { goto B2441; }
if ((($l49 === 0))) { goto B2448; }
$t674 = namespace\__loadI32($l46);
if (((namespace\f21(($l47) ? $l46 : $t674, $l57, $l56)))) { goto B2441; }
B2448:
$t677 = namespace\__loadI328U((($l46 + 24) & 0xFFFFFFFF));
if ((($l48 ^ $t677) & 1)) { goto B2441; }
$t679 = namespace\__loadI328U((($l46 + 25) & 0xFFFFFFFF));
if ((($l84 === $t679))) { goto B2441; }
$t681 = namespace\__loadI328U((($l46 + 26) & 0xFFFFFFFF));
if ((($l76 === $t681))) { goto B2418; }
B2441:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 32) & 0xFFFFFFFF;
continue 1;
}
B2419:
$l46 = ($l51 ^ 4294967295) & 1;
$l6 = (namespace\__loadI64($l0 + 2912));
namespace\__copy($__bloodpdfEngineM, ($l7 + 680) & 0xFFFFFFFF, $l55, 568);
F2341::run(($l7 + 680) & 0xFFFFFFFF);
$t684 = namespace\f74($l17, 568, 3031297277);
namespace\__copy($__bloodpdfEngineM, $t684, ($l7 + 680) & 0xFFFFFFFF, 568);
$l8 = (namespace\__loadI64($l63 + 16));
namespace\__storeI64($l7 + 1368, $l8);
namespace\__storeI64($l7 + 1360, (namespace\__loadI64($l63 + 8)));
namespace\__storeI64($l7 + 1352, (namespace\__loadI64($l63)));
if ((($l8 > 0))) { goto B2486; }
if ((($l8 !== -5764607523034234880))) { goto B2485; }
B2486:
namespace\f73(($l7 + 1352) & 0xFFFFFFFF);
B2485:
namespace\__storeI328($l7 + 1378, $l75);
namespace\__storeI328($l7 + 1377, $l46);
namespace\__storeI328($l7 + 1376, $l48);
$l46 = (F68::run($l16, 32, 3031297277));
namespace\__storeI64($l46 + 24, (namespace\__loadI64($l7 + 1376)));
namespace\__storeI64($l46 + 16, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l46 + 8, (namespace\__loadI64($l7 + 1360)));
namespace\__storeI64($l46, (namespace\__loadI64($l7 + 1352)));
$l61 = (namespace\__loadI64($l0 + 2648));
$l60 = (namespace\__loadI32($l0 + 2640));
B2418:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2209; }
$l46 = ($l60 + $l52) & 0xFFFFFFFF;
$l56 = (namespace\__loadI328U($l46 + 916));
$l59 = (namespace\__loadF64($l46 + 880));
$l58 = (namespace\__loadF64($l46 + 872));
$l82 = (namespace\__loadF64($l46 + 832));
$l81 = (namespace\__loadF64($l46 + 824));
$l83 = (namespace\__loadF64($l46 + 816));
$l85 = (namespace\__loadF64($l46 + 808));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2529; }
namespace\__store24($l7 + 1352, 0, $l61, $l60);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l61, $l61, 1895740777);
$l60 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l8, $l60);
B2529:
$l46 = ($l60 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 632) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 160, (namespace\__loadI64($l47)));
$l48 = ($l46 + 624) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 152, (namespace\__loadI64($l48)));
$l46 = ($l46 + 616) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l46)));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l47, 0);
$l8 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2208; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2567; }
namespace\__store24($l7 + 1352, 0, $l8, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l8, $l46);
B2567:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 640) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 648) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 656) & 0xFFFFFFFF;
$l50 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l36 + 16, $l50);
namespace\__storeI64($l36 + 8, $l49);
namespace\__storeI64($l36, $l8);
$l8 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2207; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2608; }
namespace\__store24($l7 + 1352, 0, $l8, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l8, $l46);
B2608:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 664) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 672) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 680) & 0xFFFFFFFF;
$l50 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l35 + 16, $l50);
namespace\__storeI64($l35 + 8, $l49);
namespace\__storeI64($l35, $l8);
$l8 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2206; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2649; }
namespace\__store24($l7 + 1352, 0, $l8, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l8, $l46);
B2649:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 688) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l47 = ($l46 + 696) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l46 = ($l46 + 704) & 0xFFFFFFFF;
$l50 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l34 + 16, $l50);
namespace\__storeI64($l34 + 8, $l49);
namespace\__storeI64($l34, $l8);
$l8 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2205; }
$l47 = ($l51 + 1) & 0xFFFFFFFF;
$l48 = ($l6 & 0xFFFFFFFF);
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2692; }
namespace\__store24($l7 + 1352, 0, $l8, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B2692:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l57 = ($l46 + 728) & 0xFFFFFFFF;
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l57)));
$l55 = ($l46 + 720) & 0xFFFFFFFF;
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l55)));
$l46 = ($l46 + 712) & 0xFFFFFFFF;
namespace\__storeI64($l33, (namespace\__loadI64($l46)));
namespace\__storeI64($l46, 0);
namespace\__storeI64($l55, 0);
namespace\__storeI64($l57, 0);
namespace\__fill($__bloodpdfEngineM, $l30, 0, 48);
$l46 = (namespace\f74($l15, 248, 1895740777));
namespace\__copy($__bloodpdfEngineM, $l46, ($l7 + 144) & 0xFFFFFFFF, 168);
namespace\__storeI328($l46 + 246, $l56);
namespace\__storeI3216($l46 + 244, $l48);
namespace\__storeI32($l46 + 240, $l47);
namespace\__storeI32($l46 + 236, $l45);
namespace\__storeI32($l46 + 232, $l65);
namespace\__storeF64($l46 + 224, $l59);
namespace\__storeF64($l46 + 216, $l58);
namespace\__storeF64($l46 + 208, $l82);
namespace\__storeF64($l46 + 200, $l81);
namespace\__storeF64($l46 + 192, $l83);
namespace\__storeF64($l46 + 184, $l85);
namespace\__storeF64($l46 + 176, $l53);
namespace\__storeF64($l46 + 168, $l54);
if ((($l86 === 0))) { goto B2741; }
$l46 = (namespace\f74($l14, 16, 1895740777));
namespace\__storeI32($l46 + 12, $l86);
namespace\__storeI32($l46 + 8, $l51);
namespace\__storeF64($l46, $l53);
B2741:
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2204; }
$l46 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B2756; }
namespace\__store24($l7 + 1352, 0, $l6, $l46);
F618::run(($l7 + 1352) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l6 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l7 + 1368)), $l6, $l46);
B2756:
$l46 = ($l46 + $l52) & 0xFFFFFFFF;
$l47 = ($l46 + 320) & 0xFFFFFFFF;
$t768 = namespace\__loadI32($l47);
$l48 = ($l46 + 328) & 0xFFFFFFFF;
$t769 = namespace\__loadI64($l48);
$l46 = ($l46 + 336) & 0xFFFFFFFF;
$t770 = namespace\__loadI64($l46);
F251::run($t768, $t769, $t770);
namespace\__storeI64($l46, 0);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l47, 0);
goto B140;
B2242:
$l46 = 1;
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + $l52) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF))) === 0))) === 0))) { goto B2789; }
$l46 = (F348::run($l13));
B2789:
$l56 = (namespace\__loadI328U($l0 + 3276));
namespace\__storeI64($l7 + 1352, 0);
namespace\__storeI64($l7 + 1360, 0);
namespace\__storeI64($l7 + 1368, 0);
F447::run($l21, $l20);
$t776 = namespace\__loadI32($l0 + 632);
$l8 = (namespace\__loadI64($l0 + 640));
$l48 = (int)(($l8 === 0));
$l47 = ($l48) ? 1299072 : $t776;
if ((($l56 !== 1))) { goto B2203; }
if (((($l46 & 1) === 0))) { goto B2810; }
if ((((namespace\__loadI64($l0 + 520)) === 0))) { goto B2813; }
namespace\__storeI64($l0 + 520, 0);
B2813:
namespace\__storeI328((namespace\f74($l11, 1, 604229689)), 120);
namespace\__storeI328((namespace\f74($l11, 1, 604229689)), 156);
$l6 = (namespace\__loadI64($l11));
namespace\__storeI64($l11, 0);
$l49 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l11 + 8, 0);
$l50 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI32($l7 + 1632, 0);
namespace\__storeI64($l7 + 1624, 0);
namespace\__storeI64($l7 + 1720, $l6);
namespace\__storeI64($l7 + 1728, $l49);
namespace\__storeI64($l7 + 1736, $l50);
if (((($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2837; }
F529::run(($l7 + 1720) & 0xFFFFFFFF, namespace\__add64(((($l8 >> 1) & 9223372036854775807)), 64));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2842; }
$l49 = (\is_int($v64 = $l6 + 64000) ? $v64 : namespace\__add64($l6, 64000));
$l49 = ((($l49 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l49 : $l8;
F2342::run(($l47 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l49 - $l6) ? $v64 : namespace\__sub64($l49, $l6)), 0, ($l7 + 1624) & 0xFFFFFFFF, $l12, ($l7 + 1720) & 0xFFFFFFFF);
$l6 = $l49;
continue 1;
}
B2842:
F372::run(($l7 + 1624) & 0xFFFFFFFF, ($l7 + 1720) & 0xFFFFFFFF);
goto B2201;
B2837:
if ((($l48 === 0))) { goto B2202; }
goto B2201;
B2810:
F1573::run(($l7 + 1248) & 0xFFFFFFFF, $l47, $l8, $l12);
$l50 = 1;
$l55 = 0;
$l48 = 0;
$l57 = 0;
goto B2200;
B2212:
namespace\f48(947870388, 841);
namespace\__trap();
B2211:
namespace\f48(947870388, 859);
namespace\__trap();
B2210:
namespace\f48(947870388, 928);
namespace\__trap();
B2209:
namespace\f48(947870388, 961);
namespace\__trap();
B2208:
namespace\f48(947870388, 1017);
namespace\__trap();
B2207:
namespace\f48(947870388, 1023);
namespace\__trap();
B2206:
namespace\f48(947870388, 998);
namespace\__trap();
B2205:
namespace\f48(947870388, 1004);
namespace\__trap();
B2204:
namespace\f48(947870388, 1038);
namespace\__trap();
B2203:
F1574::run(($l7 + 1248) & 0xFFFFFFFF, $l47, $l8);
$l50 = 1;
$l48 = 0;
$l57 = 0;
$l55 = 0;
goto B2200;
B2202:
namespace\__storeI328((namespace\f74(($l7 + 1720) & 0xFFFFFFFF, 1, 604229689)), 0);
$t791 = namespace\f74(($l7 + 1720) & 0xFFFFFFFF, 1, 604229689);
$l46 = ($l8 & 0xFFFFFFFF);
namespace\__storeI328($t791, $l46);
namespace\__storeI328((namespace\f74(($l7 + 1720) & 0xFFFFFFFF, 1, 604229689)), 0);
namespace\__storeI328((namespace\f74(($l7 + 1720) & 0xFFFFFFFF, 1, 604229689)), $l46 ^ 4294967295);
$l48 = 255;
$l6 = $l8;
$l46 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI328((namespace\f74(($l7 + 1720) & 0xFFFFFFFF, 1, 604229689)), $l48);
if ((($l6 === 0))) { goto B2201; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l48 = (namespace\__loadI328U($l46));
$l46 = ($l46 + 1) & 0xFFFFFFFF;
continue 1;
}
B2201:
$l50 = (F531::run(1, 0, $l47, $l8));
$l6 = (namespace\__loadI64($l7 + 1728));
if ((($l6 !== 0))) { goto B2930; }
namespace\__zero24($l7 + 680);
goto B2929;
B2930:
$l8 = (namespace\f268($l6, 1, 604229689));
namespace\__storeI64($l7 + 696, $l6);
namespace\__storeI64($l7 + 688, $l6);
namespace\__storeI32($l7 + 684, 0);
namespace\__storeI6432($l7 + 680, $l8);
F2039::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 680) & 0xFFFFFFFF);
$t801 = namespace\__loadI32($l7 + 24);
$t802 = namespace\__loadI64($l7 + 32);
$t803 = namespace\__loadI32($l7 + 1720);
F1634::run($t801, $t802, $t803, $l6);
B2929:
if ((((namespace\__loadI64($l0 + 528)) === 0))) { goto B2952; }
namespace\f85((namespace\__loadI6432U($l11)));
B2952:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l7 + 1736)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l7 + 1728)));
namespace\__storeI64($l11, (namespace\__loadI64($l7 + 1720)));
$l6 = (namespace\__loadI64($l7 + 680));
namespace\__storeI64($l7 + 1352, $l6);
$l8 = (namespace\__loadI64($l7 + 688));
namespace\__storeI64($l7 + 1360, $l8);
$l49 = (namespace\__loadI64($l7 + 696));
namespace\__storeI64($l7 + 1368, $l49);
namespace\__storeI64($l7 + 1264, $l49);
namespace\__storeI64($l7 + 1256, $l8);
namespace\__storeI64($l7 + 1248, $l6);
$l48 = (namespace\__loadI32($l7 + 1624));
$l57 = (namespace\__loadI32($l7 + 1632));
namespace\__storeI328($l7 + 1626, 0);
namespace\__storeI3216($l7 + 1624, 0);
$l55 = 1;
B2200:
$l6 = (namespace\__loadI64($l0 + 80));
if (((((int)(($l6 === 0))) === 0))) { goto B2986; }
$l8 = 0;
$l46 = 0;
goto B2985;
B2986:
namespace\f78($l7, 0, 0, 0, 4, $l6, 0, 2075100867);
$l46 = (namespace\__loadI32($l7));
$l8 = (namespace\__loadI64($l7 + 16));
B2985:
namespace\__store24($l7 + 680, $l8, 0, $l46);
$l46 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3006; }
$l47 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 72)) + $l46) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l7 + 680) & 0xFFFFFFFF, 4, 2075100867)), $l47);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 6) & 0xFFFFFFFF;
continue 1;
}
B3006:
$l6 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l8 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l49 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l7 + 472, (namespace\__loadI64($l7 + 1248)));
namespace\__storeI64($l7 + 416, (namespace\__loadI64($l7 + 1264)));
namespace\__storeI3216($l7 + 412, (namespace\__loadI3216U($l7 + 1624)));
namespace\__storeI328($l7 + 414, (namespace\__loadI328U($l7 + 1626)));
namespace\__storeI64($l7 + 464, $l49);
namespace\__storeI64($l7 + 456, $l8);
namespace\__storeI64($l7 + 448, $l6);
$l6 = (namespace\__loadI64($l7 + 1256));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l7 + 696)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l7 + 688)));
namespace\__storeI64($l32, (namespace\__loadI64($l7 + 680)));
$l8 = (namespace\__loadI64($l0 + 3200));
$l49 = (\is_int($v64 = $l6 + $l8) ? $v64 : namespace\__add64($l6, $l8));
if (((($l49 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B139; }
namespace\__storeI64($l0 + 3200, $l49);
namespace\__storeI64($l31, (namespace\__loadI64($l7 + 448)));
namespace\__storeI64($l31 + 8, (namespace\__loadI64($l7 + 456)));
namespace\__storeI64($l31 + 16, (namespace\__loadI64($l7 + 464)));
namespace\__storeI64($l31 + 24, (namespace\__loadI64($l7 + 472)));
$l8 = (namespace\__loadI64($l0 + 2840));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B138; }
$l46 = (namespace\__loadI32($l0 + 2832));
if ((((namespace\__loadI64($l0 + 2848)) !== 0))) { goto B3069; }
namespace\__store24($l7 + 1352, 0, $l8, $l46);
F516::run(($l7 + 1352) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1352));
$l8 = (namespace\__loadI64($l7 + 1360));
namespace\__store24($l0 + 2832, (namespace\__loadI64($l7 + 1368)), $l8, $l46);
B3069:
$l46 = ($l46 + ((($l51 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 1))) { goto B3088; }
F2337::run($l46);
B3088:
namespace\__storeI328($l46, 1);
namespace\__copy($__bloodpdfEngineM, ($l46 + 1) & 0xFFFFFFFF, ($l7 + 105) & 0xFFFFFFFF, 39);
namespace\__storeI64($l46 + 40, $l6);
namespace\__storeI64($l46 + 48, (namespace\__loadI64($l7 + 416)));
namespace\__storeI64($l46 + 56, (namespace\__loadI64($l7 + 424)));
namespace\__storeI64($l46 + 64, (namespace\__loadI64($l7 + 432)));
namespace\__storeI64($l46 + 72, (namespace\__loadI64($l7 + 440)));
namespace\__fill($__bloodpdfEngineM, ($l46 + 80) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l46 + 160, $l55);
namespace\__storeI64($l46 + 152, $l50);
namespace\__storeI32($l46 + 148, $l57);
namespace\__storeI32($l46 + 144, $l48);
namespace\__storeF64($l46 + 136, $l53);
namespace\__storeF64($l46 + 128, $l54);
namespace\__storeI328($l46 + 165, $l56);
namespace\__storeI328($l46 + 164, 1);
namespace\__storeI3216($l46 + 161, (namespace\__loadI3216U($l7 + 412)));
namespace\__storeI328($l46 + 163, (namespace\__loadI328U($l7 + 414)));
B140:
F756::run($l27, $l69);
F523::run($l24, $l68);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
goto B137;
B139:
namespace\f45(947870388, 1081);
namespace\__trap();
B138:
namespace\f48(947870388, 1087);
namespace\__trap();
B137:
namespace\__storeI64($l0 + 3192, $l41);
continue 1;
}
B88:
$__bloodpdfEngineG0 = ($l7 + 1744) & 0xFFFFFFFF;
}
}
