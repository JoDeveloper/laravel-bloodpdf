<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2370 {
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
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l1 === 0))) { goto B28; }
$l5 = ((($l4 + 80) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\f70(($l4 + 40) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
$l6 = (namespace\__loadI64($l4 + 48));
$l7 = (namespace\__loadI32($l4 + 40));
namespace\__storeI32($l7, 1098293);
namespace\__fill($__bloodpdfEngineM, ($l7 + 4) & 0xFFFFFFFF, 0, 68);
namespace\__store24($l4 + 328, $l6, 1, $l7);
$l8 = 1;
$l9 = 1;
$l10 = 1;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l1))) { goto B47; }
$l12 = ($l0 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
F1062::run(($l4 + 152) & 0xFFFFFFFF, $l12, 46);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = 0;
$l14 = 0;
$l15 = (namespace\__loadI64($l4 + 168));
$l16 = (namespace\__loadI64($l4 + 160));
$l17 = (namespace\__loadI32($l4 + 152));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = ($l17 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l14))) { goto B72; }
if ((((63 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B72; }
namespace\f65(($l4 + 16) & 0xFFFFFFFF, $l19);
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 320, $l6);
$l20 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 312, $l20);
namespace\__storeI32($l4 + 308, (namespace\__loadI32($l4 + 20)));
$l21 = (namespace\__loadI32($l4 + 16));
namespace\__storeI32($l4 + 304, $l21);
$l22 = (int)(($l6 < -6917529027641081856));
$l23 = ($l22) ? (((($l6 >> 56) & 255)) & 31) : $l20;
if ((($l23 !== 0))) { goto B91; }
if ((($l6 < 1))) { goto B96; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B96:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l19 = ($l19 + 24) & 0xFFFFFFFF;
continue 1;
B91:
break;
}
$l24 = $l13;
if ((!(($l24 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B71; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l25 = (($l13 * 72) & 0xFFFFFFFF);
$l19 = ($l7 + $l25) & 0xFFFFFFFF;
$t16 = namespace\__loadI32($l19 + 48);
$l20 = (namespace\__loadI64((($l19 + 56) & 0xFFFFFFFF)));
$l19 = (($l20 === 0)) ? 1299584 : $t16;
$l26 = ($l22) ? (($l4 + 304) & 0xFFFFFFFF) : $l21;
$l27 = ($l23 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B120; }
$l13 = (namespace\__loadI32($l19));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B70; }
$l21 = ($l7 + ((($l13 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l21 + 16));
$t22 = namespace\__loadI64($l21 + 8);
$l22 = (int)(($l10 < -6917529027641081856));
if ((((($l22) ? (((($l10 >> 56) & 255)) & 31) : $t22) !== $l23))) { goto B130; }
$t24 = namespace\__loadI32($l21);
if ((((namespace\f21(($l22) ? $l21 : $t24, $l26, $l27)) === 0))) { goto B129; }
B130:
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l19 = ($l19 + 4) & 0xFFFFFFFF;
continue 1;
B129:
break;
}
$l10 = $l9;
if ((($l6 < 1))) { continue 1; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
$l10 = $l9;
continue 1;
B120:
namespace\__fill($__bloodpdfEngineM, $l5, 0, 48);
$l20 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 96, $l20);
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 312)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 304)));
if ((($l20 > 0))) { goto B68; }
if ((($l20 === -5764607523034234880))) { goto B68; }
goto B67;
B72:
namespace\f315($l17, $l16, $l15);
if ((($l13 === 0))) { continue 2; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B69; }
$l6 = (namespace\__loadI64($l12 + 16));
namespace\__storeI64($l4 + 72, $l6);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l12)));
if ((($l6 > 0))) { goto B183; }
if ((($l6 !== -5764607523034234880))) { goto B182; }
B183:
namespace\f115(($l4 + 56) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 72));
B182:
$t41 = namespace\__loadI32($l4 + 56);
$t42 = namespace\__loadI32($l4 + 60);
$t43 = namespace\__loadI64($l4 + 64);
F2210::run(((($l7 + ((($l13 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF, $t41, $t42, $t43, $l6);
$l9 = $l8;
$l10 = $l8;
continue 2;
B71:
namespace\f48(572941344, 62);
namespace\__trap();
B70:
namespace\f48(572941344, 75);
namespace\__trap();
B69:
namespace\f48(572941344, 125);
namespace\__trap();
B68:
namespace\f115(($l4 + 80) & 0xFFFFFFFF);
B67:
if ((($l6 < 1))) { goto B212; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B212:
$t45 = namespace\f69(($l4 + 328) & 0xFFFFFFFF, 72, 1145882689);
namespace\__copy($__bloodpdfEngineM, $t45, ($l4 + 80) & 0xFFFFFFFF, 72);
$l8 = (namespace\__loadI64($l4 + 336));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B219; }
$l7 = (namespace\__loadI32($l4 + 328));
$l13 = ($l9 & 0xFFFFFFFF);
F959::run(((($l7 + $l25) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l13);
$l9 = $l8;
$l10 = $l8;
continue 1;
B219:
break;
}
break;
}
namespace\f48(572941344, 111);
namespace\__trap();
B47:
namespace\__fill($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, 0, 128);
namespace\f70($l4, 0, 0, 0, 16, 2514292609);
$l6 = (namespace\__loadI64($l4 + 8));
$l19 = (namespace\__loadI32($l4));
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l19, 0);
namespace\__storeI64($l4 + 384, 1);
namespace\__storeI32($l4 + 380, 0);
namespace\__storeI64($l4 + 392, $l6);
namespace\__storeI32($l4 + 376, $l19);
$l22 = ($l10 & 0xFFFFFFFF);
$l26 = 1;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B258; }
$t52 = namespace\__loadI32($l4 + 376);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l19 = ($t52 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l19));
if ((($l21 < $l22))) { goto B257; }
namespace\f48(1257146304, 20);
namespace\__trap();
B258:
if ((((namespace\__loadI64($l4 + 392)) === 0))) { goto B271; }
namespace\f80((namespace\__loadI6432U($l4 + 376)));
B271:
$t58 = namespace\__loadI64($l4 + 344);
F2372::run($l7, $l8, $t58);
$l19 = ($l2 + 100) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B254; }
if ((((namespace\__loadI32($l19)) === 0))) { goto B285; }
$l6 = (namespace\__loadI64((($l19 + 4294967260) & 0xFFFFFFFF)));
$t63 = namespace\__loadI64((($l19 + 4294967252) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t63) === 0))) { goto B285; }
$l6 = (F334::run(($l4 + 176) & 0xFFFFFFFF, ($l19 + 4294967244) & 0xFFFFFFFF));
if (((($l6 & 255) !== 1))) { goto B285; }
namespace\__storeI6432($l19, (($l6 >> 32) & 4294967295));
B285:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l19 = ($l19 + 104) & 0xFFFFFFFF;
continue 1;
}
B257:
$l14 = (namespace\__loadI64($l19 + 8));
$l13 = ($l7 + ((($l21 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t68 = namespace\__loadI64($l13 + 56);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B305; }
namespace\__storeI64($l19 + 8, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
$l19 = (namespace\__loadI32((((namespace\__loadI32($l13 + 48)) + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l21 = (namespace\f69(($l4 + 376) & 0xFFFFFFFF, 16, 2514292609));
namespace\__storeI64($l21 + 8, 0);
namespace\__storeI32($l21, $l19);
$l6 = (namespace\__loadI64($l4 + 384));
continue 1;
B305:
namespace\__storeI64($l4 + 384, $l6);
if ((($l21 === 0))) { continue 1; }
$t75 = namespace\__loadI32($l13 + 24);
$l23 = (namespace\__loadI64((($l13 + 32) & 0xFFFFFFFF)));
$l21 = (($l23 === 0)) ? 1299584 : $t75;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = ($l21 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l14))) { continue 3; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l20 = (namespace\__loadI64((($l19 + 16) & 0xFFFFFFFF)));
$t79 = namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t79) === 0))) { goto B341; }
if (((((F334::run(($l4 + 176) & 0xFFFFFFFF, $l19)) & 255) === 0))) { goto B340; }
B341:
$l19 = ($l19 + 24) & 0xFFFFFFFF;
continue 1;
B340:
break;
}
$l20 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l4 + 368, $l20);
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l19)));
if ((($l20 > 0))) { goto B364; }
if ((($l20 !== -5764607523034234880))) { goto B363; }
B364:
namespace\f115(($l4 + 352) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 368));
B363:
$t89 = namespace\__loadI32($l4 + 352);
$t90 = namespace\__loadI32($l4 + 356);
$t91 = namespace\__loadI64($l4 + 360);
F338::run(($l4 + 176) & 0xFFFFFFFF, $t89, $t90, $t91, $l20, $l26);
$l26 = ($l26 + 1) & 0xFFFFFFFF;
if (($l26)) { continue 1; }
break;
}
break;
}
namespace\f45(1257146304, 94);
namespace\__trap();
B254:
F340::run(($l4 + 176) & 0xFFFFFFFF);
B28:
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
