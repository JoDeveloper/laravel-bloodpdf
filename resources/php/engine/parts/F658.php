<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F658 {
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
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l9 = ($__bloodpdfEngineG0 - 2960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
if (((namespace\__loadI328U($l0 + 3271)))) { goto B52; }
namespace\__zero24($l9 + 2552);
namespace\__storeI328($l9 + 680, 0);
if (((F602::run($l0, $l1, $l2, $l3, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8)) & 1)) { goto B61; }
$l10 = (namespace\__loadI64($l9 + 2560));
goto B60;
B61:
$l11 = ($l0 + 3000) & 0xFFFFFFFF;
$l12 = ($l0 + 2688) & 0xFFFFFFFF;
$l13 = ($l0 + 2144) & 0xFFFFFFFF;
$l14 = ($l0 + 1304) & 0xFFFFFFFF;
$l15 = ($l9 + 63) & 0xFFFFFFFF;
$l16 = (($l9 + 1928) & 0xFFFFFFFF) | 1;
$l17 = ((($l9 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l9 + 2088) & 0xFFFFFFFF;
$l19 = ($l9 + 2280) & 0xFFFFFFFF;
$l20 = ($l9 + 2208) & 0xFFFFFFFF;
$l21 = ($l9 + 2160) & 0xFFFFFFFF;
$l22 = ($l9 + 2232) & 0xFFFFFFFF;
$l23 = ((($l9 + 1928) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l24 = ($l9 + 2184) & 0xFFFFFFFF;
$l25 = ($l9 + 2136) & 0xFFFFFFFF;
$l26 = ($l9 + 2112) & 0xFFFFFFFF;
$l27 = ((($l9 + 1928) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l28 = ($l9 + 2256) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (namespace\__loadI64($l9 + 2560));
if (((((int)(($l10 === 0))) === 0))) { goto B89; }
$l10 = 0;
goto B60;
B89:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2560, $l10);
$t7 = namespace\__loadI32($l9 + 2552);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, ($t7 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (namespace\__loadI64($l9 + 2504));
$l30 = (namespace\__loadI64($l9 + 2512));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B101; }
if (((namespace\__loadI328U($l0 + 3271)) & 1)) { goto B101; }
$l31 = (namespace\__loadI64($l9 + 2264));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B146; }
$l32 = (namespace\__loadI32($l9 + 2256));
$l33 = ($l29 & 0xFFFFFFFF);
$l34 = (($l33 * 112) & 0xFFFFFFFF);
$l1 = ($l32 + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B151; }
if ((((namespace\__loadI328U($l1 + 110)) !== 3))) { goto B151; }
$t20 = namespace\__loadI64($l9 + 2400);
if ((((1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B163; }
if (((((namespace\__loadI64($l9 + 2408)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B151; }
B163:
$l35 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l36 = namespace\__add64(((\is_int($v64 = $l29 - $l30) ? $v64 : namespace\__sub64($l29, $l30))), 1);
$l37 = namespace\__add64(((\is_int($v64 = $l29 - $l31) ? $v64 : namespace\__sub64($l29, $l31))), 1);
$l3 = ($l1 + 222) & 0xFFFFFFFF;
$l38 = 0;
$l39 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l38;
if (((((\is_int($v64 = $l36 + $l10) ? $v64 : namespace\__add64($l36, $l10))) === 0))) { goto B177; }
if (((((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))) === 0))) { goto B145; }
$l40 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if (((namespace\__loadI328U((($l3 + 4294967186) & 0xFFFFFFFF))))) { goto B186; }
$l35 = $l39;
$l30 = $l40;
goto B177;
B186:
$l38 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l41 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$l39 = $l40;
if ((($l41 === 3))) { continue 1; }
break;
}
$l35 = (\is_int($v64 = $l29 + $l10) ? $v64 : namespace\__add64($l29, $l10));
$l30 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
B177:
$l10 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
if (((($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B151; }
namespace\__storeI64($l9 + 2504, $l30);
namespace\f78(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 648522105);
namespace\__storeI64($l9 + 2944, 0);
namespace\__storeI32($l9 + 2940, 0);
namespace\__storeI64($l9 + 2952, (namespace\__loadI64($l9 + 24)));
namespace\__storeI6432($l9 + 2936, (namespace\__loadI64($l9 + 8)));
$l3 = ($l33 << (3 & 31)) & 0xFFFFFFFF;
$l10 = $l29;
$l1 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadF64($l1));
if (((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B220; }
$t35 = namespace\__loadI64($l9 + 2120);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B144; }
$l2 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2112)) + $l3) & 0xFFFFFFFF))) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B231; }
if ((($l2 != (0.0)))) { goto B230; }
B231:
$l2 = 0.0;
B230:
namespace\__storeF64((namespace\f74(($l9 + 2936) & 0xFFFFFFFF, 8, 648522105)), $l2);
$t42 = namespace\__loadI64($l9 + 2144);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B143; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ((namespace\__loadI32($l9 + 2136)) + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B220:
namespace\__storeF64($l9 + 2496, $l2);
$l42 = (\is_int($v64 = 0 - $l29) ? $v64 : namespace\__sub64(0, $l29));
$l43 = (namespace\__loadI32($l9 + 2936));
$l33 = ($l43 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l9 + 2944));
$l40 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B113; }
if (((namespace\__loadI328U($l0 + 3271)))) { goto B114; }
$l37 = (\is_int($v64 = $l42 + $l40) ? $v64 : namespace\__add64($l42, $l40));
$l3 = ($l40 & 0xFFFFFFFF);
$l44 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l34 = (($l3 * 112) & 0xFFFFFFFF);
$l31 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
$l32 = ($l43 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l45 = (namespace\f464($l0));
$t51 = namespace\__loadI64($l0 + 2648);
$l3 = (namespace\__loadI32($l0 + 3224));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B142; }
$l41 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l41 + 744));
$l2 = (namespace\__loadF64($l41 + 896));
$l46 = 0.0;
$l10 = 0;
$l3 = $l44;
$l1 = $l34;
$l47 = (namespace\__loadF64($l41 + 888));
$l48 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = (\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10));
$l41 = (int)((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)));
if (($l41)) { goto B298; }
if ((($l10 !== 0))) { goto B306; }
$l49 = 0.0;
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B305; }
B306:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B141; }
$l49 = (namespace\__loadF64((($l33 + $l3) & 0xFFFFFFFF)));
B305:
$t64 = namespace\__loadI64($l9 + 2144);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B140; }
$t66 = namespace\__loadI64($l9 + 2120);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B139; }
$t68 = namespace\__loadI64($l9 + 2264);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B138; }
$l50 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2112)) + $l3) & 0xFFFFFFFF)));
$l51 = (namespace\__loadF64((((namespace\__loadI32($l9 + 2136)) + $l3) & 0xFFFFFFFF)));
$t74 = namespace\__loadI32($l9 + 2256);
F616::run(($l9 + 2688) & 0xFFFFFFFF, $l0, ($t74 + $l1) & 0xFFFFFFFF, $l48, $l2, $l39);
$l50 = $l51 - $l50;
$l48 = (namespace\__loadF64($l9 + 2688));
$l2 = $l45 - ($l48 - $l47);
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B338; }
if ((($l2 != (0.0)))) { goto B337; }
B338:
$l2 = 0.0;
B337:
$l46 = ($l46 + $l49) + $l50;
if (((((int)(($l46 <= ($l2 + (0.02))))) === 0))) { goto B298; }
$l39 = (namespace\__loadI64($l9 + 2704));
$l2 = (namespace\__loadF64($l9 + 2696));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B298:
$l3 = (namespace\__loadI328U($l0 + 3270));
$l38 = (namespace\__loadI64($l9 + 2400));
if (($l41)) { goto B366; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B366; }
if (($l3 & 1)) { goto B366; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B137; }
namespace\__storeI64($l32, 0);
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 1; }
if ((((namespace\__loadI64($l9 + 2952)) === 0))) { continue 3; }
namespace\f85($l43);
continue 3;
B366:
$l1 = (int)(($l10 !== 0));
if (($l1)) { goto B275; }
if (($l3 & 1)) { goto B275; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B136; }
namespace\__storeI64($l32, 0);
F467::run($l0);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l9 + 2952)) === 0))) { continue 2; }
namespace\f85($l43);
continue 2;
B275:
$l39 = ($l1) ? $l10 : 1;
$l10 = (\is_int($v64 = $l40 + $l39) ? $v64 : namespace\__add64($l40, $l39));
if (((($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B135; }
$l10 = (\is_int($v64 = $l30 - $l10) ? $v64 : namespace\__sub64($l30, $l10));
if (((($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B134; }
if ((($l10 === 0))) { goto B413; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B413; }
$l31 = (namespace\__loadI64($l9 + 2408));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B413; }
$l10 = (\is_int($v64 = $l31 - $l10) ? $v64 : namespace\__sub64($l31, $l10));
$l31 = (\is_int($v64 = $l39 - $l10) ? $v64 : namespace\__sub64($l39, $l10));
$l31 = ((($l38 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : $l38;
$l39 = ((($l10 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? (((($l31 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l31 : $l39) : $l38;
B413:
$l3 = ($l33 + $l44) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l10))) { goto B429; }
if ((($l10 !== 0))) { goto B435; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B434; }
B435:
if ((!namespace\__ltu64(((\is_int($v64 = $l37 + $l10) ? $v64 : namespace\__add64($l37, $l10))), $l36))) { goto B133; }
$l2 = (namespace\__loadF64($l3));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B434; }
$t111 = namespace\f464($l0);
if (((((int)(($l2 <= $t111))) === 0))) { goto B434; }
$t113 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l2 + $t113);
B434:
$l38 = (namespace\__loadI64($l9 + 2264));
if ((!namespace\__ltu64(((\is_int($v64 = $l40 + $l10) ? $v64 : namespace\__add64($l40, $l10))), $l38))) { goto B132; }
$l1 = (namespace\__loadI32($l9 + 2256));
$l2 = (namespace\__loadF64($l9 + 2352));
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B462; }
namespace\__store24($l9 + 2688, 0, $l38, $l1);
F625::run(($l9 + 2688) & 0xFFFFFFFF, $l38, $l38, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l1 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l1);
B462:
F618::run($l0, ($l1 + $l34) & 0xFFFFFFFF, $l2);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 112) & 0xFFFFFFFF;
continue 1;
}
B429:
$l3 = (namespace\__loadI32($l0 + 3224));
$t124 = namespace\__loadI32($l9 + 2536);
if ((($l3 === $t124))) { goto B488; }
namespace\__storeI32($l9 + 2536, $l3);
$l2 = (namespace\__loadF64($l0 + 3144));
goto B487;
B488:
$l2 = (namespace\__loadF64($l9 + 2520));
$l49 = (namespace\__loadF64($l0 + 3144));
if ((($l2 > $l49))) { goto B487; }
if ((($l49 != $l49))) { goto B487; }
if ((($l2 == $l49))) { goto B507; }
$l2 = $l49;
goto B487;
B507:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B487:
namespace\__storeF64($l9 + 2520, $l2);
$l40 = (\is_int($v64 = $l39 + $l40) ? $v64 : namespace\__add64($l39, $l40));
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { continue 1; }
$l10 = (\is_int($v64 = $l40 - $l29) ? $v64 : namespace\__sub64($l40, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B131; }
namespace\__storeI64((($l43 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F467::run($l0);
continue 1;
}
B151:
$l10 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
namespace\__storeI64($l9 + 2504, $l10);
$l43 = (namespace\__loadI328U($l1));
if (($l43)) { goto B530; }
$l44 = 0;
$l49 = 0.0;
$l2 = 0.0;
$l41 = 0;
$l3 = 0;
goto B529;
B530:
$t136 = namespace\__loadI64($l0 + 1568);
$l3 = (namespace\__loadI32($l1 + 92));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t136 ^ \PHP_INT_MIN)))) { goto B130; }
$l41 = ((namespace\__loadI32($l0 + 1560)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (int)((((namespace\__loadI328U($l41 + 3036)) & 6) === 2));
$l44 = (namespace\__loadI328U($l41 + 3088));
$l41 = (namespace\__loadI328U($l41 + 3087));
$l49 = (namespace\__loadF64($l1 + 32));
$l2 = (namespace\__loadF64($l1 + 16));
B529:
$t145 = namespace\__loadI64($l9 + 2192);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B129; }
$l1 = (namespace\__loadI328U((((namespace\__loadI32($l9 + 2184)) + $l33) & 0xFFFFFFFF)));
if (($l3)) { goto B121; }
if (((($l41 & 255) === 0))) { goto B568; }
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B571; }
namespace\__store24($l9 + 2688, 0, $l31, $l32);
F625::run(($l9 + 2688) & 0xFFFFFFFF, $l31, $l31, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l32 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l32);
$l43 = (namespace\__loadI328U((($l32 + $l34) & 0xFFFFFFFF)));
B571:
$l3 = ($l32 + $l34) & 0xFFFFFFFF;
namespace\__storeI328($l3, 0);
if (((($l43 & 255) === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2832) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 104);
$t158 = namespace\__loadF64($l9 + 2352);
$t159 = namespace\__loadF64($l9 + 2496);
F462::run($l0, ($l9 + 2832) & 0xFFFFFFFF, $t158, $l41, $l44, $l2, $l49, $l1, $t159, (int)(($l29 === 0)), $l23, $l4, $l5, $l6, $l7, $l8);
continue 1;
B568:
if (((F465::run($l0, $l23, $l44, $l2, $l1)) & 1)) { goto B123; }
$t162 = namespace\__loadF64($l9 + 2496);
$l46 = $l2 - $t162;
$l41 = (namespace\__loadI328U($l0 + 3270));
if ((($l41 === 1))) { goto B124; }
if (((F466::run($l1)) & 1)) { goto B124; }
$l48 = (namespace\f464($l0));
if (((((int)(($l46 > ($l48 + (0.02))))) === 0))) { goto B613; }
F467::run($l0);
$l41 = (namespace\__loadI328U($l9 + 2304));
if ((($l41 !== 1))) { goto B122; }
$t171 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B128; }
$l41 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B123; }
$t176 = namespace\__loadI64($l0 + 1568);
$l44 = (namespace\__loadI32($l41 + 92));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN)))) { goto B127; }
$t179 = namespace\__loadF64($l9 + 2312);
$l51 = (($l29 === 0)) ? $l46 : ($l46 - $t179);
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1608) & 0xFFFFFFFF))))) { goto B639; }
$t183 = namespace\__loadF64($l9 + 2344);
$l41 = (namespace\__loadI328U($l9 + 2336));
$l50 = $l51 - (($l41) ? $t183 : (0.0));
goto B638;
B639:
$t185 = namespace\__loadI64($l0 + 2280);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B126; }
$l50 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2272)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l41 = (namespace\__loadI328U($l9 + 2336));
B638:
if (((($l41 & 255) !== 1))) { goto B661; }
$t192 = namespace\__loadF64($l9 + 2344);
$l45 = $l50 + $t192;
if ((($l51 < $l45))) { goto B661; }
if ((($l45 != $l45))) { goto B661; }
if ((($l51 == $l45))) { goto B670; }
$l51 = $l45;
goto B661;
B670:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
B661:
$l51 = $l51 - $l48;
$l46 = $l46 - $l48;
if ((($l50 < $l46))) { goto B679; }
if ((($l46 != $l46))) { goto B679; }
if ((($l50 == $l46))) { goto B685; }
$l50 = $l46;
goto B679;
B685:
$l50 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l50))[1]))))[1];
B679:
if ((($l51 > $l50))) { goto B693; }
if ((($l50 != $l50))) { goto B693; }
if ((($l51 == $l50))) { goto B698; }
$l51 = $l50;
goto B693;
B698:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B693:
if (((((int)(($l51 > (0.0)))) === 0))) { goto B123; }
$l46 = (namespace\f464($l0));
if ((($l51 < $l46))) { goto B708; }
if ((($l46 != $l46))) { goto B708; }
if ((($l51 == $l46))) { goto B715; }
$l51 = $l46;
goto B708;
B715:
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l51))[1]))))[1];
B708:
namespace\__storeI328($l0 + 3270, 0);
$t207 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l51 + $t207);
goto B123;
B613:
if ((($l46 > (0.0)))) { goto B125; }
if (((((int)(($l46 < (0.0)))) === 0))) { goto B123; }
$l48 = (namespace\__loadF64($l0 + 3144));
$l46 = $l46 + $l48;
if ((($l48 < (0.0)))) { goto B735; }
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B738; }
if ((($l46 != (0.0)))) { goto B735; }
B738:
$l46 = 0.0;
B735:
namespace\__storeF64($l0 + 3144, $l46);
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
$t214 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l46 + $t214);
goto B123;
B124:
if ((($l29 !== 0))) { goto B123; }
if ((($l41 === 0))) { goto B123; }
if (((((int)(($l46 > (0.0)))) === 0))) { goto B123; }
$t218 = namespace\f464($l0);
if (((((int)(($l46 <= $t218))) === 0))) { goto B123; }
$t220 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l46 + $t220);
B123:
$l41 = (namespace\__loadI328U($l9 + 2304));
B122:
namespace\__storeF64($l9 + 2496, $l49 + $l2);
if (((($l41 & 255) === 0))) { goto B121; }
$t223 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t223 ^ \PHP_INT_MIN)))) { goto B119; }
$l41 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l41)) === 0))) { goto B121; }
$t228 = namespace\__loadI64($l0 + 1568);
$l44 = (namespace\__loadI32($l41 + 92));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t228 ^ \PHP_INT_MIN)))) { goto B844; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1656) & 0xFFFFFFFF))))) { goto B843; }
$l38 = 0;
$l39 = 0;
goto B842;
B844:
namespace\f48(324261052, 799);
namespace\__trap();
B843:
$t234 = namespace\__loadI64($l0 + 2280);
$l41 = (namespace\__loadI32($l41 + 96));
if ((!(($l41 ^ \PHP_INT_MIN) < ($t234 ^ \PHP_INT_MIN)))) { goto B120; }
$l39 = (namespace\__loadI64((((((namespace\__loadI32($l0 + 2272)) + ((($l41 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
$l38 = 1;
B842:
namespace\__storeI64($l9 + 2344, $l39);
namespace\__storeI64($l9 + 2336, $l38);
B121:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B875; }
$l38 = (namespace\__loadI64($l9 + 2240));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B874; }
$l41 = (namespace\__loadI32($l9 + 2232));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B875; }
if (((F466::run($l1)) & 1)) { goto B875; }
$t248 = namespace\__loadI64($l9 + 2512);
$t249 = namespace\__loadI32($l9 + 2112);
$l39 = (namespace\__loadI64($l9 + 2120));
$t251 = namespace\__loadI32($l9 + 2136);
$l35 = (namespace\__loadI64($l9 + 2144));
$t253 = namespace\__loadI32($l9 + 2160);
$l40 = (namespace\__loadI64($l9 + 2168));
$t255 = namespace\__loadI32($l9 + 2184);
$l36 = (namespace\__loadI64($l9 + 2192));
$t257 = namespace\__loadI32($l9 + 2208);
$l37 = (namespace\__loadI64($l9 + 2216));
$l2 = (F468::run($l29, $t248, (($l39 === 0)) ? 1299392 : $t249, $l39, (($l35 === 0)) ? 1299392 : $t251, $l35, (($l40 === 0)) ? 1299392 : $t253, $l40, (($l36 === 0)) ? 1299392 : $t255, $l36, (($l37 === 0)) ? 1299392 : $t257, $l37, $l41, $l38));
if (((((int)(($l2 > (0.0)))) === 0))) { goto B875; }
$t261 = namespace\f464($l0);
if (((((int)(($l2 > ($t261 + (0.02))))) === 0))) { goto B875; }
$t263 = F451::run($l0);
if (((((int)(($l2 <= ($t263 + (0.02))))) === 0))) { goto B875; }
F467::run($l0);
B875:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B115; }
if (((((int)(((namespace\__loadF64($l9 + 2384)) > (0.0)))) === 0))) { goto B115; }
if (((namespace\__loadI328U($l9 + 2547)) & 1)) { goto B115; }
if (((namespace\__loadI328U($l9 + 2541)) & 1)) { goto B115; }
$l38 = (namespace\__loadI64($l9 + 2240));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B931; }
$l41 = (namespace\__loadI32($l9 + 2232));
if ((((namespace\__loadI328U((($l41 + $l33) & 0xFFFFFFFF))) !== 1))) { goto B115; }
if (((F466::run($l1)) & 1)) { goto B115; }
$t280 = namespace\__loadI64($l9 + 2512);
$t281 = F777::run($l41, $l38, $l10, $t280);
$t282 = namespace\__loadI64($l9 + 2512);
if ((($t281 !== $t282))) { goto B115; }
$l52 = 1;
$t284 = namespace\__loadI32($l0 + 3224);
$t285 = namespace\__loadI32($l9 + 2528);
if ((($t284 !== $t285))) { goto B950; }
$t287 = namespace\__loadF64($l0 + 3144);
$t288 = namespace\__loadF64($l9 + 2448);
$t289 = namespace\__loadF64($l9 + 2376);
if (((((int)(($t287 <= (($t288 + $t289) + (0.5))))) === 0))) { goto B950; }
$l52 = 0;
B950:
$l2 = (namespace\f464($l0));
$t292 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN)))) { goto B964; }
$t294 = namespace\__loadI32($l9 + 2256);
$t295 = F620::run($l0, ($t294 + $l34) & 0xFFFFFFFF);
$l46 = $l2 - $t295;
$l2 = $l46 + (0.02);
if (((((int)(($l49 <= $l2))) === 0))) { goto B115; }
$t297 = namespace\__loadF64($l9 + 2480);
$l48 = $l49 + $t297;
$t298 = namespace\__loadF64($l9 + 2384);
if (((((int)((($l48 + $t298) > $l2))) === 0))) { goto B115; }
if ((((namespace\__loadI328U($l9 + 2542)) !== 1))) { goto B979; }
if (((namespace\__loadI328U($l9 + 2304)) & 255)) { goto B979; }
if (((((int)(($l48 <= $l2))) === 0))) { goto B115; }
B979:
$t305 = namespace\__loadI64($l9 + 2264);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t305 ^ \PHP_INT_MIN)))) { goto B989; }
$l1 = ((namespace\__loadI32($l9 + 2256)) + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B116; }
$l32 = (namespace\__loadI32($l0 + 1568));
$l53 = 0;
$l54 = ($l1 + 8) & 0xFFFFFFFF;
$l33 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = (namespace\__loadI32($l33 + 84));
if ((($l41 >= $l32))) { goto B1003; }
$l44 = ($l33 + 40) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l44)) === 0))) { goto B116; }
$l1 = (namespace\__loadI328U($l33 + 102));
if ((($l1 === 5))) { goto B116; }
if ((($l1 === 10))) { goto B116; }
$l43 = (namespace\__loadI32($l0 + 1560));
$l41 = ($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F606::run($l41)) & 1)) { goto B116; }
if ((($l53 > 255))) { goto B116; }
if (((((namespace\__loadI328U($l41 + 3084)) & 255) === 2))) { goto B116; }
if (((((F651::run($l33, $l14)) & 1) === 0))) { goto B1031; }
if (((((F778::run($l33, $l14)) & 1) === 0))) { goto B116; }
goto B117;
B1031:
$l55 = (F614::run($l33));
$l38 = (namespace\__loadI64($l44));
if (($l55 & 1)) { goto B118; }
$l39 = 0;
$l55 = 1;
$l44 = (int)(($l1 !== 6));
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ((namespace\__mul32((($l39 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
$l10 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l10))) { goto B1059; }
$l41 = (namespace\__loadI32($l33 + 32));
if (($l44)) { goto B1064; }
$t335 = ((namespace\__loadI328U((((($l41 + $l1) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF))) + 4294967288) & 0xFFFFFFFF;
if ($t335 === 0) { goto B1064; } elseif ($t335 === 1) { goto B1056; } elseif ($t335 === 2) { goto B1064; } else { goto B1056; }
B1064:
$l41 = ($l41 + $l1) & 0xFFFFFFFF;
if (((F779::run((namespace\__loadI32($l41)), $l14)) & 1)) { goto B1056; }
$l41 = (namespace\__loadI32($l41));
if ((($l41 >= $l32))) { goto B1058; }
if (((namespace\__loadI328U((((($l43 + ((($l41 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))))) { goto B1056; }
$l39 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = $l55 & 1;
$l55 = 0;
$l35 = $l10;
if (($l1)) { continue 2; }
goto B117;
B1059:
if (($l55 & 1)) { goto B116; }
if (((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1057; }
namespace\f48(954090649, 126);
namespace\__trap();
B1058:
namespace\f48(954090649, 99);
namespace\__trap();
B1057:
$l53 = ($l53 + 1) & 0xFFFFFFFF;
$l33 = ((namespace\__loadI32($l33 + 32)) + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
continue 3;
B1056:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B1003:
namespace\f48(954090649, 1);
namespace\__trap();
B989:
namespace\f48(324261052, 989);
namespace\__trap();
B964:
namespace\f48(324261052, 945);
namespace\__trap();
B931:
namespace\f48(324261052, 904);
namespace\__trap();
B874:
namespace\f48(324261052, 832);
namespace\__trap();
B120:
namespace\f48(324261052, 815);
namespace\__trap();
B119:
namespace\f48(324261052, 794);
namespace\__trap();
B118:
$t347 = namespace\__loadI6432U($l41 + 3000);
$t348 = namespace\__loadI6432U($l41 + 2996);
if ((namespace\__ltu64($l38, ((\is_int($v64 = $t347 + $t348) ? $v64 : namespace\__add64($t347, $t348)))))) { goto B116; }
B117:
$l2 = (F780::run($l54, $l14, $l13, 0));
$l1 = (namespace\__loadI32($l0 + 3224));
namespace\__storeI32($l9 + 2320, $l1);
$l2 = ($l46 - ($l49 - $l2)) + (0.1);
namespace\__storeF64($l9 + 2328, $l2);
$l10 = (namespace\__loadI64($l0 + 2648));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1148; }
$l41 = (namespace\__loadI32($l0 + 2640));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t355 = namespace\__loadF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l2 = $l2 + $t355;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B1158; }
namespace\__store24($l9 + 2688, 0, $l10, $l41);
F601::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
$l41 = (namespace\__loadI32($l9 + 2688));
$l10 = (namespace\__loadI64($l9 + 2696));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 2704)), $l10, $l41);
B1158:
namespace\__storeF64((((($l41 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
goto B115;
B1148:
namespace\f48(324261052, 1031);
namespace\__trap();
B116:
if (($l52)) { goto B1183; }
if (((((F669::run($l0)) & 1) === 0))) { goto B115; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B115; }
B1183:
F467::run($l0);
B115:
$l10 = (namespace\__loadI64($l9 + 2264));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1195; }
$l1 = (namespace\__loadI32($l9 + 2256));
if ((((namespace\__loadI64($l9 + 2272)) !== 0))) { goto B1202; }
namespace\__store24($l9 + 2688, 0, $l10, $l1);
F625::run(($l9 + 2688) & 0xFFFFFFFF, $l10, $l10, 648522105);
namespace\__storeI32($l9 + 2260, 0);
namespace\__storeI64($l9 + 2272, (namespace\__loadI64($l9 + 2704)));
namespace\__storeI64($l9 + 2264, (namespace\__loadI64($l9 + 2696)));
$l1 = (namespace\__loadI32($l9 + 2688));
namespace\__storeI32($l9 + 2256, $l1);
B1202:
$l1 = ($l1 + $l34) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l9 + 2688) & 0xFFFFFFFF, $l1, 112);
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 2688) & 0xFFFFFFFF, 112);
if ((($l3 === 0))) { goto B1224; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2576) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF, 112);
$t375 = namespace\f74($l19, 112, 648522105);
namespace\__copy($__bloodpdfEngineM, $t375, ($l9 + 2576) & 0xFFFFFFFF, 112);
continue 1;
B1224:
namespace\__storeI328($l9 + 2824, (namespace\__loadI328U($l9 + 2548)));
namespace\__storeF64($l9 + 2816, (namespace\__loadF64($l9 + 2424)));
namespace\__storeF64($l9 + 2808, (namespace\__loadF64($l9 + 2432)));
namespace\__storeI328($l9 + 2800, 1);
$t379 = namespace\__loadF64($l9 + 2352);
$t380 = namespace\__loadI328U($l9 + 2304);
$l3 = (F602::run($l0, ($l9 + 56) & 0xFFFFFFFF, $t379, $t380, ($l9 + 2552) & 0xFFFFFFFF, ($l9 + 2800) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8));
if ((((namespace\__loadI328U($l9 + 56)) !== 1))) { goto B1243; }
F613::run(($l9 + 56) & 0xFFFFFFFF);
B1243:
if (((($l3 & 1) === 0))) { goto B1249; }
$l10 = (namespace\__loadI64($l9 + 2560));
if ((($l10 === 0))) { goto B101; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l9 + 2560, $l10);
$t387 = namespace\__loadI32($l9 + 2552);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1304) & 0xFFFFFFFF, ($t387 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, ($l9 + 1928) & 0xFFFFFFFF, 624);
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 624);
F649::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 56) & 0xFFFFFFFF);
F649::run(($l9 + 2552) & 0xFFFFFFFF, ($l9 + 1304) & 0xFFFFFFFF);
continue 2;
B1249:
$l3 = (namespace\__loadI32($l0 + 3224));
$t389 = namespace\__loadI32($l9 + 2536);
if ((($l3 === $t389))) { goto B1266; }
namespace\__storeI32($l9 + 2536, $l3);
namespace\__storeF64($l9 + 2520, (namespace\__loadF64($l0 + 3144)));
continue 1;
B1266:
$l49 = (namespace\__loadF64($l9 + 2520));
$l2 = (namespace\__loadF64($l0 + 3144));
if ((($l49 > $l2))) { goto B1277; }
if ((($l2 != $l2))) { goto B1277; }
if ((($l49 == $l2))) { goto B1286; }
$l49 = $l2;
goto B1277;
B1286:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B1277:
namespace\__storeF64($l9 + 2520, $l49);
continue 1;
B1195:
namespace\f48(324261052, 1058);
namespace\__trap();
B114:
if ((((namespace\__loadI64($l9 + 2952)) === 0))) { continue 1; }
namespace\f85($l43);
continue 1;
B113:
if ((((namespace\__loadI64($l9 + 2952)) === 0))) { continue 1; }
namespace\f85($l43);
continue 1;
}
B101:
$l10 = (namespace\__loadI64($l0 + 2648));
$l1 = (namespace\__loadI32($l9 + 2320));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1319; }
$l3 = (namespace\__loadI32($l0 + 2640));
$l1 = (($l1 * 920) & 0xFFFFFFFF);
$t405 = namespace\__loadF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$t406 = namespace\__loadF64($l9 + 2328);
$l2 = $t405 - $t406;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B1332; }
namespace\__store24($l9 + 56, 0, $l10, $l3);
F601::run(($l9 + 56) & 0xFFFFFFFF, $l10, $l10, 1665775623);
$l3 = (namespace\__loadI32($l9 + 56));
$l10 = (namespace\__loadI64($l9 + 64));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 72)), $l10, $l3);
B1332:
namespace\__storeF64((((($l3 + $l1) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF), $l2);
if ((((namespace\__loadI328U($l9 + 2543)) !== 1))) { goto B1353; }
$t414 = namespace\__loadF64($l9 + 2392);
$t415 = namespace\__loadF64($l9 + 2384);
$l2 = $t414 - $t415;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1358; }
if ((($l2 != (0.0)))) { goto B1357; }
B1358:
$l2 = 0.0;
B1357:
$t418 = namespace\__loadI32($l9 + 2528);
$t419 = namespace\__loadF64($l9 + 2448);
F644::run($l0, $t418, $l2 + $t419);
namespace\__storeI64($l9 + 2480, 0);
if ((((namespace\__loadI64($l9 + 2128)) === 0))) { goto B1373; }
namespace\f85((namespace\__loadI6432U($l9 + 2112)));
B1373:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2152)) === 0))) { goto B1383; }
namespace\f85((namespace\__loadI6432U($l9 + 2136)));
B1383:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2176)) === 0))) { goto B1393; }
namespace\f85((namespace\__loadI6432U($l9 + 2160)));
B1393:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2200)) === 0))) { goto B1403; }
namespace\f85((namespace\__loadI6432U($l9 + 2184)));
B1403:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2224)) === 0))) { goto B1413; }
namespace\f85((namespace\__loadI6432U($l9 + 2208)));
B1413:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2248)) === 0))) { goto B1423; }
namespace\f85((namespace\__loadI6432U($l9 + 2232)));
B1423:
namespace\__zero24($l22);
$t438 = namespace\__loadI32($l9 + 2256);
$t439 = namespace\__loadI64($l9 + 2264);
$t440 = namespace\__loadI64($l9 + 2272);
F638::run($t438, $t439, $t440);
namespace\__zero24($l28);
goto B1352;
B1353:
if ((((namespace\__loadI64($l9 + 2128)) === 0))) { goto B1442; }
namespace\f85((namespace\__loadI6432U($l9 + 2112)));
B1442:
namespace\__zero24($l26);
if ((((namespace\__loadI64($l9 + 2152)) === 0))) { goto B1452; }
namespace\f85((namespace\__loadI6432U($l9 + 2136)));
B1452:
namespace\__zero24($l25);
if ((((namespace\__loadI64($l9 + 2176)) === 0))) { goto B1462; }
namespace\f85((namespace\__loadI6432U($l9 + 2160)));
B1462:
namespace\__zero24($l21);
if ((((namespace\__loadI64($l9 + 2200)) === 0))) { goto B1472; }
namespace\f85((namespace\__loadI6432U($l9 + 2184)));
B1472:
namespace\__zero24($l24);
if ((((namespace\__loadI64($l9 + 2224)) === 0))) { goto B1482; }
namespace\f85((namespace\__loadI6432U($l9 + 2208)));
B1482:
namespace\__zero24($l20);
if ((((namespace\__loadI64($l9 + 2248)) === 0))) { goto B1492; }
namespace\f85((namespace\__loadI6432U($l9 + 2232)));
B1492:
namespace\__zero24($l22);
$t459 = namespace\__loadI32($l9 + 2256);
$t460 = namespace\__loadI64($l9 + 2264);
$t461 = namespace\__loadI64($l9 + 2272);
F638::run($t459, $t460, $t461);
namespace\__zero24($l28);
$t462 = namespace\__loadI32($l0 + 3224);
$t463 = namespace\__loadI32($l9 + 2536);
if ((($t462 !== $t463))) { goto B1352; }
$l2 = (namespace\__loadF64($l9 + 2520));
$t466 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l2 > $t466))) === 0))) { goto B1352; }
namespace\__storeF64($l0 + 3144, $l2);
B1352:
F773::run(($l9 + 1280) & 0xFFFFFFFF, $l23, 3);
if ((((namespace\__loadI328U($l9 + 1280)) !== 1))) { goto B1521; }
$t470 = namespace\__loadF64($l9 + 1296);
$t471 = namespace\__loadF64($l9 + 2440);
if (((((int)(($t470 <= ($t471 + (0.5))))) === 0))) { goto B1521; }
$l2 = (namespace\__loadF64($l9 + 1288));
$l3 = (namespace\__loadI32($l9 + 1284));
$l1 = (namespace\__loadI32($l0 + 3224));
if ((($l3 > $l1))) { goto B1531; }
if ((($l3 !== $l1))) { goto B1521; }
$t478 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l2 > ($t478 + (0.01))))) === 0))) { goto B1521; }
B1531:
namespace\__storeI32($l0 + 3224, $l3);
$t480 = namespace\__loadI64($l0 + 2648);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t480 ^ \PHP_INT_MIN)))) { goto B1318; }
$l3 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 32, (namespace\__loadI64((($l3 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 40, (namespace\__loadI64((($l3 + 576) & 0xFFFFFFFF))));
$l10 = (namespace\__loadI64((($l3 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 48, $l10);
if ((($l10 > 0))) { goto B1558; }
if ((($l10 !== -5764607523034234880))) { goto B1557; }
B1558:
namespace\f73(($l9 + 32) & 0xFFFFFFFF);
B1557:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B1566; }
namespace\f64($l12);
B1566:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l9 + 48)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l9 + 40)));
namespace\__storeI64($l12, (namespace\__loadI64($l9 + 32)));
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l2);
B1521:
$t493 = namespace\__loadI328U($l9 + 2541);
$t494 = namespace\__loadI328U($l9 + 2542);
$l3 = $t493 | $t494;
if (((namespace\__loadI328U($l0 + 3270)))) { goto B1584; }
$l2 = (namespace\__loadF64($l9 + 2480));
$l49 = (namespace\f464($l0));
if ((($l2 < $l49))) { goto B1588; }
if ((($l49 != $l49))) { goto B1588; }
if ((($l2 == $l49))) { goto B1597; }
$l2 = $l49;
goto B1588;
B1597:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1588:
$t502 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l2 + $t502);
$l2 = (namespace\__loadF64($l9 + 2480)) - $l2;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B1608; }
if ((($l2 != (0.0)))) { goto B1607; }
B1608:
$l2 = 0.0;
B1607:
$t506 = namespace\__loadF64($l0 + 3168);
namespace\__storeF64($l0 + 3168, $l2 + $t506);
B1584:
if (($l3 & 1)) { goto B1622; }
$l49 = (namespace\__loadF64($l0 + 3168));
$l2 = (namespace\__loadF64($l9 + 2488));
goto B1621;
B1622:
$l2 = (namespace\__loadF64($l9 + 2488));
namespace\__storeF64($l0 + 3168, $l2);
$l49 = $l2;
B1621:
$t511 = namespace\__loadF64($l9 + 2392);
$t512 = namespace\__loadF64($l9 + 2384);
$l2 = ($t511 - $t512) - ($l49 - $l2);
if (((((int)(($l2 > (0.0)))) === 0))) { goto B1313; }
if (((((int)(($l2 > (0.5)))) === 0))) { goto B1313; }
if (((namespace\__loadI328U($l0 + 3271)) & 1)) { goto B1313; }
$l33 = (namespace\__loadI32($l0 + 3224));
$l1 = (namespace\__loadI32($l9 + 2528));
$l41 = (int)(($l33 === $l1));
if ((((($l3 | $l41) & 1) === 0))) { goto B1313; }
if ((($l41 === 0))) { goto B1653; }
$t521 = namespace\__loadF64($l0 + 3144);
$t522 = namespace\__loadF64($l9 + 2448);
$l49 = $t521 - $t522;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B1656; }
if ((($l49 != (0.0)))) { goto B1316; }
B1656:
$l49 = 0.0;
goto B1316;
B1653:
$l39 = (namespace\__loadI64($l0 + 2648));
if (((($l1 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1317; }
namespace\f48(832887811, 270);
namespace\__trap();
B1319:
namespace\f48(832887811, 68);
namespace\__trap();
B1318:
namespace\f48(832887811, 156);
namespace\__trap();
B1317:
$l3 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B1315; }
$l41 = (namespace\__loadI32($l0 + 2640));
$t529 = namespace\__loadF64((((($l41 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF));
$l48 = (namespace\__loadF64($l0 + 3160));
$t531 = namespace\__loadF64($l9 + 2448);
$l49 = ($t529 - $l48) - $t531;
if (((((int)(($l49 >= (0.0)))) === 0))) { goto B1685; }
if ((($l49 != (0.0)))) { goto B1684; }
B1685:
$l49 = 0.0;
B1684:
$l41 = ($l41 + 916) & 0xFFFFFFFF;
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
if ((($l38 === $l10))) { goto B1708; }
if ((($l29 === $l10))) { goto B1314; }
$l1 = ($l3 + 920) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if (((namespace\__loadI328U($l3)))) { continue 1; }
break;
}
$t538 = namespace\__loadF64((($l3 + 4294966380) & 0xFFFFFFFF) + 856);
$t539 = namespace\__loadF64($l0 + 3152);
$l46 = ($t538 - $l48) - $t539;
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1724; }
if ((($l46 != (0.0)))) { goto B1723; }
B1724:
$l46 = 0.0;
B1723:
$l49 = $l49 + $l46;
continue 1;
B1708:
break;
}
$t542 = namespace\__loadF64($l0 + 3144);
$t543 = namespace\__loadF64($l0 + 3152);
$l46 = $t542 - $t543;
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1741; }
if ((($l46 != (0.0)))) { goto B1740; }
B1741:
$l46 = 0.0;
B1740:
$l49 = $l49 + $l46;
B1316:
if (((((int)(($l2 > ($l49 + (0.02))))) === 0))) { goto B1313; }
$l46 = (namespace\f464($l0));
$l48 = (namespace\__loadF64($l0 + 3144));
$l2 = $l2 - $l49;
if (((((int)(($l2 <= ($l46 + (0.02))))) === 0))) { goto B1760; }
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l2 + $l48);
goto B1313;
B1760:
$l3 = 0;
namespace\__storeI328($l0 + 3270, 0);
namespace\__storeF64($l0 + 3144, $l46 + $l48);
$l2 = $l2 - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 > (0.02)))) === 0))) { goto B1313; }
if ((($l3 > 255))) { goto B1313; }
if (((namespace\__loadI328U($l0 + 3271)) & 1)) { goto B1313; }
if (((((int)(((F451::run($l0)) >= (1.0)))) === 0))) { goto B1313; }
F467::run($l0);
if (((namespace\__loadI328U($l0 + 3271)))) { goto B1313; }
$l49 = $l2;
$l46 = (namespace\f464($l0));
if ((($l2 < $l46))) { goto B1789; }
$l49 = $l2;
if ((($l46 != $l46))) { goto B1789; }
if ((($l2 == $l46))) { goto B1797; }
$l49 = $l46;
goto B1789;
B1797:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B1789:
namespace\__storeI328($l0 + 3270, 0);
$t562 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l49 + $t562);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l49;
continue 1;
}
B1315:
namespace\f45(832887811, 289);
namespace\__trap();
B1314:
namespace\f48(832887811, 297);
namespace\__trap();
B1313:
namespace\__storeF64($l0 + 3152, (namespace\__loadF64($l9 + 2360)));
namespace\__storeF64($l0 + 3160, (namespace\__loadF64($l9 + 2368)));
$l3 = (namespace\__loadI328U($l0 + 3271));
if (($l3)) { goto B1829; }
if (((((int)(((namespace\__loadF64($l9 + 2384)) > (0.0)))) === 0))) { goto B1829; }
$l2 = (namespace\f464($l0));
if (((((int)(((namespace\__loadF64($l9 + 2384)) > ($l2 + (0.02))))) === 0))) { goto B1839; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B1839; }
F467::run($l0);
B1839:
if (((namespace\__loadI328U($l0 + 3271)))) { goto B1827; }
namespace\__storeI328($l0 + 3270, 0);
$t576 = namespace\__loadF64($l0 + 3144);
$t577 = namespace\__loadF64($l9 + 2384);
namespace\__storeF64($l0 + 3144, $t576 + $t577);
goto B1828;
B1829:
if (($l3)) { goto B1827; }
B1828:
$l38 = (namespace\__loadI64($l9 + 2288));
if ((($l38 === 0))) { goto B1825; }
$l2 = 0.0;
$l1 = 0;
if ((((namespace\__loadI328U($l9 + 2545)) === 0))) { goto B1866; }
$t583 = namespace\__loadI32($l0 + 3224);
$t584 = namespace\__loadI32($l0 + 3232);
if ((($t583 <= $t584))) { goto B1866; }
if (((((namespace\__loadI328U($l9 + 1928)) & 255) === 0))) { goto B1866; }
$t588 = F457::run($l0);
$t589 = namespace\__loadF64($l0 + 3144);
$t590 = namespace\__loadF64($l9 + 1944);
$t591 = namespace\__loadF64($l9 + 1960);
$l2 = ($t588 + $t589) - ($t590 + $t591);
$l1 = 1;
$l38 = (namespace\__loadI64($l9 + 2288));
B1866:
$l41 = (namespace\__loadI32($l9 + 2280));
$l10 = 0;
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
$l29 = (namespace\__loadI64($l9 + 2296));
namespace\__storeI64($l19 + 16, 0);
F638::run(0, 0, 0);
namespace\__zero24($l19);
$l3 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 !== $l10))) { goto B1903; }
$l35 = $l38;
goto B1902;
B1903:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1056) & 0xFFFFFFFF, $l3, 112);
if ((($l29 !== 0))) { goto B1910; }
if ((((namespace\__loadI328U($l9 + 1056)) !== 1))) { goto B1910; }
F781::run(($l9 + 1056) & 0xFFFFFFFF);
B1910:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1168) & 0xFFFFFFFF, ($l9 + 1056) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l0 + 3271)) !== 1))) { goto B1901; }
$l35 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((((namespace\__loadI328U($l9 + 1168)) !== 1))) { goto B1902; }
F613::run(($l9 + 1056) & 0xFFFFFFFF);
B1902:
$l10 = (namespace\__loadI64(0 + 1299160));
$l39 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1)))) | ($l10 & -4294967296));
if ((($l41 === 0))) { goto B1826; }
if ((($l29 === 0))) { goto B1826; }
$l10 = (\is_int($v64 = $l38 - $l35) ? $v64 : namespace\__sub64($l38, $l35));
$l10 = ((($l38 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l3 = ($l41 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l10 === 0))) === 0))) { goto B1941; }
$l38 = 0;
goto B1826;
B1941:
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B1947; }
F613::run($l3);
B1947:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B1901:
$t609 = namespace\__loadF64($l9 + 2352);
F603::run($l0, ($l9 + 1168) & 0xFFFFFFFF, $t609, $l1, $l2, $l4, $l5, $l6, $l7, $l8);
if ((((namespace\__loadI328U($l9 + 1168)) !== 1))) { goto B1960; }
F613::run(($l9 + 1168) & 0xFFFFFFFF);
B1960:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B1827:
$t612 = namespace\__loadI32($l9 + 2280);
$t613 = namespace\__loadI64($l9 + 2288);
$t614 = namespace\__loadI64($l9 + 2296);
F638::run($t612, $t613, $t614);
goto B1824;
B1826:
F638::run($l41, $l38, $l29);
namespace\__storeI6432(0 + 1299160, $l39);
goto B1823;
B1825:
$t615 = namespace\__loadI32($l9 + 2280);
$t616 = namespace\__loadI64($l9 + 2296);
F638::run($t615, 0, $t616);
B1824:
namespace\__zero24($l19);
B1823:
namespace\__storeI32($l0 + 3232, (namespace\__loadI32($l9 + 2532)));
namespace\__storeF64($l0 + 3176, (namespace\__loadF64($l9 + 2464)));
namespace\__storeF64($l0 + 3184, (namespace\__loadF64($l9 + 2472)));
if ((((namespace\__loadI328U($l9 + 2544)) !== 1))) { goto B1997; }
$l3 = (namespace\__loadI32($l9 + 2528));
if ((((namespace\__loadI328U($l9 + 2550)) === 0))) { goto B2003; }
F733::run(($l9 + 56) & 0xFFFFFFFF, $l11);
if (((namespace\__loadI328U($l9 + 56)))) { goto B2003; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, $l17, 240);
$l1 = (namespace\__loadI32($l9 + 1044));
$l3 = (($l1 > $l3)) ? $l1 : $l3;
F734::run(($l9 + 816) & 0xFFFFFFFF);
B2003:
$l1 = (namespace\__loadI328U($l9 + 1928));
namespace\__copy($__bloodpdfEngineM, ($l9 + 56) & 0xFFFFFFFF, $l16, 111);
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
if ((($l1 === 0))) { goto B1996; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 712) & 0xFFFFFFFF, $l15, 104);
$t630 = namespace\__loadF64($l9 + 2352);
$t631 = namespace\__loadI32($l9 + 2528);
$t632 = namespace\__loadF64($l9 + 2448);
$t633 = namespace\__loadI64($l9 + 2456);
$t634 = namespace\__loadI32($l9 + 2088);
$l10 = (namespace\__loadI64($l9 + 2096));
$t636 = namespace\__loadF64($l9 + 2376);
$t637 = namespace\__loadF64($l9 + 2384);
$t638 = namespace\__loadI328U($l9 + 2546);
$t639 = namespace\__loadF64($l9 + 2416);
$t640 = namespace\__loadF64($l9 + 2432);
F735::run($l0, ($l9 + 712) & 0xFFFFFFFF, $t630, $t631, $t632, $t633, (($l10 === 0)) ? 1299392 : $t634, $l10, $t636, $t637, $t638, $t639, (int)(($t640 >= (0.0))), $l3);
$t641 = namespace\__loadI32($l9 + 744);
$t642 = namespace\__loadI64($l9 + 752);
$t643 = namespace\__loadI64($l9 + 760);
namespace\f456($t641, $t642, $t643);
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1995; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
goto B1995;
B1997:
if ((((namespace\__loadI328U($l9 + 1928)) !== 1))) { goto B2048; }
F613::run(($l9 + 1928) & 0xFFFFFFFF);
B2048:
namespace\__fill($__bloodpdfEngineM, ($l9 + 1928) & 0xFFFFFFFF, 0, 112);
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1995; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
goto B1995;
B1996:
if ((((namespace\__loadI64($l9 + 2104)) === 0))) { goto B1995; }
namespace\f85((namespace\__loadI6432U($l9 + 2088)));
B1995:
namespace\__zero24($l18);
if ((((namespace\__loadI328U($l9 + 2549)) !== 1))) { goto B2071; }
$l3 = (namespace\__loadI32($l0 + 3248));
if ((($l3 === 0))) { goto B2071; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 3248, $l3);
if (($l3)) { goto B2071; }
$t660 = namespace\__loadI6432U($l0 + 3224);
F469::run($l0, $l4, $l5, $l6, $l7, $l8, $t660);
B2071:
if (((namespace\__loadI328U($l0 + 3271)))) { goto B2086; }
$t663 = namespace\__loadI328U($l9 + 2540);
F610::run($l0, $t663);
B2086:
$l10 = (namespace\__loadI64($l9 + 2560));
if ((($l10 === 0))) { continue 1; }
$l1 = (namespace\__loadI32($l0 + 3224));
$l3 = ((namespace\__loadI32($l9 + 2552)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l41 = ($l3 + 4294967280) & 0xFFFFFFFF;
$t668 = namespace\__loadI32($l41);
if ((($l1 === $t668))) { goto B2097; }
namespace\__storeI32($l41, $l1);
$t670 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64((($l3 + 4294967264) & 0xFFFFFFFF), $t670);
continue 1;
B2097:
$l3 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l3));
$l2 = (namespace\__loadF64($l0 + 3144));
if ((($l49 > $l2))) { goto B2111; }
if ((($l2 != $l2))) { goto B2111; }
if ((($l49 == $l2))) { goto B2121; }
$l49 = $l2;
goto B2111;
B2121:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B2111:
namespace\__storeF64($l3, $l49);
continue 1;
}
B60:
$t676 = namespace\__loadI32($l9 + 2552);
$t677 = namespace\__loadI64($l9 + 2568);
F782::run($t676, $l10, $t677);
B52:
$__bloodpdfEngineG0 = ($l9 + 2960) & 0xFFFFFFFF;
}
}
