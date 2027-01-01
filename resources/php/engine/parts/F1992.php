<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1992 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f934(($l2 + 296) & 0xFFFFFFFF, $l1);
namespace\__zero24($l2 + 272);
$l3 = 4294967295;
$l4 = (namespace\__loadI32($l2 + 296));
$l5 = (namespace\__loadI64($l2 + 304));
$l6 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l1 = ($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l10))) { goto B34; }
F887::run(($l2 + 80) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 168, $l6);
$l11 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 160, $l11);
namespace\__storeI32($l2 + 156, (namespace\__loadI32($l2 + 84)));
$l12 = (namespace\__loadI32($l2 + 80));
namespace\__storeI32($l2 + 152, $l12);
$l13 = 0;
$l14 = (int)(($l6 < -6917529027641081856));
if ((((($l14) ? (((($l6 >> 56) & 255)) & 31) : $l11) !== 2))) { goto B52; }
$l13 = (int)(((namespace\__loadI3216U((($l14) ? (($l2 + 152) & 0xFFFFFFFF) : $l12))) === 28265));
B52:
if ((($l6 < 1))) { goto B59; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B59:
if ((($l13 === 0))) { goto B64; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1))), $l5))) { goto B64; }
F887::run(($l2 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 240, 0);
namespace\__storeI64($l2 + 232, 66);
namespace\__storeI32($l2 + 224, 1087531);
$l6 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 264, $l6);
namespace\__storeI64($l2 + 256, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 248, (namespace\__loadI64($l2 + 56)));
namespace\__storeI32($l2 + 228, 0);
$l12 = (namespace\f63(($l2 + 224) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF));
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < namespace\__s32(0)))) { goto B82; }
if ((($l6 < 1))) { goto B81; }
namespace\f64(($l2 + 248) & 0xFFFFFFFF);
goto B81;
B82:
namespace\__store24($l2 + 200, 0, 78, 1087598);
$l13 = (namespace\f365(($l2 + 200) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF));
if ((($l6 < 1))) { goto B98; }
namespace\f64(($l2 + 248) & 0xFFFFFFFF);
B98:
if (((($l13 & 1) === 0))) { goto B64; }
B81:
$l6 = (\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2));
$l8 = 1;
$l3 = $l12;
$l11 = (\is_int($v64 = $l10 + 3) ? $v64 : namespace\__add64($l10, 3));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 2; }
F887::run(($l2 + 32) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 144, $l11);
$l9 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 136, $l9);
namespace\__storeI32($l2 + 132, (namespace\__loadI32($l2 + 36)));
$l13 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 128, $l13);
$l1 = 0;
$l14 = (int)(($l11 < -6917529027641081856));
if ((((($l14) ? (((($l11 >> 56) & 255)) & 31) : $l9) !== 3))) { goto B125; }
$l1 = (int)(((namespace\f21(($l14) ? (($l2 + 128) & 0xFFFFFFFF) : $l13, 1057880, 3)) === 0));
B125:
if ((($l11 < 1))) { goto B132; }
namespace\f64(($l2 + 128) & 0xFFFFFFFF);
B132:
$l3 = $l12;
if ((($l1 === 0))) { continue 2; }
F887::run(($l2 + 8) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 192, $l11);
namespace\__storeI64($l2 + 184, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 8)));
$l1 = (namespace\f63(1231328, ($l2 + 176) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B150; }
namespace\f64(($l2 + 176) & 0xFFFFFFFF);
B150:
$l3 = $l12;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { continue 2; }
$l6 = (\is_int($v64 = $l10 + 4) ? $v64 : namespace\__add64($l10, 4));
$l8 = 1;
$l7 = $l1;
$l3 = $l12;
continue 2;
B64:
$l6 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 120, $l6);
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l1)));
if ((($l6 > 0))) { goto B172; }
if ((($l6 !== -5764607523034234880))) { goto B171; }
B172:
namespace\f73(($l2 + 104) & 0xFFFFFFFF);
B171:
$l13 = (namespace\f74(($l2 + 272) & 0xFFFFFFFF, 24, 519471659));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l13, (namespace\__loadI64($l2 + 104)));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B34:
break;
}
$t45 = namespace\__loadI64($l2 + 312);
namespace\f325($l4, $l5, $t45);
namespace\__storeI328($l0 + 32, $l7);
namespace\__storeI32($l0 + 28, $l3);
namespace\__storeI328($l0 + 24, $l8 & 1);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 288)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 280)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 272)));
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
