<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F725 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 200));
$l5 = (namespace\__loadI64($l0 + 208));
$t2 = namespace\__loadI32($l1 + 192);
$l6 = (namespace\__loadI64($l1 + 208));
$l7 = (int)(($l6 < -6917529027641081856));
$t4 = namespace\__loadI64($l1 + 200);
F534::run(($l0 + 192) & 0xFFFFFFFF, ($l7) ? (($l1 + 192) & 0xFFFFFFFF) : $t2, ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t4, 1002006313);
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4;
$l7 = 0;
$l5 = 0;
$l8 = (namespace\__loadI64($l1 + 224));
if ((($l8 === 0))) { goto B36; }
namespace\f78(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 1002006313);
$l7 = (namespace\__loadI32($l3 + 24));
$l5 = (namespace\__loadI64($l3 + 40));
B36:
$l9 = ($l4 & 0xFFFFFFFF);
namespace\__store24($l3 + 272, $l5, 0, $l7);
$l10 = ($l0 + 216) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l8))) { goto B58; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = ($l5 & 0xFFFFFFFF);
$l7 = (namespace\__loadI32($l0 + 216));
$l13 = 0;
$l14 = (namespace\__loadI64($l0 + 224));
$l5 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B69; }
$l4 = (namespace\__loadI64((($l7 + 16) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l4 < -6917529027641081856));
$l6 = ($l15) ? (((($l4 >> 56) & 255)) & 31) : $t14;
$l16 = ((namespace\__loadI32($l1 + 216)) + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l16 + 16));
$t17 = namespace\__loadI64($l16 + 8);
$l17 = (int)(($l4 < -6917529027641081856));
if ((($l6 !== (($l17) ? (((($l4 >> 56) & 255)) & 31) : $t17)))) { goto B75; }
if ((($l6 === 0))) { goto B74; }
$t20 = namespace\__loadI32($l7);
$t21 = namespace\__loadI32($l16);
if ((((namespace\f21(($l15) ? $l7 : $t20, ($l17) ? $l16 : $t21, ($l6 & 0xFFFFFFFF))) === 0))) { goto B74; }
B75:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
B74:
break;
}
namespace\__storeI32((namespace\f74(($l3 + 272) & 0xFFFFFFFF, 4, 1002006313)), $l13);
$l5 = $l11;
continue 1;
B69:
namespace\__storeI6432((namespace\f74(($l3 + 272) & 0xFFFFFFFF, 4, 1002006313)), $l14);
$l7 = ((namespace\__loadI32($l1 + 216)) + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l3 + 64, $l5);
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l7 + 8)));
if ((($l5 > 0))) { goto B57; }
if ((($l5 === -5764607523034234880))) { goto B57; }
goto B56;
B58:
namespace\__zero24($l3 + 248);
$t32 = F314::run($l1);
F733::run(($l3 + 224) & 0xFFFFFFFF, $l1, $t32);
$l5 = (namespace\__loadI64($l3 + 232));
$l15 = (namespace\__loadI32($l3 + 224));
$l7 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B136; }
$l16 = (namespace\__loadI32($l7));
$l13 = (namespace\f74(($l3 + 248) & 0xFFFFFFFF, 8, 1002006313));
namespace\__storeI32($l13 + 4, $l2);
namespace\__storeI32($l13, $l16);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B136:
if ((((namespace\__loadI64($l3 + 240)) === 0))) { goto B152; }
namespace\f85($l15);
B152:
namespace\__fill($__bloodpdfEngineM, ($l3 + 96) & 0xFFFFFFFF, 0, 128);
$l10 = ($l0 + 168) & 0xFFFFFFFF;
$l18 = ($l0 + 144) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l3 + 272));
$l6 = (namespace\__loadI64($l3 + 280));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l3 + 256));
if ((($l5 === 0))) { goto B168; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
namespace\__storeI64($l3 + 256, $l5);
$t44 = namespace\__loadI64($l1 + 152);
$l13 = ((namespace\__loadI32($l3 + 248)) + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l13));
if (((($l19 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)))) { goto B167; }
namespace\f48(501003156, 104);
namespace\__trap();
B168:
namespace\f681(($l3 + 96) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 264)) === 0))) { goto B186; }
namespace\f85((namespace\__loadI6432U($l3 + 248)));
B186:
if ((((namespace\__loadI64($l3 + 288)) === 0))) { goto B193; }
namespace\f85($l2);
B193:
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return;
B167:
$l7 = ((namespace\__loadI32($l1 + 144)) + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l7 + 12));
$l20 = ($l16 + $l9) & 0xFFFFFFFF;
if ((($l20 < $l16))) { goto B208; }
$l21 = (namespace\__loadI32($l13 + 4));
$l22 = (namespace\__loadI328U($l7 + 27));
$l23 = (namespace\__loadI32($l7 + 16));
$l24 = (namespace\__loadI3216U($l7 + 24));
$l15 = (namespace\__loadI32($l0 + 152));
$l25 = (namespace\__loadI328U($l7 + 26));
if (((($l25 & 255) !== 1))) { goto B226; }
$l7 = (($l16 * 12) & 0xFFFFFFFF);
$l5 = $l23;
$l4 = $l16;
$l20 = (namespace\__loadI32($l0 + 176));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B226; }
$t65 = namespace\__loadI64($l1 + 176);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B207; }
$l16 = ((namespace\__loadI32($l1 + 168)) + $l7) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32((($l16 + 4) & 0xFFFFFFFF)));
$l17 = ($l13 + $l9) & 0xFFFFFFFF;
if ((($l17 < $l13))) { goto B206; }
$l13 = (namespace\__loadI32($l16));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B205; }
$l12 = (namespace\__loadI32((($l16 + 8) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32((($l2 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l16 = (namespace\f74($l10, 12, 1002006313));
namespace\__storeI32($l16 + 8, $l12);
namespace\__storeI32($l16 + 4, $l17);
namespace\__storeI32($l16, $l13);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
continue 1;
}
B226:
if ((!(($l24 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B204; }
$l16 = (namespace\__loadI32((($l2 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l7 = (namespace\f74($l18, 28, 1002006313));
namespace\__storeI328($l7 + 27, $l22 & 1);
namespace\__storeI328($l7 + 26, $l25);
namespace\__storeI3216($l7 + 24, $l16);
namespace\__storeI32($l7 + 20, 0);
namespace\__storeI32($l7 + 16, $l23);
namespace\__storeI32($l7 + 12, $l20);
namespace\__storeI64($l7 + 4, -1);
namespace\__storeI32($l7, $l21);
F604::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, $l21);
$l5 = (namespace\__loadI64($l0 + 152));
$l7 = (namespace\__loadI32($l0 + 144));
$l4 = (namespace\__loadI64($l3 + 8));
if (((($l4 & 255) !== 1))) { goto B288; }
$l4 = (($l4 >> 32) & 4294967295);
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B293; }
namespace\f48(501003156, 189);
namespace\__trap();
B293:
$l16 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 160)) !== 0))) { goto B301; }
namespace\__store24($l3 + 296, 0, $l5, $l7);
F734::run(($l3 + 296) & 0xFFFFFFFF, $l5, $l5, 1002006313);
$l7 = (namespace\__loadI32($l3 + 296));
$l5 = (namespace\__loadI64($l3 + 304));
namespace\__store24($l0 + 144, (namespace\__loadI64($l3 + 312)), $l5, $l7);
B301:
namespace\__storeI32((((($l7 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l15);
goto B202;
B288:
if (((($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B203; }
namespace\f48(501003156, 197);
namespace\__trap();
B208:
namespace\f45(501003156, 115);
namespace\__trap();
B207:
namespace\f48(501003156, 144);
namespace\__trap();
B206:
namespace\f45(501003156, 159);
namespace\__trap();
B205:
namespace\f48(501003156, 152);
namespace\__trap();
B204:
namespace\f48(501003156, 179);
namespace\__trap();
B203:
if ((((namespace\__loadI64($l0 + 160)) !== 0))) { goto B343; }
namespace\__store24($l3 + 296, 0, $l5, $l7);
F734::run(($l3 + 296) & 0xFFFFFFFF, $l5, $l5, 1002006313);
$l7 = (namespace\__loadI32($l3 + 296));
$l5 = (namespace\__loadI64($l3 + 304));
namespace\__store24($l0 + 144, (namespace\__loadI64($l3 + 312)), $l5, $l7);
B343:
namespace\__storeI32((((($l7 + ((($l21 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l15);
B202:
F292::run(($l3 + 96) & 0xFFFFFFFF, $l21, $l15);
F733::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l19);
$l17 = (namespace\__loadI32($l3 + 72));
$l5 = (namespace\__loadI64($l3 + 80));
$l7 = ((($l17 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B371; }
$l16 = (namespace\__loadI32($l7));
$l13 = (namespace\f74(($l3 + 248) & 0xFFFFFFFF, 8, 1002006313));
namespace\__storeI32($l13 + 4, $l15);
namespace\__storeI32($l13, $l16);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B371:
if ((((namespace\__loadI64($l3 + 88)) === 0))) { continue 1; }
namespace\f85($l17);
continue 1;
}
B57:
namespace\f73(($l3 + 48) & 0xFFFFFFFF);
B56:
$l7 = (namespace\f74($l10, 24, 1002006313));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 48)));
$l5 = $l11;
continue 1;
}
}
}
