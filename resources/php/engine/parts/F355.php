<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F355 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 528) & 0xFFFFFFFF, 0, 128);
$t0 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = (($l5 === 0)) ? 1299392 : $t0;
$l7 = ((F356::run($l6, $l5)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B32; }
$l8 = ($l4 + 256) & 0xFFFFFFFF;
$l9 = ($l4 + 248) & 0xFFFFFFFF;
$l10 = ($l4 + 9) & 0xFFFFFFFF;
$l11 = (F296::run($l6, $l5));
$l12 = (namespace\__loadI64($l0 + 32));
$l5 = $l12;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l12))) { goto B50; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B51; }
$l14 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l6 = (namespace\__loadI32($l0 + 24));
$l15 = namespace\__mul32((($l13 & 0xFFFFFFFF)), 920);
$l16 = (namespace\__loadI64((((($l6 + $l15) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 !== $l16))) { goto B69; }
$l13 = $l14;
continue 2;
B69:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B52; }
$l18 = (namespace\__loadI64((((($l6 + $l15) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B53; }
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B81; }
namespace\__store24($l4, 0, $l5, $l6);
F357::run($l4, $l5, $l5);
$l6 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l6);
$l18 = (namespace\__loadI64((((($l6 + $l15) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
B81:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B102; }
$l19 = ($l6 + $l15) & 0xFFFFFFFF;
$l20 = ($l19 + 640) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l20));
$l21 = ($l19 + 656) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l21)) !== 0))) { goto B109; }
namespace\__store24($l4, 0, $l18, $l6);
F358::run($l4, $l18, $l18, 3257869369);
$l6 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l21, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64((($l19 + 648) & 0xFFFFFFFF), $l5);
namespace\__storeI32((($l19 + 644) & 0xFFFFFFFF), 0);
namespace\__storeI32($l20, $l6);
B109:
$l22 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l23 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 608);
$l6 = ($l6 + $l23) & 0xFFFFFFFF;
$l24 = (namespace\__loadI32((($l6 + 300) & 0xFFFFFFFF)));
$l19 = ($l6 + 296) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l19));
namespace\__storeI64($l19, 0);
$l19 = ($l6 + 304) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l6 = ($l6 + 312) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64($l6));
namespace\__storeI64($l6, 0);
$l6 = 468;
$l26 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B156; }
$l19 = ((($l20 + $l6) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l4 + 136, $l5);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l19)));
if ((($l5 > 0))) { goto B168; }
if ((($l5 !== -5764607523034234880))) { goto B167; }
B168:
namespace\f73(($l4 + 120) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 136));
B167:
namespace\__storeI64($l4 + 520, (namespace\__loadI64($l4 + 136)));
$l27 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 512, $l27);
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 120)));
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l27) !== 0))) { goto B185; }
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B150; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B150;
B185:
$l5 = (F359::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF));
if (((($l5 & 255) === 1))) { goto B151; }
if (((($l11 ^ \PHP_INT_MIN) < (16777216 ^ \PHP_INT_MIN)))) { goto B198; }
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B201; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B201:
$l19 = (namespace\f255($l3, 24, 3257869369));
namespace\__store24($l19, 0, 58, 1060327);
$t50 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l3 + 8, (\is_int($v64 = $t50 + 1) ? $v64 : namespace\__add64($t50, 1)));
goto B150;
B198:
F276::run($l4, $l2, $l7, ($l4 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B218; }
namespace\__storeI64($l4 + 496, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 8)));
namespace\__store24($l4 + 456, 0, 28, 1094271);
namespace\f192(($l4 + 480) & 0xFFFFFFFF, ($l4 + 456) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 496)) < 1))) { goto B233; }
namespace\f64(($l4 + 480) & 0xFFFFFFFF);
B233:
$l19 = (namespace\f74($l3, 24, 3257869369));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l4 + 472)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l19, (namespace\__loadI64($l4 + 456)));
goto B152;
B218:
$l19 = (namespace\__loadI328U($l4 + 8));
namespace\__copy($__bloodpdfEngineM, ($l4 + 241) & 0xFFFFFFFF, $l10, 111);
if ((($l19 !== 1))) { goto B152; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l9, 104);
F360::run(($l4 + 352) & 0xFFFFFFFF, 1217816, $l3);
namespace\__copy($__bloodpdfEngineM, $l4, $l9, 104);
if (((namespace\__loadI328U($l4)))) { goto B258; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 144) & 0xFFFFFFFF, $l8, 96);
$t66 = namespace\__loadI64($l4 + 176);
$t67 = namespace\__loadI64($l4 + 152);
$t68 = namespace\__loadI64($l4 + 200);
$l5 = namespace\__add64(((\is_int($v64 = $t66 + $t67) ? $v64 : namespace\__add64($t66, $t67))), $t68);
if ((!namespace\__ltu64(((\is_int($v64 = 16777216 - $l11) ? $v64 : namespace\__sub64(16777216, $l11))), $l5))) { goto B257; }
F361::run(($l4 + 144) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B270; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B270:
$l19 = (namespace\f255($l3, 24, 3257869369));
namespace\__store24($l19, 0, 58, 1060327);
$t73 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l3 + 8, (\is_int($v64 = $t73 + 1) ? $v64 : namespace\__add64($t73, 1)));
goto B150;
B258:
F262::run($l4);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B150; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B150;
B257:
if ((($l25 !== 0))) { goto B293; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l26);
$l24 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l20);
F362::run($l4, $l26, $l26, 3257869369);
$l25 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l20 = (namespace\__loadI32($l4));
B293:
$l19 = ($l20 + $l6) & 0xFFFFFFFF;
namespace\__storeI32($l19, $l7);
$l21 = ($l19 + 4294967293) & 0xFFFFFFFF;
namespace\__storeI3216($l21, 0);
namespace\__storeI328((($l19 + 4294967292) & 0xFFFFFFFF), 1);
namespace\__storeI328((($l21 + 2) & 0xFFFFFFFF), 0);
$t80 = namespace\__loadI32($l4 + 504);
$t81 = namespace\__loadI32($l4 + 508);
$t82 = namespace\__loadI64($l4 + 512);
$t83 = namespace\__loadI64($l4 + 520);
F363::run(($l4 + 528) & 0xFFFFFFFF, $t80, $t81, $t82, $t83, $l7);
$t84 = F68::run($l1, 96, 3257869369);
namespace\__copy($__bloodpdfEngineM, $t84, ($l4 + 144) & 0xFFFFFFFF, 96);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B155; }
$l11 = (\is_int($v64 = $l5 + $l11) ? $v64 : namespace\__add64($l5, $l11));
goto B150;
B156:
$l5 = (namespace\__loadI64($l0 + 32));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B154; }
$l6 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B334; }
namespace\__store24($l4, 0, $l5, $l6);
F357::run($l4, $l5, $l5);
$l6 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l6);
B334:
$l19 = ($l6 + $l15) & 0xFFFFFFFF;
$l28 = ($l19 + 648) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l28));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B153; }
$l29 = ($l19 + 640) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l29));
$l30 = ($l19 + 656) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l30)) !== 0))) { goto B362; }
namespace\__store24($l4, 0, $l18, $l21);
F358::run($l4, $l18, $l18, 3257869369);
$l21 = (namespace\__loadI32($l4));
$l18 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l30, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l28, $l18);
namespace\__storeI32((($l19 + 644) & 0xFFFFFFFF), 0);
namespace\__storeI32($l29, $l21);
B362:
$l19 = ($l21 + $l23) & 0xFFFFFFFF;
$l21 = ($l19 + 296) & 0xFFFFFFFF;
$t102 = namespace\__loadI32($l21);
$l23 = ($l19 + 304) & 0xFFFFFFFF;
$t103 = namespace\__loadI64($l23);
$l28 = ($l19 + 312) & 0xFFFFFFFF;
$t104 = namespace\__loadI64($l28);
F364::run($t102, $t103, $t104);
namespace\__storeI64($l28, $l25);
namespace\__storeI64($l23, $l26);
namespace\__storeI32((($l19 + 300) & 0xFFFFFFFF), $l24);
namespace\__storeI32($l21, $l20);
$l17 = $l22;
continue 2;
B155:
namespace\f45(1628934684, 146);
namespace\__trap();
B154:
namespace\f48(1628934684, 151);
namespace\__trap();
B153:
namespace\f48(1628934684, 151);
namespace\__trap();
B152:
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B150; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B150;
B151:
$l5 = (($l5 >> 32) & 4294967295);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B413; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B413:
$l21 = ($l5 & 0xFFFFFFFF);
if (((((int)(($l25 === 0))) === 0))) { goto B420; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l26);
$l24 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l20);
F362::run($l4, $l26, $l26, 3257869369);
$l25 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l20 = (namespace\__loadI32($l4));
B420:
$l19 = ($l20 + $l6) & 0xFFFFFFFF;
namespace\__storeI32($l19, $l21);
$l21 = ($l19 + 4294967293) & 0xFFFFFFFF;
namespace\__storeI3216($l21, 0);
namespace\__storeI328((($l19 + 4294967292) & 0xFFFFFFFF), 1);
namespace\__storeI328((($l21 + 2) & 0xFFFFFFFF), 0);
B150:
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l6 = ($l6 + 472) & 0xFFFFFFFF;
continue 1;
}
B102:
break;
}
break;
}
namespace\f48(1628934684, 26);
namespace\__trap();
B53:
namespace\f48(1628934684, 34);
namespace\__trap();
B52:
namespace\f48(1628934684, 34);
namespace\__trap();
B51:
namespace\f48(1628934684, 19);
namespace\__trap();
B50:
F297::run(($l4 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return;
B32:
namespace\f45(1628934684, 3);
namespace\__trap();
}
}
