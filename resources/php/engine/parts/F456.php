<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F456 {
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
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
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
$l7 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l0 + 3500)) !== 1))) { goto B88; }
if (((namespace\__loadI32($l0 + 3472)))) { goto B88; }
$l8 = (namespace\__loadI64($l0 + 2872));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l8 : $l6;
$l10 = ($l0 + 48) & 0xFFFFFFFF;
$l11 = ($l0 + 512) & 0xFFFFFFFF;
$l12 = ($l0 + 488) & 0xFFFFFFFF;
$l13 = ($l0 + 1640) & 0xFFFFFFFF;
$l14 = ($l0 + 3200) & 0xFFFFFFFF;
$l15 = ($l0 + 3176) & 0xFFFFFFFF;
$l16 = ($l0 + 3152) & 0xFFFFFFFF;
$l17 = ($l0 + 3128) & 0xFFFFFFFF;
$l18 = ($l0 + 2192) & 0xFFFFFFFF;
$l19 = ($l0 + 3488) & 0xFFFFFFFF;
$l20 = ($l0 + 632) & 0xFFFFFFFF;
$l21 = ($l0 + 568) & 0xFFFFFFFF;
$l22 = ($l0 + 3032) & 0xFFFFFFFF;
$l23 = ($l0 + 1328) & 0xFFFFFFFF;
$l24 = ($l0 + 2840) & 0xFFFFFFFF;
$l25 = ($l0 + 2088) & 0xFFFFFFFF;
$l26 = ($l0 + 2040) & 0xFFFFFFFF;
$l27 = ($l0 + 1944) & 0xFFFFFFFF;
$l28 = ($l0 + 3056) & 0xFFFFFFFF;
$l29 = ((($l7 + 317) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l30 = ((($l7 + 144) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l31 = ((($l7 + 105) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l32 = ((($l7 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l33 = ($l7 + 240) & 0xFFFFFFFF;
$l34 = ($l7 + 216) & 0xFFFFFFFF;
$l35 = ((($l7 + 144) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l36 = ((($l7 + 144) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l7 + 1720) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l38 = ((($l7 + 1688) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 1704) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ((($l7 + 1736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l0 + 3416));
$l42 = ((($l7 + 352) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l43 = ($l7 + 1270) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l41 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B88; }
$t7 = namespace\__loadI64($l0 + 3424);
if ((((16777216 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B146; }
$l44 = (namespace\__loadI64($l0 + 3112));
$l45 = (int)(($l44 === 0));
if (($l45)) { goto B145; }
if (((((F97::run((namespace\__loadI32($l0 + 3104)))) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B144; }
B146:
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B142; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B166; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B166:
$l46 = ($l46 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t22 = namespace\__loadI32($l46 + 592);
$t23 = namespace\__loadI64($l46 + 600);
$t24 = namespace\__loadI64($l46 + 608);
namespace\f150($t22, $t23, $t24);
namespace\__zero24($l46 + 592);
$t25 = namespace\__loadI64($l0 + 3416);
$l41 = (\is_int($v64 = $t25 + 1) ? $v64 : namespace\__add64($t25, 1));
if ((($l41 === 0))) { goto B143; }
goto B137;
B145:
$l6 = (namespace\__loadI64($l0 + 3064));
if (((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B144; }
$l8 = (namespace\__loadI64($l0 + 3072));
if (((($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B203; }
$t31 = namespace\__loadI6432U($l0 + 3056);
$l47 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l48 = $l8 << (1 & 63);
namespace\f73(($l7 + 80) & 0xFFFFFFFF, $t31, $l6, $l8, 168, (($l8 < 1)) ? $l47 : (((($l48 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l47 : $l48), 0, 1164100693);
$l6 = (namespace\__loadI64($l7 + 80));
namespace\__storeI64($l0 + 3072, (namespace\__loadI64($l7 + 96)));
namespace\__storeI32($l0 + 3060, 0);
namespace\__storeI6432($l0 + 3056, $l6);
$l6 = (namespace\__loadI64($l0 + 3064));
B203:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B144; }
namespace\__storeI328((namespace\f249($l28, 168, 1895740777)), 0);
$t37 = namespace\__loadI64($l0 + 3064);
$l6 = (\is_int($v64 = $t37 + 1) ? $v64 : namespace\__add64($t37, 1));
namespace\__storeI64($l0 + 3064, $l6);
continue 1;
}
B144:
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B233; }
$t40 = namespace\__loadI32($l0 + 2864);
$l49 = ($l41 & 0xFFFFFFFF);
$l50 = (($l49 * 920) & 0xFFFFFFFF);
$l46 = ($t40 + $l50) & 0xFFFFFFFF;
$l51 = (namespace\__loadF64($l46 + 472));
$l52 = (namespace\__loadF64($l46 + 464));
$l8 = (namespace\__loadI64($l0 + 3232));
if ((($l8 === 0))) { goto B250; }
if (((namespace\__loadI328U($l46 + 916)))) { goto B250; }
$l6 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l53 = ($l49 + 1) & 0xFFFFFFFF;
$l54 = ((namespace\__mul32((($l8 & 0xFFFFFFFF)), 248)) + 4294967048) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B261; }
$t48 = namespace\__loadI64($l0 + 3232);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B246; }
$l55 = (namespace\__loadI32($l0 + 3224));
$l46 = ($l55 + $l54) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32((($l46 + 232) & 0xFFFFFFFF)));
if ((($l56 > $l49))) { goto B269; }
if ((((namespace\__loadI32((($l46 + 236) & 0xFFFFFFFF))) > $l49))) { goto B269; }
$t55 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B247; }
$t58 = namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + $l50) & 0xFFFFFFFF) + 856);
$t59 = namespace\__loadF64((($l46 + 224) & 0xFFFFFFFF));
$l57 = (int)(($l56 === $l49));
$l58 = (namespace\__loadF64((((($l55 + (($l57) ? 176 : 216)) & 0xFFFFFFFF) + $l54) & 0xFFFFFFFF)));
$l59 = ($t58 - $t59) - $l58;
if (((((int)(($l59 >= (0.0)))) === 0))) { goto B284; }
if ((($l59 != (0.0)))) { goto B283; }
B284:
$l59 = 0.0;
B283:
$l8 = (\is_int($v64 = $l41 - $l56) ? $v64 : namespace\__sub64($l41, $l56));
if (((($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B248; }
$t64 = namespace\__loadI64((($l46 + 152) & 0xFFFFFFFF));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B303; }
$l8 = (namespace\__loadI64((((namespace\__loadI32((($l46 + 144) & 0xFFFFFFFF))) + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B302;
B303:
$l8 = 0;
if ((($l56 !== $l49))) { goto B302; }
$l8 = (namespace\__loadI64((($l46 + 184) & 0xFFFFFFFF)));
B302:
$t70 = namespace\__loadF64((($l46 + 112) & 0xFFFFFFFF));
$t71 = namespace\__loadF64((($l46 + 128) & 0xFFFFFFFF));
$t72 = namespace\__loadF64((($l46 + 168) & 0xFFFFFFFF));
$t73 = namespace\__loadF64((($l46 + 192) & 0xFFFFFFFF));
$t74 = namespace\__loadF64((($l46 + 200) & 0xFFFFFFFF));
$t75 = namespace\__loadI328U((($l46 + 240) & 0xFFFFFFFF));
$l56 = (namespace\__loadI328U((($l46 + 241) & 0xFFFFFFFF)));
$t77 = namespace\__loadF64((($l46 + 208) & 0xFFFFFFFF));
$t78 = namespace\__loadI328U((($l46 + 242) & 0xFFFFFFFF));
F820::run($l0, $l46, $t70, $t71, $t72, $l49, $l58, $l59, $l8, $t73, $t74, $t75, $l56, $l57 | $l56, $l56, $t77, $t78, 1, 0, 0.0, 0.0);
$l8 = (namespace\__loadI64($l0 + 3232));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B249; }
$l46 = (namespace\__loadI32($l0 + 3224));
if ((((namespace\__loadI64($l0 + 3240)) !== 0))) { goto B335; }
namespace\__store24($l7 + 688, 0, $l8, $l46);
F818::run(($l7 + 688) & 0xFFFFFFFF, $l8, $l8, 1045736429);
$l46 = (namespace\__loadI32($l7 + 688));
$l8 = (namespace\__loadI64($l7 + 696));
namespace\__store24($l0 + 3224, (namespace\__loadI64($l7 + 704)), $l8, $l46);
B335:
namespace\__storeI32((((($l46 + $l54) & 0xFFFFFFFF) + 236) & 0xFFFFFFFF), $l53);
B269:
$l54 = ($l54 + 4294967048) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
}
B261:
$l6 = (namespace\__loadI64($l0 + 2872));
B250:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B364; }
$l46 = (namespace\__loadI32($l0 + 2864));
F774::run(($l7 + 656) & 0xFFFFFFFF, ($l46 + $l50) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B370; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B370:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l46 + 592));
namespace\__storeI64($l46 + 592, 0);
$l8 = (namespace\__loadI64($l46 + 600));
namespace\__storeI64($l46 + 600, 0);
$l47 = (namespace\__loadI64($l46 + 608));
namespace\__storeI64($l46 + 608, 0);
namespace\__storeI64($l7 + 648, $l47);
namespace\__storeI64($l7 + 640, $l8);
namespace\__storeI64($l7 + 632, $l6);
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B402; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B409; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B409:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l60 = (namespace\__loadI32($l46 + 784));
namespace\__storeI64($l46 + 784, 0);
$l61 = (namespace\__loadI64($l46 + 792));
namespace\__storeI64($l46 + 792, 0);
$l62 = (namespace\__loadI64($l46 + 800));
namespace\__storeI64($l46 + 800, 0);
if ((($l61 === 0))) { goto B443; }
$l6 = $l61;
$l46 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B443; }
$t111 = namespace\__loadI64($l0 + 2160);
$l56 = (namespace\__loadI32($l46));
$l8 = $l56;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN)))) { goto B452; }
F1224::run(($l7 + 688) & 0xFFFFFFFF, $l27, $l8);
$t114 = namespace\__loadI3216U($l7 + 718);
F137::run(($l7 + 1256) & 0xFFFFFFFF, $l27, $t114);
$t115 = namespace\__loadI3216U($l7 + 1266);
F2401::run(($l7 + 64) & 0xFFFFFFFF, $l27, $t115);
$t116 = namespace\__loadI3216U($l7 + 1264);
$t117 = namespace\__loadF32($l7 + 1256);
$t118 = namespace\__loadF32($l7 + 696);
$t119 = namespace\__loadF64($l7 + 688);
$t120 = namespace\__loadF64($l7 + 64);
$t121 = namespace\__loadF64($l7 + 72);
$t122 = namespace\__loadI3216U($l7 + 1268);
$l55 = (F121::run($l3, $l27, $t116, ($l46 + 8) & 0xFFFFFFFF, $t117, $l43, $t118, $t119, $t120, $t121, $t122 & 1, 0, 0, 0));
$l47 = (namespace\__loadI64($l0 + 2160));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B452; }
$l48 = $l55;
if ((!(($l48 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B452; }
F1224::run(($l7 + 688) & 0xFFFFFFFF, $l27, $l48);
$l47 = (($l8 >> 9) & 36028797018963967);
$l48 = (namespace\__loadI64($l0 + 1952));
if ((!(($l47 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B438; }
$l8 = $l8 & 511;
$l54 = (namespace\__loadI32($l0 + 1944));
$l63 = (namespace\__loadI32($l7 + 704));
if ((((namespace\__loadI64($l0 + 1960)) !== 0))) { goto B491; }
namespace\__store24($l7 + 1368, 0, $l48, $l54);
F103::run(($l7 + 1368) & 0xFFFFFFFF, $l48, $l48, 3830956009);
$l54 = (namespace\__loadI32($l7 + 1368));
$l48 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 1944, (namespace\__loadI64($l7 + 1384)), $l48, $l54);
B491:
$l54 = ($l54 + (namespace\__mul32((($l47 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l47 = (namespace\__loadI64($l54 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B439; }
$l53 = (namespace\__loadI32($l54));
if ((((namespace\__loadI64($l54 + 16)) !== 0))) { goto B517; }
namespace\__store24($l7 + 1368, 0, $l47, $l53);
F104::run(($l7 + 1368) & 0xFFFFFFFF, $l47, $l47, 3830956009);
$l53 = (namespace\__loadI32($l7 + 1368));
$l47 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l54, (namespace\__loadI64($l7 + 1384)), $l47, $l53);
B517:
$l57 = ((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l53 + $l57) & 0xFFFFFFFF) + 16, $l63);
$l47 = (namespace\__loadI64($l54 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B440; }
$l53 = (namespace\__loadI32($l54));
$l63 = (namespace\__loadI3216U($l7 + 716));
if ((((namespace\__loadI64($l54 + 16)) !== 0))) { goto B546; }
namespace\__store24($l7 + 1368, 0, $l47, $l53);
F104::run(($l7 + 1368) & 0xFFFFFFFF, $l47, $l47, 3830956009);
$l53 = (namespace\__loadI32($l7 + 1368));
$l47 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l54, (namespace\__loadI64($l7 + 1384)), $l47, $l53);
B546:
namespace\__storeI3216((($l53 + $l57) & 0xFFFFFFFF) + 28, $l63);
$l47 = (namespace\__loadI64($l54 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B441; }
$l53 = (namespace\__loadI32($l54));
$l63 = (namespace\__loadI32($l7 + 708));
if ((((namespace\__loadI64($l54 + 16)) !== 0))) { goto B574; }
namespace\__store24($l7 + 1368, 0, $l47, $l53);
F104::run(($l7 + 1368) & 0xFFFFFFFF, $l47, $l47, 3830956009);
$l53 = (namespace\__loadI32($l7 + 1368));
$l47 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l54, (namespace\__loadI64($l7 + 1384)), $l47, $l53);
B574:
namespace\__storeI32((($l53 + $l57) & 0xFFFFFFFF) + 20, $l63);
$l47 = (namespace\__loadI64($l54 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B442; }
$l64 = (namespace\__loadF32($l7 + 700));
$l53 = (namespace\__loadI32($l54));
if ((((namespace\__loadI64($l54 + 16)) !== 0))) { goto B602; }
namespace\__store24($l7 + 1368, 0, $l47, $l53);
F104::run(($l7 + 1368) & 0xFFFFFFFF, $l47, $l47, 3830956009);
$l53 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l54, (namespace\__loadI64($l7 + 1384)), $l8, $l53);
B602:
namespace\__storeF32((($l53 + $l57) & 0xFFFFFFFF) + 12, $l64);
$t171 = namespace\__loadI32($l0 + 2040);
$l8 = (namespace\__loadI64($l0 + 2048));
F1226::run(($l7 + 688) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $t171, $l8, $l55);
if ((((namespace\__loadI328U($l7 + 688)) !== 1))) { goto B627; }
$t175 = namespace\__loadI32($l7 + 692);
$t176 = namespace\__loadI3216U($l7 + 696);
F1912::run($l26, $l56, $t175, $t176);
goto B626;
B627:
F2407::run($l26, $l56);
B626:
$t177 = namespace\__loadI32($l0 + 2088);
$l8 = (namespace\__loadI64($l0 + 2096));
F1226::run(($l7 + 1368) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $t177, $l8, $l55);
if ((((namespace\__loadI328U($l7 + 1368)) !== 1))) { goto B642; }
$t181 = namespace\__loadI32($l7 + 1372);
$t182 = namespace\__loadI3216U($l7 + 1376);
F1912::run($l25, $l56, $t181, $t182);
goto B452;
B642:
F2407::run($l25, $l56);
B452:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 32) & 0xFFFFFFFF;
continue 1;
}
B443:
F1394::run($l60, $l61, $l62);
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B659; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B666; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B666:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l46 + 736));
namespace\__storeI64($l46 + 736, 0);
$l8 = (namespace\__loadI64($l46 + 744));
namespace\__storeI64($l46 + 744, 0);
$l47 = (namespace\__loadI64($l46 + 752));
namespace\__storeI64($l46 + 752, 0);
namespace\__storeI64($l7 + 624, $l47);
namespace\__storeI64($l7 + 616, $l8);
namespace\__storeI64($l7 + 608, $l6);
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B698; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B705; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B705:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l65 = (namespace\__loadI32($l46 + 760));
namespace\__storeI64($l46 + 760, 0);
$l66 = (namespace\__loadI64($l46 + 768));
namespace\__storeI64($l46 + 768, 0);
$l67 = (namespace\__loadI64($l46 + 776));
namespace\__storeI64($l46 + 776, 0);
$l56 = 0;
$l54 = 0;
$l61 = (namespace\__loadI64($l7 + 616));
$l53 = (int)(($l61 === 0));
if (($l53)) { goto B736; }
$t207 = namespace\__loadI32($l7 + 608);
$t208 = namespace\__loadI32($l0 + 2840);
$l6 = (namespace\__loadI64($l0 + 2848));
$l54 = (F425::run($t207, $l61, $l23, (($l6 === 0)) ? 1299584 : $t208, $l6, 0));
B736:
$l46 = (namespace\__loadI32($l0 + 3464));
if ((($l46 === 4294967295))) { goto B749; }
$t213 = namespace\__loadI64($l0 + 1592);
if ((!(($l46 ^ \PHP_INT_MIN) < ($t213 ^ \PHP_INT_MIN)))) { goto B749; }
$l56 = (F2040::run(((namespace\__loadI32($l0 + 1584)) + ((($l46 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF));
B749:
$l57 = 0;
if ((($l44 !== 0))) { goto B763; }
$l57 = 1;
$t218 = namespace\__loadI328U($l0 + 3502);
if ((($l54 | ($l56 | $t218)) & 1)) { goto B763; }
$t220 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t220 ^ \PHP_INT_MIN)))) { goto B762; }
$l63 = ((namespace\__loadI32($l0 + 2864)) + $l50) & 0xFFFFFFFF;
$l47 = (namespace\__loadI64($l63 + 328));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l47))) { goto B778; }
$l48 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l55 = ((namespace\__loadI32($l63 + 320)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t226 = namespace\__loadI64($l55 + 304);
$l6 = (\is_int($v64 = $t226 + 1) ? $v64 : namespace\__add64($t226, 1));
$l46 = 456;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l56 = ($l46 + 472) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B792; }
$l6 = $l48;
continue 2;
B792:
$l54 = ((namespace\__loadI32($l55 + 296)) + $l46) & 0xFFFFFFFF;
$l46 = $l56;
$l8 = (namespace\__loadI64($l54));
$t230 = namespace\__loadI64((($l54 + 4294967288) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t230) === 0))) { continue 1; }
goto B763;
}
break;
}
B778:
$l57 = 1;
$t232 = namespace\__loadI32($l7 + 632);
$l6 = (namespace\__loadI64($l7 + 640));
$l46 = (($l6 === 0)) ? 1299584 : $t232;
$t234 = namespace\__loadI32($l0 + 2840);
$l8 = (namespace\__loadI64($l0 + 2848));
if (((F425::run($l46, $l6, $l23, (($l8 === 0)) ? 1299584 : $t234, $l8, 0)) & 1)) { goto B763; }
$l57 = (F2408::run($l46, $l6, $l27, 0));
B763:
F488::run($l22, 0);
$t239 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t239 ^ \PHP_INT_MIN)))) { goto B827; }
$l68 = (namespace\__loadI64($l0 + 2848));
$l69 = (namespace\__loadI64($l0 + 2160));
$l46 = (namespace\__loadI32($l0 + 2864));
$l54 = ($l46 + $l50) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l54 + 916)))) { goto B836; }
if ((($l2 === 0))) { goto B843; }
$t247 = namespace\__loadI328U($l0 + 1936);
$l55 = ((int)(($l41 !== 0))) & $t247;
$l59 = (namespace\__loadF64($l54 + 816));
$l58 = (namespace\__loadF64($l54 + 808));
namespace\__zero24($l7 + 1656);
namespace\__storeI64($l7 + 1624, 0);
namespace\__storeI64($l7 + 1632, 0);
namespace\__storeI64($l7 + 1640, 0);
$l6 = $l2;
$l46 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B860; }
F657::run(($l7 + 1480) & 0xFFFFFFFF, $l46, $l27, $l24);
if ((($l55 === 0))) { goto B866; }
F799::run(($l7 + 1480) & 0xFFFFFFFF, $l27);
B866:
F612::run(($l7 + 1480) & 0xFFFFFFFF, $l58, $l59, $l27, $l24);
$l54 = (namespace\__loadI32($l7 + 1572));
if ((($l54 === 4294967295))) { goto B873; }
$t254 = namespace\__loadI64($l0 + 2848);
if ((!(($l54 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN)))) { goto B873; }
$l56 = ($l7 + 1624) & 0xFFFFFFFF;
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 2840)) + ((($l54 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656)) !== 2294967296))) { goto B872; }
B873:
$l56 = ($l7 + 1656) & 0xFFFFFFFF;
B872:
namespace\f439($l56, ($l7 + 1480) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B860:
$l47 = (namespace\__loadI64($l7 + 1664));
if ((($l47 === 0))) { goto B895; }
$l8 = (namespace\__loadI64($l7 + 648));
$l54 = (namespace\__loadI32($l7 + 632));
$l48 = (namespace\__loadI64($l7 + 640));
$l44 = (namespace\__loadI64($l7 + 1632));
namespace\f73(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 112, namespace\__add64(((\is_int($v64 = $l48 + $l47) ? $v64 : namespace\__add64($l48, $l47))), $l44), 0, 2727007945);
namespace\__storeI64($l7 + 1600, 0);
namespace\__storeI32($l7 + 1596, 0);
namespace\__storeI64($l7 + 1608, (namespace\__loadI64($l7 + 56)));
namespace\__storeI6432($l7 + 1592, (namespace\__loadI64($l7 + 40)));
$l62 = (namespace\__loadI64($l7 + 1672));
$l6 = $l47;
$l56 = (namespace\__loadI32($l7 + 1656));
$l46 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B921; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 688) & 0xFFFFFFFF, $l46, 112);
$t270 = namespace\f69(($l7 + 1592) & 0xFFFFFFFF, 112, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t270, ($l7 + 688) & 0xFFFFFFFF, 112);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B921:
$l6 = (namespace\__loadI64(0 + 1299352));
$l70 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l70 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l70 + 1) ? $v64 : namespace\__add64($l70, 1)))) | ($l6 & -4294967296));
namespace\f150($l56, ($l56) ? ((($l62 === 0)) ? $l47 : 0) : $l47, $l62);
namespace\__storeI6432(0 + 1299352, $l6);
$l6 = $l48;
$l46 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B942; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1368) & 0xFFFFFFFF, $l46, 112);
if ((($l8 !== 0))) { goto B948; }
F424::run(($l7 + 1368) & 0xFFFFFFFF);
B948:
$t274 = namespace\f69(($l7 + 1592) & 0xFFFFFFFF, 112, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t274, ($l7 + 1368) & 0xFFFFFFFF, 112);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B942:
$l6 = (namespace\__loadI64(0 + 1299352));
$l47 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l47 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1)))) | ($l6 & -4294967296));
namespace\f150($l54, ($l54) ? ((($l8 === 0)) ? $l48 : 0) : $l48, $l8);
namespace\__storeI6432(0 + 1299352, $l6);
$l8 = (namespace\__loadI64($l7 + 1640));
$l6 = $l44;
$l54 = (namespace\__loadI32($l7 + 1624));
$l46 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B972; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1256) & 0xFFFFFFFF, $l46, 112);
$t279 = namespace\f69(($l7 + 1592) & 0xFFFFFFFF, 112, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t279, ($l7 + 1256) & 0xFFFFFFFF, 112);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B972:
$l6 = (namespace\__loadI64(0 + 1299352));
$l47 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l47 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1)))) | ($l6 & -4294967296));
namespace\f150($l54, ($l54) ? ((($l8 === 0)) ? $l44 : 0) : $l44, $l8);
namespace\__storeI6432(0 + 1299352, $l6);
namespace\f150(0, 0, 0);
namespace\__storeI64($l7 + 648, (namespace\__loadI64($l7 + 1608)));
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1600)));
namespace\__storeI64($l7 + 632, (namespace\__loadI64($l7 + 1592)));
goto B843;
B895:
$t284 = namespace\__loadI32($l7 + 1656);
$t285 = namespace\__loadI64($l7 + 1672);
namespace\f150($t284, 0, $t285);
$l8 = (namespace\__loadI64($l7 + 1640));
$l47 = (namespace\__loadI64($l7 + 1632));
$l6 = $l47;
$l54 = (namespace\__loadI32($l7 + 1624));
$l46 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B1011; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 688) & 0xFFFFFFFF, $l46, 112);
$t290 = namespace\f69(($l7 + 632) & 0xFFFFFFFF, 112, 2727007945);
namespace\__copy($__bloodpdfEngineM, $t290, ($l7 + 688) & 0xFFFFFFFF, 112);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B1011:
$l6 = (namespace\__loadI64(0 + 1299352));
$l48 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1)))) | ($l6 & -4294967296));
namespace\f150($l54, ($l54) ? ((($l8 === 0)) ? $l47 : 0) : $l47, $l8);
namespace\__storeI6432(0 + 1299352, $l6);
B843:
$t292 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN)))) { goto B835; }
$l46 = (namespace\__loadI32($l0 + 2864));
B836:
$l59 = (namespace\__loadF64((($l46 + $l50) & 0xFFFFFFFF) + 808));
$t296 = namespace\f1665($l59);
$l58 = $l59 - $t296;
if (((((int)(((\abs($l58)) > (1.0E-5)))) === 0))) { goto B1040; }
$l59 = -$l58;
$l6 = 0;
$l46 = 0;
$l56 = (namespace\__loadI32($l7 + 636));
$l48 = (namespace\__loadI64($l7 + 648));
$l54 = (namespace\__loadI32($l7 + 632));
$l47 = (namespace\__loadI64($l7 + 640));
$l8 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 === $l6))) { goto B1057; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1039; }
if ((($l48 !== 0))) { goto B1064; }
namespace\__storeI64($l7 + 1384, 0);
namespace\__storeI64($l7 + 1376, $l8);
$l56 = 0;
namespace\__storeI32($l7 + 1372, 0);
namespace\__storeI32($l7 + 1368, $l54);
namespace\f528(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l48 = (namespace\__loadI64($l7 + 1384));
$l8 = (namespace\__loadI64($l7 + 1376));
$l54 = (namespace\__loadI32($l7 + 1368));
B1064:
F612::run(($l54 + $l46) & 0xFFFFFFFF, $l59, 0.0, $l27, $l24);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B1057:
namespace\__storeI64($l7 + 648, $l48);
namespace\__storeI64($l7 + 640, $l8);
namespace\__storeI32($l7 + 632, $l54);
namespace\__storeI32($l7 + 636, $l56);
namespace\__storeF64($l7 + 656, (namespace\__loadF64($l7 + 656)) - $l58);
B1040:
if (((($l57 & 1) === 0))) { goto B141; }
$t310 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t310 ^ \PHP_INT_MIN)))) { goto B1095; }
$t312 = namespace\__loadI32($l0 + 2864);
$t313 = namespace\__loadI32($l0 + 3464);
$t314 = namespace\__loadI32($l0 + 3468);
$t315 = namespace\__loadI32($l0 + 1584);
$t316 = namespace\__loadI64($l0 + 1592);
$t317 = namespace\__loadI32($l0 + 2840);
$l6 = (namespace\__loadI64($l0 + 2848));
F2409::run($l22, ($t312 + $l50) & 0xFFFFFFFF, $l19, $t313, $t314, $t315, $t316, (($l6 === 0)) ? 1299584 : $t317, $l6);
F518::run($l22, ($l7 + 632) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 656) & 0xFFFFFFFF);
if (($l53)) { goto B1111; }
$t320 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t320 ^ \PHP_INT_MIN)))) { goto B1109; }
$t322 = namespace\__loadI32($l0 + 2864);
F2410::run($l22, ($t322 + $l50) & 0xFFFFFFFF, ($l7 + 608) & 0xFFFFFFFF, (($l66 === 0)) ? 1299584 : $l65, $l66, $l23, $l18, $l27, $l24, $l3, $l4, $l5);
if ((($l67 === 0))) { goto B1110; }
namespace\f80($l65);
goto B1110;
B1111:
if ((($l67 === 0))) { goto B1124; }
namespace\f80($l65);
B1124:
$t325 = namespace\__loadI32($l7 + 608);
$t326 = namespace\__loadI64($l7 + 624);
namespace\f150($t325, 0, $t326);
B1110:
$t327 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t327 ^ \PHP_INT_MIN)))) { goto B1133; }
F1482::run($l22);
F2411::run($l0, $l4, $l5);
$l55 = (namespace\__loadI32($l0 + 3036));
$l54 = (namespace\__loadI32($l0 + 3032));
$l6 = 0;
namespace\__storeI64($l22, 0);
$l8 = (namespace\__loadI64($l0 + 3040));
namespace\__storeI64($l22 + 8, 0);
$l61 = (namespace\__loadI64($l0 + 3048));
namespace\__storeI64($l22 + 16, 0);
$l56 = ($l54 + 4294966672) & 0xFFFFFFFF;
$l47 = (namespace\__loadI64($l0 + 3424));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l46 = ($l56 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B1159; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 624) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 25))) { continue 1; }
break;
}
$l48 = (namespace\__loadI64($l46 + 144));
$t338 = namespace\__loadI64($l46 + 136);
$t339 = namespace\__loadI64($l46 + 160);
$t340 = namespace\__loadI64($l46 + 184);
$t341 = namespace\__loadI64($l46 + 208);
$l48 = namespace\__add64($l47, (namespace\__add64((namespace\__add64((namespace\__add64(((($l48 < -6917529027641081856)) ? (((($l48 >> 56) & 255)) & 31) : $t338), ($t339 << (1 & 63)))), ($t340 << (3 & 63)))), ($t341 << (2 & 63)))));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B1158; }
namespace\f45(947870388, 410);
namespace\__trap();
B1159:
namespace\__zero24($l29);
$l6 = (namespace\__loadI64($l0 + 3064));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1157; }
$l46 = (namespace\__loadI32($l0 + 3056));
if ((((namespace\__loadI64($l0 + 3072)) !== 0))) { goto B1192; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F487::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 3056, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B1192:
$l46 = ($l46 + ((($l49 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 1))) { goto B1211; }
F2412::run($l46);
B1211:
namespace\__storeI328($l46, 1);
namespace\__storeI64($l46 + 1, (namespace\__loadI64($l7 + 317)));
namespace\__storeI64($l46 + 9, (namespace\__loadI64($l7 + 325)));
namespace\__storeI64($l46 + 17, (namespace\__loadI64($l7 + 333)));
namespace\__storeI64($l46 + 24, (namespace\__loadI64($l7 + 340)));
namespace\__fill($__bloodpdfEngineM, ($l46 + 32) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l46 + 152, 1);
namespace\__storeI64($l46 + 144, 0);
namespace\__storeI64($l46 + 104, 0);
namespace\__storeI64($l46 + 96, $l61);
namespace\__storeI64($l46 + 88, $l8);
namespace\__storeI32($l46 + 84, $l55);
namespace\__storeI32($l46 + 80, $l54);
namespace\__storeI64($l46 + 112, 0);
namespace\__storeI64($l46 + 120, 0);
namespace\__storeI3216($l46 + 164, 0);
namespace\__storeI328($l46 + 160, 0);
namespace\__storeF64($l46 + 136, $l51);
namespace\__storeF64($l46 + 128, $l52);
goto B140;
B1158:
namespace\__storeI64($l0 + 3424, $l48);
$l47 = $l48;
continue 1;
B1157:
break;
}
namespace\f48(947870388, 435);
namespace\__trap();
B1133:
namespace\f48(947870388, 387);
namespace\__trap();
B1109:
namespace\f48(947870388, 369);
namespace\__trap();
B1095:
namespace\f48(947870388, 332);
namespace\__trap();
B1039:
namespace\f48(947870388, 310);
namespace\__trap();
B835:
namespace\f48(947870388, 291);
namespace\__trap();
B827:
namespace\f48(947870388, 253);
namespace\__trap();
B762:
namespace\f48(947870388, 216);
namespace\__trap();
B698:
namespace\f48(947870388, 165);
namespace\__trap();
B659:
namespace\f48(947870388, 158);
namespace\__trap();
B442:
namespace\f48(1915478004, 57);
namespace\__trap();
B441:
namespace\f48(1915478004, 47);
namespace\__trap();
B440:
namespace\f48(1915478004, 37);
namespace\__trap();
B439:
namespace\f48(1915478004, 27);
namespace\__trap();
B438:
namespace\f48(1915478004, 27);
namespace\__trap();
B402:
namespace\f48(947870388, 139);
namespace\__trap();
B364:
namespace\f48(947870388, 121);
namespace\__trap();
B249:
namespace\f48(522868214, 182);
namespace\__trap();
B248:
namespace\f45(522868214, 87);
namespace\__trap();
B247:
namespace\f48(522868214, 70);
namespace\__trap();
B246:
namespace\f48(522868214, 33);
namespace\__trap();
B233:
namespace\f48(947870388, 103);
namespace\__trap();
B143:
namespace\f45(947870388, 58);
namespace\__trap();
B142:
namespace\f48(947870388, 48);
namespace\__trap();
B141:
if (($l45)) { goto B1324; }
$l6 = (namespace\__loadI64($l0 + 3112));
if (((((int)(($l6 === 0))) === 0))) { goto B1323; }
goto B1322;
B1324:
F498::run($l0, $l3);
goto B1322;
B1323:
$l46 = (namespace\__loadI32($l0 + 3104));
if ((((namespace\__loadI64($l0 + 3120)) !== 0))) { goto B1338; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F776::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 3104, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B1338:
namespace\__storeI32($l0 + 656, (F68::run($l3)));
$l71 = (F96::run(($l46 + 280) & 0xFFFFFFFF));
namespace\__storeI328($l46 + 273, 0);
namespace\__storeI32($l46 + 264, $l71);
$t368 = namespace\__loadI328U($l0 + 272);
$t369 = namespace\__loadI328U($l46 + 864);
namespace\__storeI328($l46 + 272, ($t368 | $t369) & 1);
if ((((namespace\__loadI64($l46 + 56)) === 0))) { goto B1366; }
namespace\__storeI64($l46 + 56, 0);
B1366:
namespace\__storeI64($l46 + 8, 0);
namespace\__storeI64($l46, 4607182418800017408);
namespace\__storeI64($l46 + 16, 0);
namespace\__storeI64($l46 + 32, 0);
namespace\__storeI64($l46 + 24, 4607182418800017408);
namespace\__storeI64($l46 + 40, 0);
if ((((namespace\__loadI64($l46 + 248)) === 0))) { goto B1378; }
namespace\__storeI64($l46 + 248, 0);
B1378:
F408::run($l21);
namespace\__fill($__bloodpdfEngineM, $l21, 0, 59);
if ((((namespace\__loadI64($l0 + 640)) === 0))) { goto B1321; }
namespace\__storeI64($l0 + 640, 0);
goto B1321;
B1322:
$l71 = 0;
B1321:
$t376 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t376 ^ \PHP_INT_MIN)))) { goto B1396; }
$t378 = namespace\__loadI32($l0 + 2864);
$t379 = namespace\__loadI32($l0 + 3464);
$t380 = namespace\__loadI32($l0 + 3468);
$t381 = namespace\__loadI32($l0 + 1584);
$t382 = namespace\__loadI64($l0 + 1592);
$t383 = namespace\__loadI32($l0 + 2840);
$l6 = (namespace\__loadI64($l0 + 2848));
F2409::run($l22, ($t378 + $l50) & 0xFFFFFFFF, $l19, $t379, $t380, $t381, $t382, (($l6 === 0)) ? 1299584 : $t383, $l6);
$t385 = namespace\__loadI32($l7 + 632);
$l72 = (namespace\__loadI64($l7 + 640));
$l46 = (($l72 === 0)) ? 1299584 : $t385;
$t387 = namespace\__loadI32($l0 + 2840);
$l6 = (namespace\__loadI64($l0 + 2848));
if (((F1724::run($l46, $l72, $l23, (($l6 === 0)) ? 1299584 : $t387, $l6, 0)) & 1)) { goto B1395; }
namespace\__storeI64($l42, 0);
namespace\__storeI64($l42 + 8, 0);
namespace\__storeI32($l42 + 16, 0);
namespace\__storeI64($l7 + 352, 0);
namespace\__storeI64($l7 + 360, 0);
namespace\__storeI64($l7 + 368, 0);
namespace\__storeI64($l7 + 376, -4436860832214679552);
$t391 = namespace\__loadI32($l0 + 2840);
$l6 = (namespace\__loadI64($l0 + 2848));
$l46 = (F1725::run($l46, $l72, $l23, (($l6 === 0)) ? 1299584 : $t391, $l6, $l27, $l3, ($l7 + 352) & 0xFFFFFFFF, 0));
$t394 = namespace\__loadI32($l7 + 352);
$t395 = namespace\__loadI64($l7 + 368);
F1726::run($t394, $t395);
if (($l46 & 1)) { goto B1395; }
$l73 = (\is_int($v64 = $l72 + -1) ? $v64 : namespace\__add64($l72, -1));
$l48 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l48 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B1441; }
$l74 = (namespace\__loadI64($l7 + 640));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B1445; }
$l75 = (namespace\__loadI32($l7 + 632));
$l56 = ($l48 & 0xFFFFFFFF);
$l76 = (($l56 * 112) & 0xFFFFFFFF);
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
$t401 = namespace\__loadI32($l0 + 1584);
$t402 = namespace\__loadI64($l0 + 1592);
if (((((F2413::run($l46, $t401, $t402)) & 1) === 0))) { goto B1444; }
$l8 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
$l47 = (\is_int($v64 = $l74 + -1) ? $v64 : namespace\__add64($l74, -1));
$l55 = ($l46 + 218) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64($l46 + 8));
$l62 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l54 = $l55;
$l6 = $l8;
$l44 = $l62;
if ((($l44 !== $l73))) { goto B1471; }
$l44 = $l73;
$l62 = $l72;
goto B1440;
B1471:
if ((($l44 === $l47))) { goto B1466; }
$l58 = (namespace\__loadF64((($l75 + ((($l56 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
$l62 = (\is_int($v64 = $l44 + 1) ? $v64 : namespace\__add64($l44, 1));
$l56 = ($l62 & 0xFFFFFFFF);
$l46 = ($l75 + ((($l56 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46 + 106)) !== 10))) { goto B1485; }
if ((((namespace\__loadI32($l46 + 92)) !== 4294967295))) { goto B1485; }
if (((namespace\__loadI3216U($l46 + 104)))) { goto B1485; }
$t415 = namespace\__loadI32($l46 + 84);
$l63 = ($l75 + (namespace\__mul32((($l44 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t416 = namespace\__loadI32($l63 + 84);
if ((($t415 !== $t416))) { goto B1485; }
$l8 = (namespace\__loadI64($l46 + 40));
$t419 = namespace\__loadI64($l63 + 40);
if ((($l8 !== $t419))) { goto B1485; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l55 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B1484; }
$l57 = ((namespace\__loadI32($l46 + 32)) + $l55) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l57 + 22) & 0xFFFFFFFF))) !== 11))) { goto B1485; }
if ((((namespace\__loadI64((($l57 + 4294967252) & 0xFFFFFFFF))) !== 0))) { goto B1485; }
if ((((namespace\__loadI32((($l57 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B1485; }
$l53 = ((namespace\__loadI32($l63 + 32)) + $l55) & 0xFFFFFFFF;
$l55 = ($l55 + 112) & 0xFFFFFFFF;
$t430 = namespace\__loadI32($l57);
$t431 = namespace\__loadI32($l53);
if ((($t430 === $t431))) { continue 1; }
break;
}
B1485:
$t433 = namespace\__loadI32($l0 + 1584);
$t434 = namespace\__loadI64($l0 + 1592);
if (((((F2413::run($l46, $t433, $t434)) & 1) === 0))) { goto B1483; }
B1484:
$l58 = $l59 + $l58;
$l8 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l55 = ($l54 + 112) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64($l46 + 8));
if ((($l59 >= ($l58 + (-0.01))))) { continue 1; }
B1483:
break;
}
if ((((namespace\__loadI328U($l46 + 106)) !== 10))) { goto B1440; }
$l8 = ((($l6 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN))) ? $l72 : $l6;
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN))) ? $l74 : $l6;
$l47 = ((($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l62))) { goto B1562; }
if ((($l6 === $l62))) { goto B1561; }
if (((((((namespace\__loadI328U($l54)) + 4294967289) & 0xFFFFFFFF) & 255) <= 3))) { goto B1560; }
$l47 = $l62;
B1562:
F2414::run($l0, ($l7 + 632) & 0xFFFFFFFF, $l48, $l47, $l52, $l51, $l3, $l4, $l5, ($l7 + 656) & 0xFFFFFFFF);
$l48 = $l47;
continue 2;
B1561:
namespace\f48(947870388, 632);
namespace\__trap();
B1560:
$l54 = ($l54 + 112) & 0xFFFFFFFF;
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : namespace\__add64($l62, 1));
continue 1;
}
B1466:
namespace\f48(947870388, 569);
namespace\__trap();
B1445:
namespace\f48(947870388, 538);
namespace\__trap();
B1444:
$l53 = (namespace\__loadI328U($l46 + 106));
$t446 = $l53;
if ($t446 === 0) { goto B1597; } elseif ($t446 === 1) { goto B1593; } elseif ($t446 === 2) { goto B1593; } elseif ($t446 === 3) { goto B1597; } elseif ($t446 === 4) { goto B1593; } elseif ($t446 === 5) { goto B1593; } elseif ($t446 === 6) { goto B1593; } elseif ($t446 === 7) { goto B1596; } elseif ($t446 === 8) { goto B1596; } elseif ($t446 === 9) { goto B1596; } elseif ($t446 === 10) { goto B1596; } else { goto B1593; }
B1597:
$t447 = namespace\__loadI32((($l46 + 92) & 0xFFFFFFFF));
$t448 = namespace\__loadI32($l0 + 2840);
$l8 = (namespace\__loadI64($l0 + 2848));
$l55 = (($l8 === 0)) ? 1299584 : $t448;
if (((F2007::run($t447, $l55, $l8)) & 1)) { goto B1593; }
$t452 = namespace\__loadI64($l0 + 1592);
$l54 = (namespace\__loadI32($l46 + 84));
if ((!(($l54 ^ \PHP_INT_MIN) < ($t452 ^ \PHP_INT_MIN)))) { goto B1595; }
$l54 = ((namespace\__loadI32($l0 + 1584)) + ((($l54 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F2415::run($l54)) & 1) === 0))) { goto B1593; }
if (((namespace\__loadI328U((($l54 + 3051) & 0xFFFFFFFF))))) { goto B1593; }
if ((((namespace\__loadF64($l54 + 2720)) > (0.0)))) { goto B1593; }
if ((((namespace\__loadF64($l54 + 2736)) > (0.0)))) { goto B1593; }
if ((((namespace\__loadF64($l54 + 2752)) > (0.0)))) { goto B1593; }
if ((((namespace\__loadF64($l54 + 2768)) > (0.0)))) { goto B1593; }
if (((F149::run($l54)) & 1)) { goto B1593; }
$t470 = namespace\__loadI64($l46 + 40);
$l6 = (\is_int($v64 = $t470 + 1) ? $v64 : namespace\__add64($t470, 1));
$l57 = (namespace\__loadI32($l0 + 1632));
$l56 = 106;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B1592; }
$l54 = ((namespace\__loadI32($l46 + 32)) + $l56) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l54)) !== 3))) { goto B1649; }
if ((((namespace\__loadI64((($l54 + 4294967230) & 0xFFFFFFFF))) !== 0))) { goto B1649; }
if ((((namespace\__loadI32((($l54 + 4294967274) & 0xFFFFFFFF))) !== $l57))) { goto B1649; }
$l56 = ($l56 + 112) & 0xFFFFFFFF;
if (((((F2007::run((namespace\__loadI32((($l54 + 4294967282) & 0xFFFFFFFF))), $l55, $l8)) & 1) === 0))) { continue 1; }
B1649:
break;
}
if ((((($l53 + 4294967289) & 0xFFFFFFFF) > 3))) { goto B1593; }
B1596:
$l47 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
$l8 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l47;
if ((($l72 !== $l6))) { goto B1677; }
$l6 = $l72;
goto B1674;
B1677:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B1594; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((((((namespace\__loadI328U((($l46 + 218) & 0xFFFFFFFF))) + 4294967289) & 0xFFFFFFFF) & 255) <= 3))) { goto B1687; }
$l6 = $l8;
goto B1674;
B1687:
$l47 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
if (($addr = $l0 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((((F2413::run($l46, $t488, $t489)) & 1) === 0))) { continue 1; }
break;
}
B1674:
F2414::run($l0, ($l7 + 632) & 0xFFFFFFFF, $l48, $l6, $l52, $l51, $l3, $l4, $l5, ($l7 + 656) & 0xFFFFFFFF);
$l48 = $l6;
continue 1;
B1595:
namespace\f48(197464832, 19);
namespace\__trap();
B1594:
namespace\f48(947870388, 760);
namespace\__trap();
B1593:
F703::run(($l7 + 688) & 0xFFFFFFFF, 0, 0);
if (((((int)(((namespace\__loadI64($l7 + 648)) === 0))) === 0))) { goto B1717; }
namespace\__store24($l7 + 1368, 0, $l74, $l75);
namespace\f528(($l7 + 1368) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 636, 0);
namespace\__storeI64($l7 + 648, (namespace\__loadI64($l7 + 1384)));
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1376)));
$l75 = (namespace\__loadI32($l7 + 1368));
namespace\__storeI32($l7 + 632, $l75);
B1717:
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 496) & 0xFFFFFFFF, $l46, 112);
namespace\__copy($__bloodpdfEngineM, $l46, ($l7 + 688) & 0xFFFFFFFF, 112);
F775::run($l22, ($l7 + 496) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 656) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l0 + 3040)) ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B1591; }
F2411::run($l0, $l4, $l5);
F2404::run($l0, $l52, $l51);
goto B1591;
B1592:
if ((((namespace\__loadI64($l0 + 3040)) === 0))) { goto B1746; }
F2404::run($l0, $l52, $l51);
B1746:
F2403::run($l0, $l46, $l52, $l51, $l3, ($l7 + 656) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l46 + 40));
$l6 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B1757; }
$t503 = namespace\__loadI64($l46 + 40);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t503 ^ \PHP_INT_MIN)))) { goto B1590; }
$t505 = namespace\__loadI32($l46 + 32);
F2403::run($l0, ($t505 + $l54) & 0xFFFFFFFF, $l52, $l51, $l3, ($l7 + 656) & 0xFFFFFFFF);
$l54 = ($l54 + 112) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B1757:
if ((((namespace\__loadI64($l7 + 648)) !== 0))) { goto B1772; }
namespace\__store24($l7 + 1368, 0, $l74, $l75);
namespace\f528(($l7 + 1368) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 636, 0);
namespace\__storeI64($l7 + 648, (namespace\__loadI64($l7 + 1384)));
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 1376)));
$l75 = (namespace\__loadI32($l7 + 1368));
namespace\__storeI32($l7 + 632, $l75);
B1772:
$l46 = ($l75 + $l76) & 0xFFFFFFFF;
$t511 = namespace\__loadI32($l46 + 32);
$t512 = namespace\__loadI64($l46 + 40);
$t513 = namespace\__loadI64($l46 + 48);
namespace\f150($t511, $t512, $t513);
namespace\__zero24($l46 + 32);
B1591:
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
continue 1;
B1590:
namespace\f48(947870388, 726);
namespace\__trap();
B1441:
$t514 = namespace\__loadI32($l7 + 632);
$t515 = namespace\__loadI64($l7 + 640);
$t516 = namespace\__loadI64($l7 + 648);
namespace\f150($t514, $t515, $t516);
$l61 = (namespace\__loadI64($l7 + 616));
goto B1394;
B1440:
if ((((namespace\__loadI64($l0 + 3040)) === 0))) { goto B1813; }
F2404::run($l0, $l52, $l51);
B1813:
$l77 = ((($l74 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l74;
$l70 = ((($l48 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l48;
$l61 = 0;
$l8 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== $l70))) { goto B1825; }
$l78 = (\is_int($v64 = $l70 - $l48) ? $v64 : namespace\__sub64($l70, $l48));
$l79 = (\is_int($v64 = $l77 - $l48) ? $v64 : namespace\__sub64($l77, $l48));
$l56 = ((($l75 + $l76) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l47 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l47 !== $l61))) { goto B1836; }
$l6 = $l48;
goto B1833;
B1836:
$l80 = (\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1));
$l54 = namespace\__mul32((($l47 & 0xFFFFFFFF)), 112);
$l6 = $l78;
$l8 = $l79;
$l46 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B1849; }
$l47 = $l80;
continue 2;
B1849:
if ((($l8 === 0))) { goto B1832; }
$t524 = namespace\__loadI64((($l46 + 8) & 0xFFFFFFFF));
if ((!(($l47 ^ \PHP_INT_MIN) < ($t524 ^ \PHP_INT_MIN)))) { goto B1857; }
$t526 = namespace\__loadI32($l46);
F2403::run($l0, ($t526 + $l54) & 0xFFFFFFFF, $l52, $l51, $l3, ($l7 + 656) & 0xFFFFFFFF);
B1857:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1833:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l70))) { goto B1875; }
if ((($l6 === $l77))) { goto B1878; }
$l8 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__fill($__bloodpdfEngineM, ($l7 + 1368) & 0xFFFFFFFF, 0, 37);
namespace\__fill($__bloodpdfEngineM, ($l7 + 1256) & 0xFFFFFFFF, 0, 37);
$l53 = ($l75 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l53 + 40));
$l54 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B1874; }
$l46 = ((namespace\__loadI32($l53 + 32)) + $l54) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64((($l46 + 4294967228) & 0xFFFFFFFF)));
if ((($l59 <= (0.0)))) { goto B1892; }
$l81 = (namespace\__loadF64((($l46 + 4294967236) & 0xFFFFFFFF)));
if ((($l81 <= (0.0)))) { goto B1892; }
$t536 = namespace\__loadI64($l0 + 1592);
$l56 = (namespace\__loadI32($l46));
if ((!(($l56 ^ \PHP_INT_MIN) < ($t536 ^ \PHP_INT_MIN)))) { goto B1903; }
$l82 = (namespace\__loadF64((($l46 + 4294967220) & 0xFFFFFFFF)));
$l58 = (namespace\__loadF64((($l46 + 4294967212) & 0xFFFFFFFF)));
$l46 = ((namespace\__loadI32($l0 + 1584)) + ((($l56 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1867::run(($l7 + 1736) & 0xFFFFFFFF, ($l46 + 2720) & 0xFFFFFFFF);
F1867::run(($l7 + 1720) & 0xFFFFFFFF, ($l46 + 2736) & 0xFFFFFFFF);
F1867::run(($l7 + 1704) & 0xFFFFFFFF, ($l46 + 2752) & 0xFFFFFFFF);
F1867::run(($l7 + 1688) & 0xFFFFFFFF, ($l46 + 2768) & 0xFFFFFFFF);
$l55 = 0;
$l56 = 0;
$l83 = (namespace\__loadF64($l7 + 1736));
$l84 = (int)(($l83 > (0.0)));
if ((($l84 === 0))) { goto B1921; }
$l56 = 0;
if (((((namespace\__loadI328U($l7 + 1748)) & 255) !== 2))) { goto B1921; }
$l56 = (int)(((namespace\__loadI328U($l7 + 1747)) !== 0));
B1921:
$l85 = (namespace\__loadF64($l7 + 1704));
$l86 = (int)(($l85 > (0.0)));
if ((($l86 === 0))) { goto B1934; }
if (((((namespace\__loadI328U($l7 + 1716)) & 255) !== 2))) { goto B1934; }
$l55 = (int)(((namespace\__loadI328U($l7 + 1715)) !== 0));
B1934:
$l57 = 0;
$l46 = 0;
$l87 = (namespace\__loadF64($l7 + 1688));
$l63 = (int)(($l87 > (0.0)));
if ((($l63 === 0))) { goto B1948; }
$l46 = 0;
if (((((namespace\__loadI328U($l7 + 1700)) & 255) !== 2))) { goto B1948; }
$l46 = (int)(((namespace\__loadI328U($l7 + 1699)) !== 0));
B1948:
$l88 = (namespace\__loadF64($l7 + 1720));
$l60 = (int)(($l88 > (0.0)));
if ((($l60 === 0))) { goto B1961; }
if (((((namespace\__loadI328U($l7 + 1732)) & 255) !== 2))) { goto B1961; }
$l57 = (int)(((namespace\__loadI328U($l7 + 1731)) !== 0));
B1961:
if ((($l56 | $l55) | $l46)) { goto B1973; }
if ((($l57 === 0))) { goto B1892; }
B1973:
$l59 = $l58 + $l59;
$l89 = $l58 + ($l87 * (-0.5));
$l58 = (namespace\f1665(($l63) ? $l89 : $l58));
if ((($l60 === 0))) { goto B1984; }
$t566 = namespace\f1665($l59 + ($l88 * (-0.5)));
$l90 = $l88 + $t566;
goto B1983;
B1984:
$l90 = (namespace\f1665($l59));
B1983:
if ((($l56 === 0))) { goto B1994; }
$t569 = namespace\f1665($l82 + ($l83 * (-0.5)));
F2150::run($l0, ($l7 + 1368) & 0xFFFFFFFF, $l58, $t569, $l90, $l83, $l40, $l51);
B1994:
if ((($l55 === 0))) { goto B2000; }
$t571 = namespace\f1665(($l82 + $l81) + ($l85 * (-0.5)));
F2150::run($l0, ($l7 + 1256) & 0xFFFFFFFF, $l58, $t571, $l90, $l85, $l39, $l51);
B2000:
if (((($l46 | $l57) !== 1))) { goto B1892; }
$l81 = $l82 + $l81;
$l58 = (namespace\f1665(($l84) ? ($l82 + ($l83 * (-0.5))) : $l82));
if ((($l86 === 0))) { goto B2012; }
$t575 = namespace\f1665($l81 + ($l85 * (-0.5)));
$l82 = $l85 + $t575;
goto B2011;
B2012:
$l82 = (namespace\f1665($l81));
B2011:
$l82 = $l82 - $l58;
if (((((int)(($l82 > (0.0)))) === 0))) { goto B1892; }
if ((($l46 === 0))) { goto B2025; }
namespace\__storeF64($l7 + 1648, $l82);
namespace\__storeF64($l7 + 1640, $l87);
namespace\__storeF64($l7 + 1632, $l58);
namespace\__storeF64($l7 + 1624, (namespace\f1665($l89)));
F2148::run($l0, ($l7 + 1624) & 0xFFFFFFFF, $l38, $l51);
B2025:
if ((($l57 === 0))) { goto B1892; }
namespace\__storeF64($l7 + 1616, $l82);
namespace\__storeF64($l7 + 1608, $l88);
namespace\__storeF64($l7 + 1600, $l58);
namespace\__storeF64($l7 + 1592, (namespace\f1665($l59 + ($l88 * (-0.5)))));
F2148::run($l0, ($l7 + 1592) & 0xFFFFFFFF, $l37, $l51);
goto B1892;
B1903:
namespace\f48(2043122376, 177);
namespace\__trap();
B1892:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l54 = ($l54 + 112) & 0xFFFFFFFF;
continue 1;
}
B1878:
namespace\f48(2043122376, 142);
namespace\__trap();
B1875:
$l54 = ($l76 + 32) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l7 + 648));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l44 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B2060; }
if ((!(($l48 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B2059; }
if ((($l6 !== 0))) { goto B2067; }
namespace\__store24($l7 + 1368, 0, $l74, $l75);
namespace\f528(($l7 + 1368) & 0xFFFFFFFF, $l74, $l74, 1895740777);
namespace\__storeI32($l7 + 636, 0);
$l6 = (namespace\__loadI64($l7 + 1384));
$l74 = (namespace\__loadI64($l7 + 1376));
$l75 = (namespace\__loadI32($l7 + 1368));
B2067:
$l46 = ($l75 + $l54) & 0xFFFFFFFF;
$t589 = namespace\__loadI32($l46);
$t590 = namespace\__loadI64($l46 + 8);
$t591 = namespace\__loadI64($l46 + 16);
namespace\f150($t589, $t590, $t591);
namespace\__zero24($l46);
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
$l54 = ($l54 + 112) & 0xFFFFFFFF;
continue 1;
}
B2060:
namespace\__storeI64($l7 + 648, $l6);
namespace\__storeI64($l7 + 640, $l74);
namespace\__storeI32($l7 + 632, $l75);
$l48 = $l62;
continue 3;
B2059:
namespace\f48(947870388, 673);
namespace\__trap();
B1874:
F2151::run($l0, ($l7 + 1368) & 0xFFFFFFFF, $l51);
F2151::run($l0, ($l7 + 1256) & 0xFFFFFFFF, $l51);
$l6 = $l8;
continue 1;
}
B1832:
namespace\f48(2043122376, 116);
namespace\__trap();
B1825:
if ((($l8 === $l77))) { goto B2117; }
$t593 = namespace\__loadI64($l0 + 1592);
$l55 = ($l75 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l46 = (namespace\__loadI32($l55 + 84));
if ((!(($l46 ^ \PHP_INT_MIN) < ($t593 ^ \PHP_INT_MIN)))) { goto B2116; }
$l6 = (namespace\__loadI64($l55 + 40));
$l54 = (int)((($l61 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$l46 = ((namespace\__loadI32($l0 + 1584)) + ((($l46 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l46 + 3051) & 0xFFFFFFFF))) === 0))) { goto B2129; }
F1625::run(($l7 + 1656) & 0xFFFFFFFF, $l55);
F2148::run($l0, ($l7 + 1656) & 0xFFFFFFFF, ($l46 + 3048) & 0xFFFFFFFF, $l51);
B2129:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l61 = ($l54) ? $l6 : $l61;
$l46 = 0;
namespace\__fill($__bloodpdfEngineM, ($l7 + 688) & 0xFFFFFFFF, 0, 37);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B2114; }
$t601 = namespace\__loadI64($l0 + 1592);
$l56 = ((namespace\__loadI32($l55 + 32)) + $l46) & 0xFFFFFFFF;
$l54 = (namespace\__loadI32((($l56 + 84) & 0xFFFFFFFF)));
if ((!(($l54 ^ \PHP_INT_MIN) < ($t601 ^ \PHP_INT_MIN)))) { goto B2115; }
$l54 = ((namespace\__loadI32($l0 + 1584)) + ((($l54 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l54 + 3051) & 0xFFFFFFFF))) === 0))) { goto B2153; }
F1625::run(($l7 + 1368) & 0xFFFFFFFF, $l56);
$l59 = (namespace\__loadF64($l7 + 1368));
$t609 = namespace\__loadF64($l7 + 1376);
$t610 = namespace\__loadF64($l7 + 1384);
$t611 = namespace\__loadF64($l7 + 1392);
F2150::run($l0, ($l7 + 688) & 0xFFFFFFFF, $l59, $t609, $l59 + $t610, $t611, ($l54 + 3048) & 0xFFFFFFFF, $l51);
B2153:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 112) & 0xFFFFFFFF;
continue 1;
}
B2117:
namespace\f48(2043122376, 18);
namespace\__trap();
B2116:
namespace\f48(2043122376, 35);
namespace\__trap();
B2115:
namespace\f48(2043122376, 71);
namespace\__trap();
B2114:
F2151::run($l0, ($l7 + 688) & 0xFFFFFFFF, $l51);
continue 1;
}
break;
}
B1396:
namespace\f48(947870388, 480);
namespace\__trap();
B1395:
F518::run($l22, ($l7 + 632) & 0xFFFFFFFF, $l23, $l18, $l27, $l24, $l3, $l4, $l5, ($l7 + 656) & 0xFFFFFFFF);
B1394:
if ((($l61 === 0))) { goto B2206; }
$t613 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t613 ^ \PHP_INT_MIN)))) { goto B2204; }
$t615 = namespace\__loadI32($l0 + 2864);
F2410::run($l22, ($t615 + $l50) & 0xFFFFFFFF, ($l7 + 608) & 0xFFFFFFFF, (($l66 === 0)) ? 1299584 : $l65, $l66, $l23, $l18, $l27, $l24, $l3, $l4, $l5);
if ((($l67 === 0))) { goto B2205; }
namespace\f80($l65);
goto B2205;
B2206:
if ((($l67 === 0))) { goto B2219; }
namespace\f80($l65);
B2219:
$t618 = namespace\__loadI32($l7 + 608);
$t619 = namespace\__loadI64($l7 + 624);
namespace\f150($t618, 0, $t619);
B2205:
$t620 = namespace\__loadI64($l0 + 2872);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t620 ^ \PHP_INT_MIN)))) { goto B2203; }
F1482::run($l22);
F2411::run($l0, $l4, $l5);
F2404::run($l0, $l52, $l51);
if (($l45)) { goto B2237; }
F402::run(0, 0, 0);
$t623 = namespace\__loadI64($l0 + 3016);
$l6 = (\is_int($v64 = $t623 + 1) ? $v64 : namespace\__add64($t623, 1));
$l46 = ((namespace\__loadI32($l0 + 3008)) + 60) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B2236; }
$l54 = (namespace\__loadI32($l46));
$l46 = ($l46 + 64) & 0xFFFFFFFF;
if ((($l54 !== $l49))) { continue 1; }
break;
}
$l46 = 1;
goto B2235;
B2237:
$t628 = namespace\__loadI64($l0 + 2872);
if (((($l41 ^ \PHP_INT_MIN) < ($t628 ^ \PHP_INT_MIN)))) { goto B2234; }
namespace\f48(947870388, 1051);
namespace\__trap();
B2236:
$l46 = (namespace\__loadI328U($l0 + 3503));
B2235:
$l6 = (namespace\__loadI64($l0 + 3112));
if ((($l6 === 0))) { goto B140; }
namespace\__storeI3216($l7 + 349, 257);
namespace\__storeI328($l7 + 351, $l46 & 1);
$l56 = (namespace\__loadI328U($l0 + 3501));
namespace\__storeI328($l7 + 348, $l56);
$l46 = (namespace\__loadI32($l0 + 3104));
if ((((namespace\__loadI64($l0 + 3120)) !== 0))) { goto B2280; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F776::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 3104, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B2280:
F407::run($l21, $l20);
F403::run($l46);
if ((((namespace\__loadI328U($l46 + 272)) !== 1))) { goto B2301; }
$l6 = (namespace\__loadI64($l46 + 48));
namespace\__storeI64($l46 + 48, 0);
$l8 = (namespace\__loadI64($l46 + 56));
namespace\__storeI64($l46 + 56, 0);
$l47 = (namespace\__loadI64($l46 + 64));
namespace\__storeI64($l46 + 64, 0);
namespace\__storeI64($l7 + 704, $l47);
namespace\__storeI64($l7 + 696, $l8);
namespace\__storeI64($l7 + 688, $l6);
$l54 = ($l46 + 664) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l46 + 680)) === 0))) { goto B2318; }
namespace\f80((namespace\__loadI6432U($l54)));
B2318:
namespace\__storeI64($l54 + 16, (namespace\__loadI64($l7 + 704)));
namespace\__storeI64($l54 + 8, (namespace\__loadI64($l7 + 696)));
namespace\__storeI64($l54, (namespace\__loadI64($l7 + 688)));
namespace\__storeI328($l46 + 864, 1);
B2301:
$t651 = namespace\__loadI32($l0 + 632);
$l6 = (namespace\__loadI64($l0 + 640));
$l54 = (($l6 === 0)) ? 1299584 : $t651;
if (((($l56 & 1) === 0))) { goto B2338; }
F2236::run($l54, $l6, 0, ($l46 + 280) & 0xFFFFFFFF);
$l56 = (namespace\__loadI32($l46 + 308));
$l54 = (namespace\__loadI32($l46 + 304));
namespace\__storeI64($l46 + 304, 0);
$l6 = (namespace\__loadI64($l46 + 312));
namespace\__storeI64($l46 + 312, 0);
$l8 = (namespace\__loadI64($l46 + 320));
namespace\__storeI64($l46 + 320, 0);
F404::run(($l7 + 484) & 0xFFFFFFFF, $l46, $l71, 1, $l52, $l51, (($l6 === 0)) ? 1299584 : $l54, $l6, 1299584, 0, ($l7 + 348) & 0xFFFFFFFF, 1299584, 0);
if ((((namespace\__loadI64($l46 + 320)) === 0))) { goto B2354; }
namespace\f80((namespace\__loadI6432U((($l46 + 304) & 0xFFFFFFFF))));
B2354:
namespace\__storeI64($l46 + 320, $l8);
namespace\__storeI64($l46 + 312, $l6);
namespace\__storeI32($l46 + 308, $l56);
namespace\__storeI32($l46 + 304, $l54);
goto B2337;
B2338:
F404::run(($l7 + 484) & 0xFFFFFFFF, $l46, $l71, 1, $l52, $l51, $l54, $l6, 1299584, 0, ($l7 + 348) & 0xFFFFFFFF, 1299584, 0);
B2337:
$l61 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2202; }
$l86 = (namespace\__loadI32($l7 + 492));
$l45 = (namespace\__loadI32($l7 + 488));
$l65 = (namespace\__loadI32($l7 + 484));
$l46 = ((namespace\__loadI32($l0 + 2416)) + 911) & 0xFFFFFFFF;
$l84 = (namespace\__loadI32($l0 + 2864));
$l53 = ($l84 + $l50) & 0xFFFFFFFF;
$l75 = (namespace\__loadI328U($l53 + 916));
$l8 = (namespace\__loadI64($l0 + 2424));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== $l6))) { goto B2392; }
$l6 = $l8;
goto B2389;
B2392:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l54 = (namespace\__loadI328U($l46));
$l46 = ($l46 + 920) & 0xFFFFFFFF;
if ((($l54 !== 1))) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
B2389:
$l63 = ($l53 + 568) & 0xFFFFFFFF;
$l60 = (($l41 & 1) & 0xFFFFFFFF);
$l56 = (int)(($l41 === 0));
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2412; }
$l6 = (namespace\__loadI64($l53 + 584));
$t675 = namespace\__loadI64($l53 + 576);
$l46 = (int)(($l6 < -6917529027641081856));
$l47 = ($l46) ? (((($l6 >> 56) & 255)) & 31) : $t675;
$l55 = ($l47 & 0xFFFFFFFF);
$t676 = namespace\__loadI32($l53 + 568);
$l57 = ($l46) ? $l63 : $t676;
$l46 = (namespace\__loadI32($l0 + 3152));
$l48 = (namespace\__loadI64($l0 + 3160));
$l6 = 0;
$l76 = $l75 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === $l6))) { goto B2412; }
$l8 = (namespace\__loadI64((($l46 + 16) & 0xFFFFFFFF)));
$t681 = namespace\__loadI64((($l46 + 8) & 0xFFFFFFFF));
$l54 = (int)(($l8 < -6917529027641081856));
if ((((($l54) ? (((($l8 >> 56) & 255)) & 31) : $t681) !== $l47))) { goto B2433; }
if ((($l47 === 0))) { goto B2440; }
$t684 = namespace\__loadI32($l46);
if (((namespace\f21(($l54) ? $l46 : $t684, $l57, $l55)))) { goto B2433; }
B2440:
$t687 = namespace\__loadI328U((($l46 + 24) & 0xFFFFFFFF));
if ((($l56 ^ $t687) & 1)) { goto B2433; }
$t689 = namespace\__loadI328U((($l46 + 25) & 0xFFFFFFFF));
if ((($l60 === $t689))) { goto B2433; }
$t691 = namespace\__loadI328U((($l46 + 26) & 0xFFFFFFFF));
if ((($l76 === $t691))) { goto B2411; }
B2433:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l46 = ($l46 + 32) & 0xFFFFFFFF;
continue 1;
}
B2412:
$l46 = $l60 ^ 1;
$l6 = (namespace\__loadI64($l0 + 3136));
namespace\__copy($__bloodpdfEngineM, ($l7 + 688) & 0xFFFFFFFF, $l53, 568);
F2416::run(($l7 + 688) & 0xFFFFFFFF);
$t694 = namespace\f69($l17, 568, 3031297277);
namespace\__copy($__bloodpdfEngineM, $t694, ($l7 + 688) & 0xFFFFFFFF, 568);
$l8 = (namespace\__loadI64($l63 + 16));
namespace\__storeI64($l7 + 1384, $l8);
namespace\__storeI64($l7 + 1376, (namespace\__loadI64($l63 + 8)));
namespace\__storeI64($l7 + 1368, (namespace\__loadI64($l63)));
if ((($l8 > 0))) { goto B2478; }
if ((($l8 !== -5764607523034234880))) { goto B2477; }
B2478:
namespace\f115(($l7 + 1368) & 0xFFFFFFFF);
B2477:
namespace\__storeI328($l7 + 1394, $l75);
namespace\__storeI328($l7 + 1393, $l46);
namespace\__storeI328($l7 + 1392, $l56);
$l46 = (F247::run($l16, 32, 3031297277));
namespace\__storeI64($l46 + 24, (namespace\__loadI64($l7 + 1392)));
namespace\__storeI64($l46 + 16, (namespace\__loadI64($l7 + 1384)));
namespace\__storeI64($l46 + 8, (namespace\__loadI64($l7 + 1376)));
namespace\__storeI64($l46, (namespace\__loadI64($l7 + 1368)));
$l61 = (namespace\__loadI64($l0 + 2872));
$l84 = (namespace\__loadI32($l0 + 2864));
B2411:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2201; }
$l46 = ($l84 + $l50) & 0xFFFFFFFF;
$l59 = (namespace\__loadF64($l46 + 832));
$l58 = (namespace\__loadF64($l46 + 824));
$l82 = (namespace\__loadF64($l46 + 816));
$l81 = (namespace\__loadF64($l46 + 808));
$l54 = (namespace\__loadI328U($l46 + 916));
$l83 = (namespace\__loadF64($l46 + 880));
$l85 = (namespace\__loadF64($l46 + 872));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2521; }
namespace\__store24($l7 + 1368, 0, $l61, $l84);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l61, $l61, 1895740777);
$l84 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l8, $l84);
B2521:
$l46 = ($l84 + $l50) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 160, (namespace\__loadI64($l46 + 632)));
namespace\__storeI64($l7 + 152, (namespace\__loadI64($l46 + 624)));
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l46 + 616)));
namespace\__storeI64($l46 + 616, 0);
namespace\__storeI64($l46 + 624, 0);
namespace\__storeI64($l46 + 632, 0);
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2200; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2556; }
namespace\__store24($l7 + 1368, 0, $l8, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l8, $l46);
B2556:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l46 + 640));
namespace\__storeI64($l46 + 640, 0);
$l47 = (namespace\__loadI64($l46 + 648));
namespace\__storeI64($l46 + 648, 0);
$l48 = (namespace\__loadI64($l46 + 656));
namespace\__storeI64($l46 + 656, 0);
namespace\__storeI64($l36 + 16, $l48);
namespace\__storeI64($l36 + 8, $l47);
namespace\__storeI64($l36, $l8);
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2199; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2594; }
namespace\__store24($l7 + 1368, 0, $l8, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l8, $l46);
B2594:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l46 + 664));
namespace\__storeI64($l46 + 664, 0);
$l47 = (namespace\__loadI64($l46 + 672));
namespace\__storeI64($l46 + 672, 0);
$l48 = (namespace\__loadI64($l46 + 680));
namespace\__storeI64($l46 + 680, 0);
namespace\__storeI64($l35 + 16, $l48);
namespace\__storeI64($l35 + 8, $l47);
namespace\__storeI64($l35, $l8);
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2198; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2632; }
namespace\__store24($l7 + 1368, 0, $l8, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l8, $l46);
B2632:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l46 + 688));
namespace\__storeI64($l46 + 688, 0);
$l47 = (namespace\__loadI64($l46 + 696));
namespace\__storeI64($l46 + 696, 0);
$l48 = (namespace\__loadI64($l46 + 704));
namespace\__storeI64($l46 + 704, 0);
namespace\__storeI64($l34 + 16, $l48);
namespace\__storeI64($l34 + 8, $l47);
namespace\__storeI64($l34, $l8);
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2197; }
$l56 = ($l49 + 1) & 0xFFFFFFFF;
$l55 = ($l6 & 0xFFFFFFFF);
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2672; }
namespace\__store24($l7 + 1368, 0, $l8, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B2672:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l46 + 728)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l46 + 720)));
namespace\__storeI64($l33, (namespace\__loadI64($l46 + 712)));
namespace\__storeI64($l46 + 712, 0);
namespace\__storeI64($l46 + 720, 0);
namespace\__storeI64($l46 + 728, 0);
namespace\__fill($__bloodpdfEngineM, $l30, 0, 48);
$l46 = (namespace\f69($l15, 248, 1895740777));
namespace\__copy($__bloodpdfEngineM, $l46, ($l7 + 144) & 0xFFFFFFFF, 168);
namespace\__storeF64($l46 + 208, $l59);
namespace\__storeF64($l46 + 200, $l58);
namespace\__storeF64($l46 + 192, $l82);
namespace\__storeF64($l46 + 184, $l81);
namespace\__storeI328($l46 + 246, $l54);
namespace\__storeI3216($l46 + 244, $l55);
namespace\__storeI32($l46 + 240, $l56);
namespace\__storeI32($l46 + 236, $l45);
namespace\__storeI32($l46 + 232, $l65);
namespace\__storeF64($l46 + 224, $l83);
namespace\__storeF64($l46 + 216, $l85);
namespace\__storeF64($l46 + 176, $l51);
namespace\__storeF64($l46 + 168, $l52);
if ((($l86 === 0))) { goto B2718; }
$l46 = (namespace\f69($l14, 16, 1895740777));
namespace\__storeI32($l46 + 12, $l86);
namespace\__storeI32($l46 + 8, $l49);
namespace\__storeF64($l46, $l51);
B2718:
$l6 = (namespace\__loadI64($l0 + 2872));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2196; }
$l46 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B2733; }
namespace\__store24($l7 + 1368, 0, $l6, $l46);
F619::run(($l7 + 1368) & 0xFFFFFFFF, $l6, $l6, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l6 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l7 + 1384)), $l6, $l46);
B2733:
$l46 = ($l46 + $l50) & 0xFFFFFFFF;
$t778 = namespace\__loadI32($l46 + 320);
$t779 = namespace\__loadI64($l46 + 328);
$t780 = namespace\__loadI64($l46 + 336);
F243::run($t778, $t779, $t780);
namespace\__zero24($l46 + 320);
goto B140;
B2234:
$l46 = 1;
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2864)) + $l50) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF))) === 0))) === 0))) { goto B2763; }
$l46 = (F296::run($l13));
B2763:
$l55 = (namespace\__loadI328U($l0 + 3501));
namespace\__storeI64($l7 + 1368, 0);
namespace\__storeI64($l7 + 1376, 0);
namespace\__storeI64($l7 + 1384, 0);
F407::run($l21, $l20);
$t786 = namespace\__loadI32($l0 + 632);
$l8 = (namespace\__loadI64($l0 + 640));
$l56 = (int)(($l8 === 0));
$l54 = ($l56) ? 1299584 : $t786;
if ((($l55 !== 1))) { goto B2195; }
if (((($l46 & 1) === 0))) { goto B2784; }
if ((((namespace\__loadI64($l0 + 520)) === 0))) { goto B2787; }
namespace\__storeI64($l0 + 520, 0);
B2787:
namespace\__storeI328((namespace\f69($l11, 1, 604229689)), 120);
namespace\__storeI328((namespace\f69($l11, 1, 604229689)), 156);
$l6 = (namespace\__loadI64($l11));
namespace\__storeI64($l11, 0);
$l47 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l11 + 8, 0);
$l48 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI32($l7 + 1664, 0);
namespace\__storeI64($l7 + 1656, 0);
namespace\__storeI64($l7 + 1752, $l6);
namespace\__storeI64($l7 + 1760, $l47);
namespace\__storeI64($l7 + 1768, $l48);
if (((($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2811; }
F500::run(($l7 + 1752) & 0xFFFFFFFF, namespace\__add64(((($l8 >> 1) & 9223372036854775807)), 64));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2816; }
$l47 = (\is_int($v64 = $l6 + 64000) ? $v64 : namespace\__add64($l6, 64000));
$l47 = ((($l47 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l47 : $l8;
F2417::run(($l54 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l47 - $l6) ? $v64 : namespace\__sub64($l47, $l6)), 0, ($l7 + 1656) & 0xFFFFFFFF, $l12, ($l7 + 1752) & 0xFFFFFFFF);
$l6 = $l47;
continue 1;
}
B2816:
F322::run(($l7 + 1656) & 0xFFFFFFFF, ($l7 + 1752) & 0xFFFFFFFF);
goto B2193;
B2811:
if ((($l56 === 0))) { goto B2194; }
goto B2193;
B2784:
F1651::run(($l7 + 1256) & 0xFFFFFFFF, $l54, $l8, $l12);
$l60 = 0;
$l63 = 1;
$l56 = 0;
$l57 = 0;
$l53 = 0;
goto B2192;
B2204:
namespace\f48(947870388, 841);
namespace\__trap();
B2203:
namespace\f48(947870388, 859);
namespace\__trap();
B2202:
namespace\f48(947870388, 928);
namespace\__trap();
B2201:
namespace\f48(947870388, 961);
namespace\__trap();
B2200:
namespace\f48(947870388, 1017);
namespace\__trap();
B2199:
namespace\f48(947870388, 1023);
namespace\__trap();
B2198:
namespace\f48(947870388, 998);
namespace\__trap();
B2197:
namespace\f48(947870388, 1004);
namespace\__trap();
B2196:
namespace\f48(947870388, 1038);
namespace\__trap();
B2195:
F1652::run(($l7 + 1256) & 0xFFFFFFFF, $l54, $l8);
$l56 = 0;
$l63 = 1;
$l57 = 0;
$l53 = 0;
$l60 = 0;
goto B2192;
B2194:
namespace\__storeI328((namespace\f69(($l7 + 1752) & 0xFFFFFFFF, 1, 604229689)), 0);
$t801 = namespace\f69(($l7 + 1752) & 0xFFFFFFFF, 1, 604229689);
$l46 = ($l8 & 0xFFFFFFFF);
namespace\__storeI328($t801, $l46);
namespace\__storeI328((namespace\f69(($l7 + 1752) & 0xFFFFFFFF, 1, 604229689)), 0);
namespace\__storeI328((namespace\f69(($l7 + 1752) & 0xFFFFFFFF, 1, 604229689)), $l46 ^ 4294967295);
$l56 = 255;
$l6 = $l8;
$l46 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI328((namespace\f69(($l7 + 1752) & 0xFFFFFFFF, 1, 604229689)), $l56);
if ((($l6 === 0))) { goto B2193; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l56 = (namespace\__loadI328U($l46));
$l46 = ($l46 + 1) & 0xFFFFFFFF;
continue 1;
}
B2193:
$l8 = (F502::run(1, 0, $l54, $l8));
$l6 = (namespace\__loadI64($l7 + 1760));
if ((($l6 !== 0))) { goto B2906; }
namespace\__zero24($l7 + 688);
goto B2905;
B2906:
$l47 = (namespace\f266($l6, 1, 604229689));
namespace\__storeI64($l7 + 704, $l6);
namespace\__storeI64($l7 + 696, $l6);
namespace\__storeI32($l7 + 692, 0);
namespace\__storeI6432($l7 + 688, $l47);
F2072::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 688) & 0xFFFFFFFF);
$t811 = namespace\__loadI32($l7 + 24);
$t812 = namespace\__loadI64($l7 + 32);
$t813 = namespace\__loadI32($l7 + 1752);
F2073::run($t811, $t812, $t813, $l6);
B2905:
if ((((namespace\__loadI64($l0 + 528)) === 0))) { goto B2928; }
namespace\f80((namespace\__loadI6432U($l11)));
B2928:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l7 + 1768)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l7 + 1760)));
namespace\__storeI64($l11, (namespace\__loadI64($l7 + 1752)));
$l6 = (namespace\__loadI64($l7 + 688));
namespace\__storeI64($l7 + 1368, $l6);
$l47 = (namespace\__loadI64($l7 + 696));
namespace\__storeI64($l7 + 1376, $l47);
$l48 = (namespace\__loadI64($l7 + 704));
namespace\__storeI64($l7 + 1384, $l48);
namespace\__storeI64($l7 + 1272, $l48);
namespace\__storeI64($l7 + 1264, $l47);
namespace\__storeI64($l7 + 1256, $l6);
$l56 = (namespace\__loadI32($l7 + 1656));
$l57 = (namespace\__loadI32($l7 + 1664));
namespace\__storeI328($l7 + 1658, 0);
namespace\__storeI3216($l7 + 1656, 0);
$l53 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l63 = ($l8 & 0xFFFFFFFF);
$l60 = 1;
B2192:
$l6 = (namespace\__loadI64($l0 + 80));
if (((((int)(($l6 === 0))) === 0))) { goto B2964; }
$l8 = 0;
$l46 = 0;
goto B2963;
B2964:
namespace\f73($l7, 0, 0, 0, 4, $l6, 0, 2075100867);
$l46 = (namespace\__loadI32($l7));
$l8 = (namespace\__loadI64($l7 + 16));
B2963:
namespace\__store24($l7 + 688, $l8, 0, $l46);
$l46 = (namespace\__loadI32($l0 + 72));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B2985; }
$l54 = (namespace\__loadI32($l46));
namespace\__storeI32((namespace\f69(($l7 + 688) & 0xFFFFFFFF, 4, 2075100867)), $l54);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l46 = ($l46 + 6) & 0xFFFFFFFF;
continue 1;
}
B2985:
$l6 = (namespace\__loadI64($l10));
namespace\__storeI64($l10, 0);
$l8 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 8, 0);
$l47 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l7 + 472, (namespace\__loadI64($l7 + 1256)));
namespace\__storeI64($l7 + 416, (namespace\__loadI64($l7 + 1272)));
namespace\__storeI3216($l7 + 412, (namespace\__loadI3216U($l7 + 1656)));
namespace\__storeI328($l7 + 414, (namespace\__loadI328U($l7 + 1658)));
namespace\__storeI64($l7 + 464, $l47);
namespace\__storeI64($l7 + 456, $l8);
namespace\__storeI64($l7 + 448, $l6);
$l6 = (namespace\__loadI64($l7 + 1264));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l7 + 704)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l7 + 696)));
namespace\__storeI64($l32, (namespace\__loadI64($l7 + 688)));
$l8 = (namespace\__loadI64($l0 + 3424));
$l47 = (\is_int($v64 = $l6 + $l8) ? $v64 : namespace\__add64($l6, $l8));
if (((($l47 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B139; }
namespace\__storeI64($l0 + 3424, $l47);
namespace\__storeI64($l31, (namespace\__loadI64($l7 + 448)));
namespace\__storeI64($l31 + 8, (namespace\__loadI64($l7 + 456)));
namespace\__storeI64($l31 + 16, (namespace\__loadI64($l7 + 464)));
namespace\__storeI64($l31 + 24, (namespace\__loadI64($l7 + 472)));
$l8 = (namespace\__loadI64($l0 + 3064));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B138; }
$l46 = (namespace\__loadI32($l0 + 3056));
if ((((namespace\__loadI64($l0 + 3072)) !== 0))) { goto B3047; }
namespace\__store24($l7 + 1368, 0, $l8, $l46);
F487::run(($l7 + 1368) & 0xFFFFFFFF, $l8, $l8, 1895740777);
$l46 = (namespace\__loadI32($l7 + 1368));
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__store24($l0 + 3056, (namespace\__loadI64($l7 + 1384)), $l8, $l46);
B3047:
$l46 = ($l46 + ((($l49 * 168) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l46)) !== 1))) { goto B3066; }
F2412::run($l46);
B3066:
namespace\__storeI328($l46, 1);
namespace\__copy($__bloodpdfEngineM, ($l46 + 1) & 0xFFFFFFFF, ($l7 + 105) & 0xFFFFFFFF, 39);
namespace\__storeI64($l46 + 40, $l6);
namespace\__storeI64($l46 + 48, (namespace\__loadI64($l7 + 416)));
namespace\__storeI64($l46 + 56, (namespace\__loadI64($l7 + 424)));
namespace\__storeI64($l46 + 64, (namespace\__loadI64($l7 + 432)));
namespace\__storeI64($l46 + 72, (namespace\__loadI64($l7 + 440)));
namespace\__fill($__bloodpdfEngineM, ($l46 + 80) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l46 + 156, $l53);
namespace\__storeI32($l46 + 152, $l63);
namespace\__storeI32($l46 + 148, $l57);
namespace\__storeI32($l46 + 144, $l56);
namespace\__storeI328($l46 + 160, $l60);
namespace\__storeF64($l46 + 136, $l51);
namespace\__storeF64($l46 + 128, $l52);
namespace\__storeI328($l46 + 165, $l55);
namespace\__storeI328($l46 + 164, 1);
namespace\__storeI3216($l46 + 161, (namespace\__loadI3216U($l7 + 412)));
namespace\__storeI328($l46 + 163, (namespace\__loadI328U($l7 + 414)));
B140:
F780::run($l27, $l69);
F494::run($l24, $l68);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
goto B137;
B139:
namespace\f45(947870388, 1081);
namespace\__trap();
B138:
namespace\f48(947870388, 1087);
namespace\__trap();
B137:
namespace\__storeI64($l0 + 3416, $l41);
continue 1;
}
B88:
$__bloodpdfEngineG0 = ($l7 + 1776) & 0xFFFFFFFF;
}
}
