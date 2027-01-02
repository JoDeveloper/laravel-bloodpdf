<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F329 {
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
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 528) & 0xFFFFFFFF, 0, 128);
$t0 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = (($l5 === 0)) ? 1299584 : $t0;
$l7 = ((F330::run($l6, $l5)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B29; }
$l8 = ($l4 + 256) & 0xFFFFFFFF;
$l9 = ($l4 + 248) & 0xFFFFFFFF;
$l10 = ($l4 + 9) & 0xFFFFFFFF;
$l11 = (F331::run($l6, $l5));
$l12 = (namespace\__loadI64($l0 + 32));
$l5 = $l12;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l12))) { goto B47; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B48; }
$l14 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l15 = (namespace\__loadI32($l0 + 24));
$l16 = namespace\__mul32((($l13 & 0xFFFFFFFF)), 920);
$l17 = (namespace\__loadI64((($l15 + $l16) & 0xFFFFFFFF) + 648));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 !== $l17))) { goto B66; }
$l13 = $l14;
continue 2;
B66:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B49; }
$l19 = (namespace\__loadI64((($l15 + $l16) & 0xFFFFFFFF) + 648));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B50; }
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B78; }
namespace\__store24($l4, 0, $l5, $l15);
F332::run($l4, $l5, $l5);
$l15 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l15);
$l19 = (namespace\__loadI64((($l15 + $l16) & 0xFFFFFFFF) + 648));
B78:
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B99; }
$l6 = ($l15 + $l16) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l6 + 640));
if ((((namespace\__loadI64($l6 + 656)) !== 0))) { goto B105; }
namespace\__store24($l4, 0, $l19, $l15);
F333::run($l4, $l19, $l19, 3257869369);
$l15 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l6 + 640, (namespace\__loadI64($l4 + 16)), $l5, $l15);
B105:
$l20 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l21 = namespace\__mul32((($l18 & 0xFFFFFFFF)), 608);
$l6 = ($l15 + $l21) & 0xFFFFFFFF;
$l22 = (namespace\__loadI32($l6 + 300));
$l23 = (namespace\__loadI32($l6 + 296));
namespace\__storeI64($l6 + 296, 0);
$l19 = (namespace\__loadI64($l6 + 304));
namespace\__storeI64($l6 + 304, 0);
$l24 = (namespace\__loadI64($l6 + 312));
namespace\__storeI64($l6 + 312, 0);
$l6 = 468;
$l25 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B148; }
$l15 = ((($l23 + $l6) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l4 + 136, $l5);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l15)));
if ((($l5 > 0))) { goto B160; }
if ((($l5 !== -5764607523034234880))) { goto B159; }
B160:
namespace\f115(($l4 + 120) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 136));
B159:
namespace\__storeI64($l4 + 520, (namespace\__loadI64($l4 + 136)));
$l26 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 512, $l26);
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 120)));
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l26) !== 0))) { goto B177; }
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B142; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B142;
B177:
$l5 = (F334::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF));
if (((($l5 & 255) === 1))) { goto B143; }
if (((($l11 ^ \PHP_INT_MIN) < (16777216 ^ \PHP_INT_MIN)))) { goto B190; }
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B193; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B193:
$l15 = (namespace\f249($l3, 24, 3257869369));
namespace\__store24($l15, 0, 58, 1060518);
$t50 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l3 + 8, (\is_int($v64 = $t50 + 1) ? $v64 : namespace\__add64($t50, 1)));
goto B142;
B190:
F270::run($l4, $l2, $l7, ($l4 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B210; }
namespace\__storeI64($l4 + 496, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 8)));
namespace\__store24($l4 + 456, 0, 28, 1094504);
namespace\f184(($l4 + 480) & 0xFFFFFFFF, ($l4 + 456) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 496)) < 1))) { goto B225; }
namespace\f64(($l4 + 480) & 0xFFFFFFFF);
B225:
$l15 = (namespace\f69($l3, 24, 3257869369));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l4 + 472)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l15, (namespace\__loadI64($l4 + 456)));
goto B144;
B210:
$l15 = (namespace\__loadI328U($l4 + 8));
namespace\__copy($__bloodpdfEngineM, ($l4 + 241) & 0xFFFFFFFF, $l10, 111);
if ((($l15 !== 1))) { goto B144; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l9, 104);
F335::run(($l4 + 352) & 0xFFFFFFFF, 1218008, $l3);
namespace\__copy($__bloodpdfEngineM, $l4, $l9, 104);
if (((namespace\__loadI328U($l4)))) { goto B250; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 144) & 0xFFFFFFFF, $l8, 96);
$t66 = namespace\__loadI64($l4 + 176);
$t67 = namespace\__loadI64($l4 + 152);
$t68 = namespace\__loadI64($l4 + 200);
$l5 = namespace\__add64(((\is_int($v64 = $t66 + $t67) ? $v64 : namespace\__add64($t66, $t67))), $t68);
if ((!namespace\__ltu64(((\is_int($v64 = 16777216 - $l11) ? $v64 : namespace\__sub64(16777216, $l11))), $l5))) { goto B249; }
F336::run(($l4 + 144) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B262; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B262:
$l15 = (namespace\f249($l3, 24, 3257869369));
namespace\__store24($l15, 0, 58, 1060518);
$t73 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l3 + 8, (\is_int($v64 = $t73 + 1) ? $v64 : namespace\__add64($t73, 1)));
goto B142;
B250:
F256::run($l4);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B142; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B142;
B249:
if ((($l24 !== 0))) { goto B285; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l25);
$l22 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l23);
F337::run($l4, $l25, $l25, 3257869369);
$l24 = (namespace\__loadI64($l4 + 16));
$l25 = (namespace\__loadI64($l4 + 8));
$l23 = (namespace\__loadI32($l4));
B285:
$l15 = ($l23 + $l6) & 0xFFFFFFFF;
namespace\__storeI32($l15, $l7);
$l27 = ($l15 + 4294967293) & 0xFFFFFFFF;
namespace\__storeI3216($l27, 0);
namespace\__storeI328((($l15 + 4294967292) & 0xFFFFFFFF), 1);
namespace\__storeI328((($l27 + 2) & 0xFFFFFFFF), 0);
$t80 = namespace\__loadI32($l4 + 504);
$t81 = namespace\__loadI32($l4 + 508);
$t82 = namespace\__loadI64($l4 + 512);
$t83 = namespace\__loadI64($l4 + 520);
F338::run(($l4 + 528) & 0xFFFFFFFF, $t80, $t81, $t82, $t83, $l7);
$t84 = F247::run($l1, 96, 3257869369);
namespace\__copy($__bloodpdfEngineM, $t84, ($l4 + 144) & 0xFFFFFFFF, 96);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B147; }
$l11 = (\is_int($v64 = $l5 + $l11) ? $v64 : namespace\__add64($l5, $l11));
goto B142;
B148:
$l5 = (namespace\__loadI64($l0 + 32));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B146; }
$l15 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B326; }
namespace\__store24($l4, 0, $l5, $l15);
F332::run($l4, $l5, $l5);
$l15 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l15);
B326:
$l6 = ($l15 + $l16) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l6 + 648));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B145; }
$l27 = (namespace\__loadI32($l6 + 640));
if ((((namespace\__loadI64($l6 + 656)) !== 0))) { goto B352; }
namespace\__store24($l4, 0, $l19, $l27);
F333::run($l4, $l19, $l19, 3257869369);
$l27 = (namespace\__loadI32($l4));
$l19 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l6 + 640, (namespace\__loadI64($l4 + 16)), $l19, $l27);
B352:
$l6 = ($l27 + $l21) & 0xFFFFFFFF;
$t102 = namespace\__loadI32($l6 + 296);
$t103 = namespace\__loadI64($l6 + 304);
$t104 = namespace\__loadI64($l6 + 312);
F339::run($t102, $t103, $t104);
namespace\__storeI64($l6 + 312, $l24);
namespace\__storeI64($l6 + 304, $l25);
namespace\__storeI32($l6 + 300, $l22);
namespace\__storeI32($l6 + 296, $l23);
$l18 = $l20;
continue 2;
B147:
namespace\f45(1628934684, 146);
namespace\__trap();
B146:
namespace\f48(1628934684, 151);
namespace\__trap();
B145:
namespace\f48(1628934684, 151);
namespace\__trap();
B144:
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B142; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B142;
B143:
$l5 = (($l5 >> 32) & 4294967295);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B399; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B399:
$l27 = ($l5 & 0xFFFFFFFF);
if (((((int)(($l24 === 0))) === 0))) { goto B406; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l25);
$l22 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l23);
F337::run($l4, $l25, $l25, 3257869369);
$l24 = (namespace\__loadI64($l4 + 16));
$l25 = (namespace\__loadI64($l4 + 8));
$l23 = (namespace\__loadI32($l4));
B406:
$l15 = ($l23 + $l6) & 0xFFFFFFFF;
namespace\__storeI32($l15, $l27);
$l27 = ($l15 + 4294967293) & 0xFFFFFFFF;
namespace\__storeI3216($l27, 0);
namespace\__storeI328((($l15 + 4294967292) & 0xFFFFFFFF), 1);
namespace\__storeI328((($l27 + 2) & 0xFFFFFFFF), 0);
B142:
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l6 = ($l6 + 472) & 0xFFFFFFFF;
continue 1;
}
B99:
break;
}
break;
}
namespace\f48(1628934684, 26);
namespace\__trap();
B50:
namespace\f48(1628934684, 34);
namespace\__trap();
B49:
namespace\f48(1628934684, 34);
namespace\__trap();
B48:
namespace\f48(1628934684, 19);
namespace\__trap();
B47:
F340::run(($l4 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return;
B29:
namespace\f45(1628934684, 3);
namespace\__trap();
}
}
