<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F681 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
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
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l9 = ($__bloodpdfEngineG0 - 3088) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__fill($__bloodpdfEngineM, ($l9 + 2008) & 0xFFFFFFFF, 0, 648);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B52; }
namespace\__zero24($l9 + 2656);
namespace\__storeI328($l9 + 704, 0);
if (((F623::run($l0, $l1, $l2, $l3, ($l9 + 2656) & 0xFFFFFFFF, ($l9 + 704) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8)) & 1)) { goto B61; }
$l10 = (namespace\__loadI64($l9 + 2664));
goto B60;
B61:
$l11 = ($l0 + 3224) & 0xFFFFFFFF;
$l12 = ($l0 + 2912) & 0xFFFFFFFF;
$l13 = ($l0 + 2192) & 0xFFFFFFFF;
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
$l15 = ($l9 + 63) & 0xFFFFFFFF;
$l16 = (($l9 + 2008) & 0xFFFFFFFF) | 1;
$l17 = ((($l9 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l9 + 2176) & 0xFFFFFFFF;
$l19 = ($l9 + 2368) & 0xFFFFFFFF;
$l20 = ($l9 + 2296) & 0xFFFFFFFF;
$l21 = ($l9 + 2248) & 0xFFFFFFFF;
$l22 = ($l9 + 2320) & 0xFFFFFFFF;
$l23 = ((($l9 + 2008) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l24 = ($l9 + 2272) & 0xFFFFFFFF;
$l25 = ($l9 + 2224) & 0xFFFFFFFF;
$l26 = ($l9 + 2200) & 0xFFFFFFFF;
$l27 = ($l9 + 2592) & 0xFFFFFFFF;
$l28 = ($l9 + 2344) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (namespace\__loadI64($l9 + 2664));
if (((((int)(($l10 === 0))) === 0))) { goto B89; }
$l10 = 0;
goto B60;
B89:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2664, $l10);
$t7 = namespace\__loadI32($l9 + 2656);
namespace\__copy($__bloodpdfEngineM, ($l9 + 2008) & 0xFFFFFFFF, ($t7 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 648))) & 0xFFFFFFFF, 648);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (namespace\__loadI64($l9 + 2600));
$l30 = (namespace\__loadI64($l9 + 2608));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B101; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B101; }
$l31 = (namespace\__loadI64($l9 + 2352));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B146; }
$l32 = (namespace\__loadI32($l9 + 2344));
$l33 = ($l29 & 0xFFFFFFFF);
$l34 = (($l33 * 120) & 0xFFFFFFFF);
$l1 = ($l32 + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B151; }
if ((((namespace\__loadI328U($l1 + 114)) !== 3))) { goto B151; }
$t20 = namespace\__loadI64($l9 + 2488);
if ((((1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B163; }
if (((((namespace\__loadI64($l9 + 2496)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B151; }
B163:
$l35 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l36 = namespace\__add64(((\is_int($v64 = $l29 - $l30) ? $v64 : namespace\__sub64($l29, $l30))), 1);
$l37 = namespace\__add64(((\is_int($v64 = $l29 - $l31) ? $v64 : namespace\__sub64($l29, $l31))), 1);
$l3 = ($l1 + 234) & 0xFFFFFFFF;
$l38 = 0;
$l39 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l38;
if (((((\is_int($v64 = $l36 + $l10) ? $v64 : namespace\__add64($l36, $l10))) === 0))) { goto B177; }
if (((((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))) === 0))) { goto B145; }
$l40 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if (((namespace\__loadI328U((($l3 + 4294967182) & 0xFFFFFFFF))))) { goto B186; }
$l35 = $l39;
$l30 = $l40;
goto B177;
B186:
$l38 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l41 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 120) & 0xFFFFFFFF;
$l39 = $l40;
if ((($l41 === 3))) { continue 1; }
break;
}
$l35 = (\is_int($v64 = $l29 + $l10) ? $v64 : namespace\__add64($l29, $l10));
$l30 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
B177:
$l10 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
if (((($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B151; }
namespace\__storeI64($l9 + 2600, $l30);
namespace\f73(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 648522105);
namespace\__storeI64($l9 + 3072, 0);
namespace\__storeI32($l9 + 3068, 0);
namespace\__storeI64($l9 + 3080, (namespace\__loadI64($l9 + 24)));
namespace\__storeI6432($l9 + 3064, (namespace\__loadI64($l9 + 8)));
$l3 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l10 = $l29;
$l1 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadF64($l1));
if (((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B220; }
$t35 = namespace\__loadI64($l9 + 2208);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B144; }
$l2 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2200)) + $l3) & 0xFFFFFFFF))) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B231; }
if ((($l2 != (0.0)))) { goto B230; }
B231:
$l2 = 0.0;
B230:
namespace\__storeF64((namespace\f69(($l9 + 3064) & 0xFFFFFFFF, 8, 648522105)), $l2);
$t42 = namespace\__loadI64($l9 + 2232);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B143; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ((namespace\__loadI32($l9 + 2224)) + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B220:
namespace\__storeF64($l9 + 2592, $l2);
$l42 = (\is_int($v64 = 0 - $l29) ? $v64 : namespace\__sub64(0, $l29));
$l43 = (0 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l9 + 3072));
$l40 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l44 = (namespace\__loadI32($l9 + 3064));
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B113; }
if (((namespace\__loadI328U($l0 + 3495)))) { goto B114; }
$l31 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
$l32 = ($l44 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l37 = (\is_int($v64 = $l42 + $l40) ? $v64 : namespace\__add64($l42, $l40));
$l33 = ($l44 + $l43) & 0xFFFFFFFF;
$l3 = ($l40 & 0xFFFFFFFF);
$l45 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l34 = (($l3 * 120) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l46 = (namespace\f440($l0));
$t51 = namespace\__loadI64($l0 + 2872);
$l3 = (namespace\__loadI32($l0 + 3448));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B142; }
$l41 = ((namespace\__loadI32($l0 + 2864)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l41 + 744));
$l2 = (namespace\__loadF64($l41 + 896));
$l47 = 0.0;
$l10 = 0;
$l3 = $l45;
$l1 = $l34;
$l48 = (namespace\__loadF64($l41 + 888));
$l49 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = (\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10));
$l41 = (int)((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)));
if (($l41)) { goto B299; }
if ((($l10 !== 0))) { goto B307; }
$l50 = 0.0;
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B306; }
B307:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B141; }
$l50 = (namespace\__loadF64((($l33 + $l3) & 0xFFFFFFFF)));
B306:
$t64 = namespace\__loadI64($l9 + 2232);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B140; }
$t66 = namespace\__loadI64($l9 + 2208);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B139; }
$t68 = namespace\__loadI64($l9 + 2352);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B138; }
$l51 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2200)) + $l3) & 0xFFFFFFFF)));
$l52 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2224)) + $l3) & 0xFFFFFFFF)));
$t74 = namespace\__loadI32($l9 + 2344);
F637::run(($l9 + 2800) & 0xFFFFFFFF, $l0, ($t74 + $l1) & 0xFFFFFFFF, $l49, $l2, $l39);
$l51 = $l52 - $l51;
$l49 = (namespace\__loadF64($l9 + 2800));
$l2 = $l46 - ($l49 - $l48);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B339; }
if ((($l2 != (0.0)))) { goto B338; }
B339:
$l2 = 0.0;
B338:
$l47 = ($l47 + $l50) + $l51;
if (((((int)(($l47 <= ($l2 + (0.02))))) === 0))) { goto B299; }
$l39 = (namespace\__loadI64($l9 + 2816));
$l2 = (namespace\__loadF64($l9 + 2808));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 120) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B299:
$l3 = (namespace\__loadI328U($l0 + 3494));
$l38 = (namespace\__loadI64($l9 + 2488));
if (($l41)) { goto B367; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B367; }
if (($l3 & 1)) { goto B367; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B137; }
namespace\__storeI64($l32, 0);
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 1; }
if ((((namespace\__loadI64($l9 + 3080)) === 0))) { continue 3; }
namespace\f80($l44);
continue 3;
B367:
$l1 = (int)(($l10 !== 0));
if (($l1)) { goto B276; }
if (($l3 & 1)) { goto B276; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B136; }
namespace\__storeI64($l32, 0);
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l9 + 3080)) === 0))) { continue 2; }
namespace\f80($l44);
continue 2;
B276:
$l39 = ($l1) ? $l10 : 1;
$l10 = (\is_int($v64 = $l40 + $l39) ? $v64 : namespace\__add64($l40, $l39));
if (((($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B135; }
$l10 = (\is_int($v64 = $l30 - $l10) ? $v64 : namespace\__sub64($l30, $l10));
if (((($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B134; }
if ((($l10 === 0))) { goto B414; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B414; }
$l31 = (namespace\__loadI64($l9 + 2496));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B414; }
$l10 = (\is_int($v64 = $l31 - $l10) ? $v64 : namespace\__sub64($l31, $l10));
$l31 = (\is_int($v64 = $l39 - $l10) ? $v64 : namespace\__sub64($l39, $l10));
$l31 = ((($l38 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : $l38;
$l39 = ((($l10 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l31 : $l39) : $l38;
B414:
$l3 = ($l43 + $l45) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l10))) { goto B430; }
if ((($l10 !== 0))) { goto B436; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B435; }
B436:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B133; }
$l2 = (namespace\__loadF64((((namespace\__loadI32($l9 + 3064)) + $l3) & 0xFFFFFFFF)));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B435; }
$t112 = namespace\f440($l0);
if (((((int)(($l2 <= $t112))) === 0))) { goto B435; }
$t114 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l2 + $t114);
B435:
$l38 = (namespace\__loadI64($l9 + 2352));
if ((!namespace\__ltu64(((\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10))), $l38))) { goto B132; }
$l1 = (namespace\__loadI32($l9 + 2344));
$l2 = (namespace\__loadF64($l9 + 2440));
if ((((namespace\__loadI64($l9 + 2360)) !== 0))) { goto B464; }
namespace\__store24($l9 + 2800, 0, $l38, $l1);
F646::run(($l9 + 2800) & 0xFFFFFFFF, $l38, $l38, 648522105);
namespace\__storeI32($l9 + 2348, 0);
namespace\__storeI64($l9 + 2360, (namespace\__loadI64($l9 + 2816)));
namespace\__storeI64($l9 + 2352, (namespace\__loadI64($l9 + 2808)));
$l1 = (namespace\__loadI32($l9 + 2800));
namespace\__storeI32($l9 + 2344, $l1);
B464:
F639::run($l0, ($l1 + $l34) & 0xFFFFFFFF, $l2);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 120) & 0xFFFFFFFF;
continue 1;
}
B430:
$l3 = (namespace\__loadI32($l0 + 3448));
$t125 = namespace\__loadI32($l9 + 2636);
if ((($l3 === $t125))) { goto B490; }
namespace\__storeI32($l9 + 2636, $l3);
$l2 = (namespace\__loadF64($l0 + 3368));
goto B489;
B490:
$l2 = (namespace\__loadF64($l9 + 2616));
$l50 = (namespace\__loadF64($l0 + 3368));
if ((($l2 > $l50))) { goto B489; }
if ((($l50 != $l50))) { goto B489; }
if ((($l2 == $l50))) { goto B509; }
$l2 = $l50;
goto B489;
B509:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B489:
namespace\__storeF64($l9 + 2616, $l2);
$l40 = (\is_int($v64 = $l39 + $l40) ? $v64 : namespace\__add64($l39, $l40));
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { continue 1; }
$l10 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B131; }
namespace\__storeI64((((namespace\__loadI32($l9 + 3064)) + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F453::run($l0);
continue 1;
}
B151:
$l10 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
namespace\__storeI64($l9 + 2600, $l10);
$l44 = (namespace\__loadI328U($l1));
if (($l44)) { goto B533; }
$l45 = 0;
$l50 = 0.0;
$l2 = 0.0;
$l41 = 0;
$l3 = 0;
goto B532;
B533:
$t138 = namespace\__loadI64($l0 + 1592);
$l3 = (namespace\__loadI32($l1 + 92));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN)))) { goto B130; }
$l41 = ((namespace\__loadI32($l0 + 1584)) + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (int)((((namespace\__loadI328U($l41 + 3060)) & 6) === 2));
$l45 = (namespace\__loadI328U($l41 + 3112));
$l41 = (namespace\__loadI328U($l41 + 3111));
$l50 = (namespace\__loadF64($l1 + 32));
$l2 = (namespace\__loadF64($l1 + 16));
B532:
$t147 = namespace\__loadI64($l9 + 2280);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t147 ^ \PHP_INT_MIN)))) { goto B129; }
$l1 = (namespace\__loadI328U((((namespace\__loadI32($l9 + 2272)) + $l33) & 0xFFFFFFFF)));
if (($l3)) { goto B121; }
if (((($l41 & 255) === 0))) { goto B571; }
if ((((namespace\__loadI64($l9 + 2360)) !== 0))) { goto B574; }
namespace\__store24($l9 + 2800, 0, $l31, $l32);
F646::run(($l9 + 2800) & 0xFFFFFFFF, $l31, $l31, 648522105);
namespace\__storeI32($l9 + 2348, 0);
namespace\__storeI64($l9 + 2360, (namespace\__loadI64($l9 + 2816)));
namespace\__storeI64($l9 + 2352, (namespace\__loadI64($l9 + 2808)));
$l32 = (namespace\__loadI32($l9 + 2800));
namespace\__storeI32($l9 + 2344, $l32);
$l44 = (namespace\__loadI328U((($l32 + $l34) & 0xFFFFFFFF)));
B574:
$l3 = ($l32 + $l34) & 0xFFFFFFFF;
namespace\__storeI328($l3, 0);
if (((($l44 & 255) === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2952) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 112);
$t160 = namespace\__loadF64($l9 + 2440);
$t161 = namespace\__loadF64($l9 + 2592);
F449::run($l0, ($l9 + 2952) & 0xFFFFFFFF, $t160, $l41, $l45, $l2, $l50, $l1, $t161, (int)(($l29 === 0)), $l23, $l4, $l5, $l6, $l7, $l8);
continue 1;
B571:
if (((F451::run($l0, $l23, $l45, $l2, $l1)) & 1)) { goto B123; }
$t164 = namespace\__loadF64($l9 + 2592);
$l47 = $l2 - $t164;
$l41 = (namespace\__loadI328U($l0 + 3494));
if ((($l41 === 1))) { goto B124; }
if (((F452::run($l1)) & 1)) { goto B124; }
$l49 = (namespace\f440($l0));
if (((((int)(($l47 > ($l49 + (0.02))))) === 0))) { goto B616; }
F453::run($l0);
$l41 = (namespace\__loadI328U($l9 + 2392));
if ((($l41 !== 1))) { goto B122; }
$t173 = namespace\__loadI64($l9 + 2352);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t173 ^ \PHP_INT_MIN)))) { goto B128; }
$l41 = ((namespace\__loadI32($l9 + 2344)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B123; }
$t178 = namespace\__loadI64($l0 + 1592);
$l45 = (namespace\__loadI32($l41 + 92));
if ((!(($l45 ^ \PHP_INT_MIN) < ($t178 ^ \PHP_INT_MIN)))) { goto B127; }
$t181 = namespace\__loadF64($l9 + 2400);
$l52 = (($l29 === 0)) ? $l47 : ($l47 - $t181);
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1584)) + ((($l45 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1632) & 0xFFFFFFFF))))) { goto B642; }
$t185 = namespace\__loadF64($l9 + 2432);
$l41 = (namespace\__loadI328U($l9 + 2424));
$l51 = $l52 - (($l41) ? $t185 : (0.0));
goto B641;
B642:
$t187 = namespace\__loadI64($l0 + 2328);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t187 ^ \PHP_INT_MIN)))) { goto B126; }
$l51 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2320)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l41 = (namespace\__loadI328U($l9 + 2424));
B641:
if (((($l41 & 255) !== 1))) { goto B664; }
$t194 = namespace\__loadF64($l9 + 2432);
$l46 = $l51 + $t194;
if ((($l52 < $l46))) { goto B664; }
if ((($l46 != $l46))) { goto B664; }
if ((($l52 == $l46))) { goto B673; }
$l52 = $l46;
goto B664;
B673:
$l52 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l52))[1]))))[1];
B664:
$l52 = $l52 - $l49;
$l47 = $l47 - $l49;
if ((($l51 < $l47))) { goto B682; }
if ((($l47 != $l47))) { goto B682; }
if ((($l51 == $l47))) { goto B688; }
$l51 = $l47;
goto B682;
B688:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
B682:
if ((($l52 > $l51))) { goto B696; }
if ((($l51 != $l51))) { goto B696; }
if ((($l52 == $l51))) { goto B701; }
$l52 = $l51;
goto B696;
B701:
$l52 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l51))[1]) & (\unpack('q', \pack('e', $l52))[1]))))[1];
B696:
if (((((int)(($l52 > (0.0)))) === 0))) { goto B123; }
$l47 = (namespace\f440($l0));
if ((($l52 < $l47))) { goto B711; }
if ((($l47 != $l47))) { goto B711; }
if ((($l52 == $l47))) { goto B718; }
$l52 = $l47;
goto B711;
B718:
$l52 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l52))[1]))))[1];
B711:
namespace\__storeI328($l0 + 3494, 0);
$t209 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l52 + $t209);
goto B123;
B616:
if ((($l47 > (0.0)))) { goto B125; }
if (((((int)(($l47 < (0.0)))) === 0))) { goto B123; }
$l49 = (namespace\__loadF64($l0 + 3368));
$l47 = $l47 + $l49;
if ((($l49 < (0.0)))) { goto B738; }
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B741; }
if ((($l47 != (0.0)))) { goto B738; }
B741:
$l47 = 0.0;
B738:
namespace\__storeF64($l0 + 3368, $l47);
goto B123;
B146:
namespace\f48(324261052, 21);
namespace\__trap();
B145:
namespace\f48(324261052, 57);
namespace\__trap();
B144:
namespace\f48(324261052, 103);
namespace\__trap();
B143:
namespace\f48(324261052, 117);
namespace\__trap();
B142:
namespace\f48(324261052, 141);
namespace\__trap();
B141:
namespace\f48(324261052, 188);
namespace\__trap();
B140:
namespace\f48(324261052, 197);
namespace\__trap();
B139:
namespace\f48(324261052, 203);
namespace\__trap();
B138:
namespace\f48(324261052, 212);
namespace\__trap();
B137:
namespace\f48(324261052, 283);
namespace\__trap();
B136:
namespace\f48(324261052, 310);
namespace\__trap();
B135:
namespace\f45(324261052, 334);
namespace\__trap();
B134:
namespace\f45(324261052, 332);
namespace\__trap();
B133:
namespace\f48(324261052, 391);
namespace\__trap();
B132:
namespace\f48(324261052, 418);
namespace\__trap();
B131:
namespace\f48(324261052, 461);
namespace\__trap();
B130:
namespace\f48(324261052, 507);
namespace\__trap();
B129:
namespace\f48(324261052, 541);
namespace\__trap();
B128:
namespace\f48(324261052, 640);
namespace\__trap();
B127:
namespace\f48(324261052, 654);
namespace\__trap();
B126:
namespace\f48(324261052, 672);
namespace\__trap();
B125:
$t216 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l47 + $t216);
goto B123;
B124:
if ((($l29 !== 0))) { goto B123; }
if ((($l41 === 0))) { goto B123; }
if (((((int)(($l47 > (0.0)))) === 0))) { goto B123; }
$t220 = namespace\f440($l0);
if (((((int)(($l47 <= $t220))) === 0))) { goto B123; }
$t222 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l47 + $t222);
B123:
$l41 = (namespace\__loadI328U($l9 + 2392));
B122:
namespace\__storeF64($l9 + 2592, $l50 + $l2);
if (((($l41 & 255) === 0))) { goto B121; }
$t225 = namespace\__loadI64($l9 + 2352);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t225 ^ \PHP_INT_MIN)))) { goto B119; }
$l41 = ((namespace\__loadI32($l9 + 2344)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B121; }
$t230 = namespace\__loadI64($l0 + 1592);
$l45 = (namespace\__loadI32($l41 + 92));
if ((!(($l45 ^ \PHP_INT_MIN) < ($t230 ^ \PHP_INT_MIN)))) { goto B847; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1584)) + ((($l45 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1680) & 0xFFFFFFFF))))) { goto B846; }
$l38 = 0;
$l39 = 0;
goto B845;
B847:
namespace\f48(324261052, 799);
namespace\__trap();
B846:
$t236 = namespace\__loadI64($l0 + 2328);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t236 ^ \PHP_INT_MIN)))) { goto B120; }
$l39 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2320)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16));
$l38 = 1;
B845:
namespace\__storeI64($l9 + 2432, $l39);
namespace\__storeI64($l9 + 2424, $l38);
B121:
if (((namespace\__loadI328U($l0 + 3494)))) { goto B878; }
$l38 = (namespace\__loadI64($l9 + 2328));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B877; }
$l41 = (namespace\__loadI32($l9 + 2320));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B878; }
if (((F452::run($l1)) & 1)) { goto B878; }
$t250 = namespace\__loadI64($l9 + 2608);
$t251 = namespace\__loadI32($l9 + 2200);
$l39 = (namespace\__loadI64($l9 + 2208));
$t253 = namespace\__loadI32($l9 + 2224);
$l35 = (namespace\__loadI64($l9 + 2232));
$t255 = namespace\__loadI32($l9 + 2248);
$l40 = (namespace\__loadI64($l9 + 2256));
$t257 = namespace\__loadI32($l9 + 2272);
$l36 = (namespace\__loadI64($l9 + 2280));
$t259 = namespace\__loadI32($l9 + 2296);
$l37 = (namespace\__loadI64($l9 + 2304));
$l2 = (F454::run($l29, $t250, (($l39 === 0)) ? 1299584 : $t251, $l39, (($l35 === 0)) ? 1299584 : $t253, $l35, (($l40 === 0)) ? 1299584 : $t255, $l40, (($l36 === 0)) ? 1299584 : $t257, $l36, (($l37 === 0)) ? 1299584 : $t259, $l37, $l41, $l38));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B878; }
$t263 = namespace\f440($l0);
if (((((int)(($l2 > ($t263 + (0.02))))) === 0))) { goto B878; }
$t265 = F455::run($l0);
if (((((int)(($l2 <= ($t265 + (0.02))))) === 0))) { goto B878; }
F453::run($l0);
B878:
if (((namespace\__loadI328U($l0 + 3494)))) { goto B115; }
if (((((int)(((namespace\__loadF64($l9 + 2472)) > (0.0)))) === 0))) { goto B115; }
if (((namespace\__loadI328U($l9 + 2647)) & 1)) { goto B115; }
if (((namespace\__loadI328U($l9 + 2641)) & 1)) { goto B115; }
$l38 = (namespace\__loadI64($l9 + 2328));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B934; }
$l41 = (namespace\__loadI32($l9 + 2320));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B115; }
if (((F452::run($l1)) & 1)) { goto B115; }
$t282 = namespace\__loadI64($l9 + 2608);
$t283 = F812::run($l41, $l38, $l10, $t282);
$t284 = namespace\__loadI64($l9 + 2608);
if ((($t283 !== $t284))) { goto B115; }
$l43 = 1;
$t286 = namespace\__loadI32($l0 + 3448);
$t287 = namespace\__loadI32($l9 + 2624);
if ((($t286 !== $t287))) { goto B953; }
$t289 = namespace\__loadF64($l0 + 3368);
$t290 = namespace\__loadF64($l9 + 2536);
$t291 = namespace\__loadF64($l9 + 2464);
if (((((int)(($t289 <= (($t290 + $t291) + (0.5))))) === 0))) { goto B953; }
$l43 = 0;
B953:
$l2 = (namespace\f440($l0));
$t294 = namespace\__loadI64($l9 + 2352);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t294 ^ \PHP_INT_MIN)))) { goto B967; }
$t296 = namespace\__loadI32($l9 + 2344);
$t297 = F641::run($l0, ($t296 + $l34) & 0xFFFFFFFF);
$l47 = $l2 - $t297;
$l2 = $l47 + (0.02);
if (((((int)(($l50 <= $l2))) === 0))) { goto B115; }
$t299 = namespace\__loadF64($l9 + 2576);
$l49 = $l50 + $t299;
$t300 = namespace\__loadF64($l9 + 2472);
if (((((int)((($l49 + $t300) > $l2))) === 0))) { goto B115; }
if ((((namespace\__loadI328U($l9 + 2642)) !== 1))) { goto B982; }
if (((namespace\__loadI328U($l9 + 2392)) & 255)) { goto B982; }
if (((((int)(($l49 <= $l2))) === 0))) { goto B115; }
B982:
$t307 = namespace\__loadI64($l9 + 2352);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t307 ^ \PHP_INT_MIN)))) { goto B992; }
$l1 = ((namespace\__loadI32($l9 + 2344)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B116; }
$l32 = (namespace\__loadI32($l0 + 1592));
$l53 = 0;
$l54 = ($l1 + 8) & 0xFFFFFFFF;
$l33 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = (namespace\__loadI32($l33 + 84));
if ((($l41 >= $l32))) { goto B1006; }
$l45 = ($l33 + 40) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l45)) === 0))) { goto B116; }
$l1 = (namespace\__loadI328U($l33 + 106));
if ((($l1 === 5))) { goto B116; }
if ((($l1 === 10))) { goto B116; }
$l44 = (namespace\__loadI32($l0 + 1584));
$l41 = ($l44 + ((($l41 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F627::run($l41)) & 1)) { goto B116; }
if ((($l53 > 255))) { goto B116; }
if (((((namespace\__loadI328U($l41 + 3108)) & 255) === 2))) { goto B116; }
if (((F674::run($l33, $l14)) & 1)) { goto B118; }
$l55 = (F635::run($l33));
$l38 = (namespace\__loadI64($l45));
if (((($l55 & 1) === 0))) { goto B1041; }
$t331 = namespace\__loadI6432U($l41 + 3024);
$t332 = namespace\__loadI6432U($l41 + 3020);
if ((namespace\__ltu64($l38, ((\is_int($v64 = $t331 + $t332) ? $v64 : namespace\__add64($t331, $t332)))))) { goto B116; }
goto B117;
B1041:
$l39 = 0;
$l55 = 1;
$l45 = (int)(($l1 !== 6));
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ((namespace\__mul32((($l39 & 0xFFFFFFFF)), 112)) + 84) & 0xFFFFFFFF;
$l10 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l10))) { goto B1063; }
$l41 = (namespace\__loadI32($l33 + 32));
if (($l45)) { goto B1068; }
$t338 = ((namespace\__loadI328U((((($l41 + $l1) & 0xFFFFFFFF) + 22) & 0xFFFFFFFF))) + 4294967288) & 0xFFFFFFFF;
if ($t338 === 0) { goto B1068; } elseif ($t338 === 1) { goto B1060; } elseif ($t338 === 2) { goto B1068; } else { goto B1060; }
B1068:
$l41 = ($l41 + $l1) & 0xFFFFFFFF;
if (((F813::run((namespace\__loadI32($l41)), $l14)) & 1)) { goto B1060; }
$l41 = (namespace\__loadI32($l41));
if ((($l41 >= $l32))) { goto B1062; }
if (((namespace\__loadI328U((($l44 + ((($l41 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3111)))) { goto B1060; }
$l39 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = $l55 & 1;
$l55 = 0;
$l35 = $l10;
if (($l1)) { continue 2; }
goto B117;
B1063:
if (($l55 & 1)) { goto B116; }
if (((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1061; }
namespace\f48(954090649, 126);
namespace\__trap();
B1062:
namespace\f48(954090649, 99);
namespace\__trap();
B1061:
$l53 = ($l53 + 1) & 0xFFFFFFFF;
$l33 = ((namespace\__loadI32($l33 + 32)) + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
continue 3;
B1060:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B1006:
namespace\f48(954090649, 1);
namespace\__trap();
B992:
namespace\f48(324261052, 989);
namespace\__trap();
B967:
namespace\f48(324261052, 945);
namespace\__trap();
B934:
namespace\f48(324261052, 904);
namespace\__trap();
B877:
namespace\f48(324261052, 832);
namespace\__trap();
B120:
namespace\f48(324261052, 815);
namespace\__trap();
B119:
namespace\f48(324261052, 794);
namespace\__trap();
B118:
if (((((F814::run($l33, $l14)) & 1) === 0))) { goto B116; }
B117:
$l2 = (F815::run($l54, $l14, $l13, 0));
$l1 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l9 + 2408, $l1);
$l2 = ($l47 - ($l50 - $l2)) + (0.1);
namespace\__storeF64($l9 + 2416, $l2);
$l10 = (namespace\__loadI64($l0 + 2872));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1151; }
$l41 = (namespace\__loadI32($l0 + 2864));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t357 = namespace\__loadF64((($l41 + $l1) & 0xFFFFFFFF) + 904);
$l2 = $l2 + $t357;
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B1161; }
namespace\__store24($l9 + 2800, 0, $l10, $l41);
F619::run(($l9 + 2800) & 0xFFFFFFFF, $l10, $l10, 648522105);
$l41 = (namespace\__loadI32($l9 + 2800));
$l10 = (namespace\__loadI64($l9 + 2808));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l9 + 2816)), $l10, $l41);
B1161:
namespace\__storeF64((($l41 + $l1) & 0xFFFFFFFF) + 904, $l2);
goto B115;
B1151:
namespace\f48(324261052, 1031);
namespace\__trap();
B116:
if (($l43)) { goto B1186; }
if (((((F693::run($l0)) & 1) === 0))) { goto B115; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B115; }
B1186:
F453::run($l0);
B115:
$l10 = (namespace\__loadI64($l9 + 2352));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1198; }
$l1 = (namespace\__loadI32($l9 + 2344));
if ((((namespace\__loadI64($l9 + 2360)) !== 0))) { goto B1205; }
namespace\__store24($l9 + 2800, 0, $l10, $l1);
F646::run(($l9 + 2800) & 0xFFFFFFFF, $l10, $l10, 648522105);
namespace\__storeI32($l9 + 2348, 0);
namespace\__storeI64($l9 + 2360, (namespace\__loadI64($l9 + 2816)));
namespace\__storeI64($l9 + 2352, (namespace\__loadI64($l9 + 2808)));
$l1 = (namespace\__loadI32($l9 + 2800));
namespace\__storeI32($l9 + 2344, $l1);
B1205:
$l1 = ($l1 + $l34) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l9 + 2800) & 0xFFFFFFFF, $l1, 120);
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 2800) & 0xFFFFFFFF, 120);
if ((($l3 === 0))) { goto B1227; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2680) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF, 120);
$t377 = namespace\f69($l19, 120, 648522105);
namespace\__copy($__bloodpdfEngineM, $t377, ($l9 + 2680) & 0xFFFFFFFF, 120);
continue 1;
B1227:
namespace\__storeI328($l9 + 2944, (namespace\__loadI328U($l9 + 2648)));
namespace\__storeF64($l9 + 2936, (namespace\__loadF64($l9 + 2512)));
namespace\__storeF64($l9 + 2928, (namespace\__loadF64($l9 + 2520)));
namespace\__storeI328($l9 + 2920, 1);
$t381 = namespace\__loadF64($l9 + 2440);
$t382 = namespace\__loadI328U($l9 + 2392);
$l3 = (F623::run($l0, ($l9 + 56) & 0xFFFFFFFF, $t381, $t382, ($l9 + 2656) & 0xFFFFFFFF, ($l9 + 2920) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8));
if ((((namespace\__loadI328U($l9 + 56)) !== 1))) { goto B1246; }
F634::run(($l9 + 56) & 0xFFFFFFFF);
B1246:
if (((($l3 & 1) === 0))) { goto B1252; }
$l10 = (namespace\__loadI64($l9 + 2664));
if ((($l10 === 0))) { goto B101; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2664, $l10);
$t389 = namespace\__loadI32($l9 + 2656);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1360) & 0xFFFFFFFF, ($t389 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 648))) & 0xFFFFFFFF, 648);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 2008) & 0xFFFFFFFF, 648);
namespace\__fill($__bloodpdfEngineM, ($l9 + 2008) & 0xFFFFFFFF, 0, 648);
F672::run(($l9 + 2656) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF);
F672::run(($l9 + 2656) & 0xFFFFFFFF, ($l9 + 1360) & 0xFFFFFFFF);
continue 2;
B1252:
$l3 = (namespace\__loadI32($l0 + 3448));
$t391 = namespace\__loadI32($l9 + 2636);
if ((($l3 === $t391))) { goto B1269; }
namespace\__storeI32($l9 + 2636, $l3);
namespace\__storeF64($l9 + 2616, (namespace\__loadF64($l0 + 3368)));
continue 1;
B1269:
$l50 = (namespace\__loadF64($l9 + 2616));
$l2 = (namespace\__loadF64($l0 + 3368));
if ((($l50 > $l2))) { goto B1280; }
if ((($l2 != $l2))) { goto B1280; }
if ((($l50 == $l2))) { goto B1289; }
$l50 = $l2;
goto B1280;
B1289:
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l50))[1]))))[1];
B1280:
namespace\__storeF64($l9 + 2616, $l50);
continue 1;
B1198:
namespace\f48(324261052, 1058);
namespace\__trap();
B114:
if ((((namespace\__loadI64($l9 + 3080)) === 0))) { continue 1; }
namespace\f80($l44);
continue 1;
B113:
if ((((namespace\__loadI64($l9 + 3080)) === 0))) { continue 1; }
namespace\f80($l44);
continue 1;
}
B101:
$l10 = (namespace\__loadI64($l0 + 2872));
$l1 = (namespace\__loadI32($l9 + 2408));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1322; }
$l3 = (namespace\__loadI32($l0 + 2864));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t407 = namespace\__loadF64((($l3 + $l1) & 0xFFFFFFFF) + 904);
$t408 = namespace\__loadF64($l9 + 2416);
$l2 = $t407 - $t408;
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B1335; }
namespace\__store24($l9 + 56, 0, $l10, $l3);
F619::run(($l9 + 56) & 0xFFFFFFFF, $l10, $l10, 1665775623);
$l3 = (namespace\__loadI32($l9 + 56));
$l10 = (namespace\__loadI64($l9 + 64));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l9 + 72)), $l10, $l3);
B1335:
namespace\__storeF64((($l3 + $l1) & 0xFFFFFFFF) + 904, $l2);
if ((((namespace\__loadI328U($l9 + 2643)) !== 1))) { goto B1356; }
$t416 = namespace\__loadF64($l9 + 2480);
$t417 = namespace\__loadF64($l9 + 2472);
$l2 = $t416 - $t417;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1361; }
if ((($l2 != (0.0)))) { goto B1360; }
B1361:
$l2 = 0.0;
B1360:
$t420 = namespace\__loadI32($l9 + 2624);
$t421 = namespace\__loadF64($l9 + 2536);
F666::run($l0, $t420, $l2 + $t421);
namespace\__storeI64($l9 + 2576, 0);
if ((((namespace\__loadI64($l9 + 2216)) === 0))) { goto B1376; }
namespace\f80((namespace\__loadI6432U($l9 + 2200)));
B1376:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2240)) === 0))) { goto B1386; }
namespace\f80((namespace\__loadI6432U($l9 + 2224)));
B1386:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2264)) === 0))) { goto B1396; }
namespace\f80((namespace\__loadI6432U($l9 + 2248)));
B1396:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2288)) === 0))) { goto B1406; }
namespace\f80((namespace\__loadI6432U($l9 + 2272)));
B1406:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2312)) === 0))) { goto B1416; }
namespace\f80((namespace\__loadI6432U($l9 + 2296)));
B1416:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2336)) === 0))) { goto B1426; }
namespace\f80((namespace\__loadI6432U($l9 + 2320)));
B1426:
namespace\__zero24($l22);
$t440 = namespace\__loadI32($l9 + 2344);
$t441 = namespace\__loadI64($l9 + 2352);
$t442 = namespace\__loadI64($l9 + 2360);
F660::run($t440, $t441, $t442);
namespace\__zero24($l28);
goto B1355;
B1356:
if ((((namespace\__loadI64($l9 + 2216)) === 0))) { goto B1445; }
namespace\f80((namespace\__loadI6432U($l9 + 2200)));
B1445:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2240)) === 0))) { goto B1455; }
namespace\f80((namespace\__loadI6432U($l9 + 2224)));
B1455:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2264)) === 0))) { goto B1465; }
namespace\f80((namespace\__loadI6432U($l9 + 2248)));
B1465:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2288)) === 0))) { goto B1475; }
namespace\f80((namespace\__loadI6432U($l9 + 2272)));
B1475:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2312)) === 0))) { goto B1485; }
namespace\f80((namespace\__loadI6432U($l9 + 2296)));
B1485:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2336)) === 0))) { goto B1495; }
namespace\f80((namespace\__loadI6432U($l9 + 2320)));
B1495:
namespace\__zero24($l22);
$t461 = namespace\__loadI32($l9 + 2344);
$t462 = namespace\__loadI64($l9 + 2352);
$t463 = namespace\__loadI64($l9 + 2360);
F660::run($t461, $t462, $t463);
namespace\__zero24($l28);
$t464 = namespace\__loadI32($l0 + 3448);
$t465 = namespace\__loadI32($l9 + 2636);
if ((($t464 !== $t465))) { goto B1355; }
$l2 = (namespace\__loadF64($l9 + 2616));
$t468 = namespace\__loadF64($l0 + 3368);
if (((((int)(($l2 > $t468))) === 0))) { goto B1355; }
namespace\__storeF64($l0 + 3368, $l2);
B1355:
F808::run(($l9 + 1336) & 0xFFFFFFFF, $l23, 3);
if ((((namespace\__loadI328U($l9 + 1336)) !== 1))) { goto B1524; }
$t472 = namespace\__loadF64($l9 + 1352);
$t473 = namespace\__loadF64($l9 + 2528);
if (((((int)(($t472 <= ($t473 + (0.5))))) === 0))) { goto B1524; }
$l2 = (namespace\__loadF64($l9 + 1344));
$l3 = (namespace\__loadI32($l9 + 1340));
$l1 = (namespace\__loadI32($l0 + 3448));
if ((($l3 > $l1))) { goto B1534; }
if ((($l3 !== $l1))) { goto B1524; }
$t480 = namespace\__loadF64($l0 + 3368);
if (((((int)(($l2 > ($t480 + (0.01))))) === 0))) { goto B1524; }
B1534:
namespace\__storeI32($l0 + 3448, $l3);
$t482 = namespace\__loadI64($l0 + 2872);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t482 ^ \PHP_INT_MIN)))) { goto B1321; }
$l3 = ((namespace\__loadI32($l0 + 2864)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 32, (namespace\__loadI64($l3 + 568)));
namespace\__storeI64($l9 + 40, (namespace\__loadI64($l3 + 576)));
$l10 = (namespace\__loadI64($l3 + 584));
namespace\__storeI64($l9 + 48, $l10);
if ((($l10 > 0))) { goto B1561; }
if ((($l10 !== -5764607523034234880))) { goto B1560; }
B1561:
namespace\f115(($l9 + 32) & 0xFFFFFFFF);
B1560:
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B1569; }
namespace\f64($l12);
B1569:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l9 + 48)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l9 + 40)));
namespace\__storeI64($l12, (namespace\__loadI64($l9 + 32)));
namespace\__storeI328($l0 + 3494, 0);
namespace\__storeF64($l0 + 3368, $l2);
B1524:
$t495 = namespace\__loadI328U($l9 + 2641);
$t496 = namespace\__loadI328U($l9 + 2642);
$l3 = $t495 | $t496;
if (((namespace\__loadI328U($l0 + 3494)))) { goto B1587; }
$l2 = (namespace\__loadF64($l9 + 2576));
$l50 = (namespace\f440($l0));
if ((($l2 < $l50))) { goto B1591; }
if ((($l50 != $l50))) { goto B1591; }
if ((($l2 == $l50))) { goto B1600; }
$l2 = $l50;
goto B1591;
B1600:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1591:
$t504 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l2 + $t504);
$l2 = (namespace\__loadF64($l9 + 2576)) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1611; }
if ((($l2 != (0.0)))) { goto B1610; }
B1611:
$l2 = 0.0;
B1610:
$t508 = namespace\__loadF64($l0 + 3392);
namespace\__storeF64($l0 + 3392, $l2 + $t508);
B1587:
if (($l3 & 1)) { goto B1625; }
$l50 = (namespace\__loadF64($l0 + 3392));
$l2 = (namespace\__loadF64($l9 + 2584));
goto B1624;
B1625:
$l2 = (namespace\__loadF64($l9 + 2584));
namespace\__storeF64($l0 + 3392, $l2);
$l50 = $l2;
B1624:
$t513 = namespace\__loadF64($l9 + 2480);
$t514 = namespace\__loadF64($l9 + 2472);
$l2 = ($t513 - $t514) - ($l50 - $l2);
if (((((int)(($l2 > (0.0)))) === 0))) { goto B1316; }
if (((((int)(($l2 > (0.5)))) === 0))) { goto B1316; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B1316; }
$l33 = (namespace\__loadI32($l0 + 3448));
$l1 = (namespace\__loadI32($l9 + 2624));
$l41 = (int)(($l33 === $l1));
if ((((($l3 | $l41) & 1) === 0))) { goto B1316; }
if ((($l41 === 0))) { goto B1656; }
$t523 = namespace\__loadF64($l0 + 3368);
$t524 = namespace\__loadF64($l9 + 2536);
$l50 = $t523 - $t524;
if (((((int)(($l50 >= (0.0)))) === 0))) { goto B1659; }
if ((($l50 != (0.0)))) { goto B1319; }
B1659:
$l50 = 0.0;
goto B1319;
B1656:
$l39 = (namespace\__loadI64($l0 + 2872));
if (((($l1 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1320; }
namespace\f48(832887811, 270);
namespace\__trap();
B1322:
namespace\f48(832887811, 68);
namespace\__trap();
B1321:
namespace\f48(832887811, 156);
namespace\__trap();
B1320:
$l3 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B1318; }
$l41 = (namespace\__loadI32($l0 + 2864));
$t531 = namespace\__loadF64((($l41 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856);
$l51 = (namespace\__loadF64($l0 + 3384));
$t533 = namespace\__loadF64($l9 + 2536);
$l50 = ($t531 - $l51) - $t533;
if (((((int)(($l50 >= (0.0)))) === 0))) { goto B1688; }
if ((($l50 != (0.0)))) { goto B1687; }
B1688:
$l50 = 0.0;
B1687:
$l41 = ($l41 + 916) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l0 + 3376));
$l35 = $l33;
$l10 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l39 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l39;
$l38 = ((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l35;
$l1 = ($l41 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l1;
if ((($l38 === $l10))) { goto B1713; }
if ((($l29 === $l10))) { goto B1317; }
$l1 = ($l3 + 920) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if (((namespace\__loadI328U($l3)))) { continue 1; }
break;
}
$l47 = ((namespace\__loadF64((($l3 + 4294966380) & 0xFFFFFFFF) + 856)) - $l51) - $l49;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B1729; }
if ((($l47 != (0.0)))) { goto B1728; }
B1729:
$l47 = 0.0;
B1728:
$l50 = $l50 + $l47;
continue 1;
B1713:
break;
}
$l47 = (namespace\__loadF64($l0 + 3368)) - $l49;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B1745; }
if ((($l47 != (0.0)))) { goto B1744; }
B1745:
$l47 = 0.0;
B1744:
$l50 = $l50 + $l47;
B1319:
if (((((int)(($l2 > ($l50 + (0.02))))) === 0))) { goto B1316; }
$l47 = (namespace\f440($l0));
$l49 = (namespace\__loadF64($l0 + 3368));
$l2 = $l2 - $l50;
if (((((int)(($l2 <= ($l47 + (0.02))))) === 0))) { goto B1763; }
namespace\__storeI328($l0 + 3494, 0);
namespace\__storeF64($l0 + 3368, $l2 + $l49);
goto B1316;
B1763:
$l3 = 0;
namespace\__storeI328($l0 + 3494, 0);
namespace\__storeF64($l0 + 3368, $l47 + $l49);
$l2 = $l2 - $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 > (0.02)))) === 0))) { goto B1316; }
if ((($l3 > 255))) { goto B1316; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B1316; }
if (((((int)(((F455::run($l0)) >= (1.0)))) === 0))) { goto B1316; }
F453::run($l0);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B1316; }
$l50 = $l2;
$l47 = (namespace\f440($l0));
if ((($l2 < $l47))) { goto B1792; }
$l50 = $l2;
if ((($l47 != $l47))) { goto B1792; }
if ((($l2 == $l47))) { goto B1800; }
$l50 = $l47;
goto B1792;
B1800:
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1792:
namespace\__storeI328($l0 + 3494, 0);
$t563 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l50 + $t563);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l50;
continue 1;
}
B1318:
namespace\f45(832887811, 289);
namespace\__trap();
B1317:
namespace\f48(832887811, 297);
namespace\__trap();
B1316:
namespace\__storeF64($l0 + 3376, (namespace\__loadF64($l9 + 2448)));
namespace\__storeF64($l0 + 3384, (namespace\__loadF64($l9 + 2456)));
$l3 = (namespace\__loadI328U($l0 + 3495));
if (($l3)) { goto B1832; }
if (((((int)(((namespace\__loadF64($l9 + 2472)) > (0.0)))) === 0))) { goto B1832; }
$l2 = (namespace\f440($l0));
if (((((int)(((namespace\__loadF64($l9 + 2472)) > ($l2 + (0.02))))) === 0))) { goto B1842; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B1842; }
F453::run($l0);
B1842:
if (((namespace\__loadI328U($l0 + 3495)))) { goto B1830; }
namespace\__storeI328($l0 + 3494, 0);
$t577 = namespace\__loadF64($l0 + 3368);
$t578 = namespace\__loadF64($l9 + 2472);
namespace\__storeF64($l0 + 3368, $t577 + $t578);
goto B1831;
B1832:
if (($l3)) { goto B1830; }
B1831:
$l38 = (namespace\__loadI64($l9 + 2376));
if ((($l38 === 0))) { goto B1828; }
$l2 = 0.0;
$l1 = 0;
if ((((namespace\__loadI328U($l9 + 2645)) === 0))) { goto B1869; }
$t584 = namespace\__loadI32($l0 + 3448);
$t585 = namespace\__loadI32($l0 + 3456);
if ((($t584 <= $t585))) { goto B1869; }
if (((((namespace\__loadI328U($l9 + 2008)) & 255) === 0))) { goto B1869; }
$t589 = F443::run($l0);
$t590 = namespace\__loadF64($l0 + 3368);
$t591 = namespace\__loadF64($l9 + 2024);
$t592 = namespace\__loadF64($l9 + 2040);
$l2 = ($t589 + $t590) - ($t591 + $t592);
$l1 = 1;
$l38 = (namespace\__loadI64($l9 + 2376));
B1869:
$l41 = (namespace\__loadI32($l9 + 2368));
$l10 = 0;
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
$l29 = (namespace\__loadI64($l9 + 2384));
namespace\__storeI64($l19 + 16, 0);
F660::run(0, 0, 0);
namespace\__zero24($l19);
$l3 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 !== $l10))) { goto B1906; }
$l35 = $l38;
goto B1905;
B1906:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1096) & 0xFFFFFFFF, $l3, 120);
if ((($l29 !== 0))) { goto B1913; }
if ((((namespace\__loadI328U($l9 + 1096)) !== 1))) { goto B1913; }
F816::run(($l9 + 1096) & 0xFFFFFFFF);
B1913:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1216) & 0xFFFFFFFF, ($l9 + 1096) & 0xFFFFFFFF, 120);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B1904; }
$l35 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((((namespace\__loadI328U($l9 + 1216)) !== 1))) { goto B1905; }
F634::run(($l9 + 1096) & 0xFFFFFFFF);
B1905:
$l10 = (namespace\__loadI64(0 + 1299352));
$l39 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l10 & -4294967296));
if ((($l41 === 0))) { goto B1829; }
if ((($l29 === 0))) { goto B1829; }
$l10 = (\is_int($v64 = $l38 - $l35) ? $v64 : namespace\__sub64($l38, $l35));
$l10 = ((($l38 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l3 = ($l41 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l10 === 0))) === 0))) { goto B1944; }
$l38 = 0;
goto B1829;
B1944:
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B1950; }
F634::run($l3);
B1950:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = ($l3 + 120) & 0xFFFFFFFF;
continue 1;
}
B1904:
$t610 = namespace\__loadF64($l9 + 2440);
F624::run($l0, ($l9 + 1216) & 0xFFFFFFFF, $t610, $l1, $l2, $l4, $l5, $l6, $l7, $l8);
if ((((namespace\__loadI328U($l9 + 1216)) !== 1))) { goto B1963; }
F634::run(($l9 + 1216) & 0xFFFFFFFF);
B1963:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 120) & 0xFFFFFFFF;
continue 1;
}
B1830:
$t613 = namespace\__loadI32($l9 + 2368);
$t614 = namespace\__loadI64($l9 + 2376);
$t615 = namespace\__loadI64($l9 + 2384);
F660::run($t613, $t614, $t615);
goto B1827;
B1829:
F660::run($l41, $l38, $l29);
namespace\__storeI6432(0 + 1299352, $l39);
goto B1826;
B1828:
$t616 = namespace\__loadI32($l9 + 2368);
$t617 = namespace\__loadI64($l9 + 2384);
F660::run($t616, 0, $t617);
B1827:
namespace\__zero24($l19);
B1826:
namespace\__storeI32($l0 + 3456, (namespace\__loadI32($l9 + 2632)));
namespace\__storeF64($l0 + 3400, (namespace\__loadF64($l9 + 2560)));
namespace\__storeF64($l0 + 3408, (namespace\__loadF64($l9 + 2568)));
$t621 = namespace\__loadI32($l9 + 2628);
$t622 = namespace\__loadF64($l9 + 2552);
$t623 = namespace\__loadI32($l9 + 2624);
$t624 = namespace\__loadF64($l9 + 2536);
F682::run($l0, $t621, $t622, $t623, $t624);
if ((((namespace\__loadI328U($l9 + 2644)) !== 1))) { goto B2005; }
$l3 = (namespace\__loadI32($l9 + 2624));
if ((((namespace\__loadI328U($l9 + 2650)) === 0))) { goto B2011; }
F762::run(($l9 + 56) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l9 + 56)))) { goto B2011; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 848) & 0xFFFFFFFF, $l17, 248);
$l1 = (namespace\__loadI32($l9 + 1084));
$l3 = (($l1 > $l3)) ? $l1 : $l3;
F763::run(($l9 + 848) & 0xFFFFFFFF);
B2011:
$l1 = (namespace\__loadI328U($l9 + 2008));
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, $l16, 119);
namespace\__fill($__bloodpdfEngineM, ($l9 + 2008) & 0xFFFFFFFF, 0, 120);
if ((($l1 === 0))) { goto B2004; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 736) & 0xFFFFFFFF, $l15, 112);
$t635 = namespace\__loadF64($l9 + 2440);
$t636 = namespace\__loadI32($l9 + 2624);
$t637 = namespace\__loadF64($l9 + 2536);
$t638 = namespace\__loadI64($l9 + 2544);
$t639 = namespace\__loadI32($l9 + 2176);
$l10 = (namespace\__loadI64($l9 + 2184));
$t641 = namespace\__loadF64($l9 + 2464);
$t642 = namespace\__loadF64($l9 + 2472);
$t643 = namespace\__loadI328U($l9 + 2646);
$t644 = namespace\__loadF64($l9 + 2504);
$t645 = namespace\__loadF64($l9 + 2520);
F764::run($l0, ($l9 + 736) & 0xFFFFFFFF, $t635, $t636, $t637, $t638, (($l10 === 0)) ? 1299584 : $t639, $l10, $t641, $t642, $t643, $t644, (int)(($t645 >= (0.0))), $l3);
$t646 = namespace\__loadI32($l9 + 768);
$t647 = namespace\__loadI64($l9 + 776);
$t648 = namespace\__loadI64($l9 + 784);
namespace\f442($t646, $t647, $t648);
if ((((namespace\__loadI64($l9 + 2192)) === 0))) { goto B2003; }
namespace\f80((namespace\__loadI6432U($l9 + 2176)));
goto B2003;
B2005:
if ((((namespace\__loadI328U($l9 + 2008)) !== 1))) { goto B2056; }
F634::run(($l9 + 2008) & 0xFFFFFFFF);
B2056:
namespace\__fill($__bloodpdfEngineM, ($l9 + 2008) & 0xFFFFFFFF, 0, 120);
if ((((namespace\__loadI64($l9 + 2192)) === 0))) { goto B2003; }
namespace\f80((namespace\__loadI6432U($l9 + 2176)));
goto B2003;
B2004:
if ((((namespace\__loadI64($l9 + 2192)) === 0))) { goto B2003; }
namespace\f80((namespace\__loadI6432U($l9 + 2176)));
B2003:
namespace\__zero24($l18);
if ((((namespace\__loadI328U($l9 + 2649)) !== 1))) { goto B2079; }
$l3 = (namespace\__loadI32($l0 + 3472));
if ((($l3 === 0))) { goto B2079; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 3472, $l3);
if (($l3)) { goto B2079; }
$t665 = namespace\__loadI6432U($l0 + 3448);
F456::run($l0, $l4, $l5, $l6, $l7, $l8, $t665);
B2079:
if (((namespace\__loadI328U($l0 + 3495)))) { goto B2094; }
$t668 = namespace\__loadI328U($l9 + 2640);
F631::run($l0, $t668);
B2094:
$l10 = (namespace\__loadI64($l9 + 2664));
if ((($l10 === 0))) { continue 1; }
$l1 = (namespace\__loadI32($l0 + 3448));
$l3 = ((namespace\__loadI32($l9 + 2656)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 648))) & 0xFFFFFFFF;
$l41 = ($l3 + 4294967276) & 0xFFFFFFFF;
$t673 = namespace\__loadI32($l41);
if ((($l1 === $t673))) { goto B2105; }
namespace\__storeI32($l41, $l1);
$t675 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64((($l3 + 4294967256) & 0xFFFFFFFF), $t675);
continue 1;
B2105:
$l3 = ($l3 + 4294967256) & 0xFFFFFFFF;
$l50 = (namespace\__loadF64($l3));
$l2 = (namespace\__loadF64($l0 + 3368));
if ((($l50 > $l2))) { goto B2119; }
if ((($l2 != $l2))) { goto B2119; }
if ((($l50 == $l2))) { goto B2129; }
$l50 = $l2;
goto B2119;
B2129:
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l50))[1]))))[1];
B2119:
namespace\__storeF64($l3, $l50);
continue 1;
}
B60:
$t681 = namespace\__loadI32($l9 + 2656);
$t682 = namespace\__loadI64($l9 + 2672);
F817::run($t681, $l10, $t682);
B52:
$__bloodpdfEngineG0 = ($l9 + 3088) & 0xFFFFFFFF;
}
}
