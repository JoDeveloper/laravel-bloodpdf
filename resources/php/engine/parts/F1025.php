<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1025 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2373::run(($l2 + 304) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l2 + 688, 0);
namespace\__storeI64($l2 + 696, 0);
namespace\__storeI64($l2 + 704, 0);
namespace\__storeI64($l2 + 728, (namespace\__loadI64($l2 + 320)));
namespace\__storeI64($l2 + 720, (namespace\__loadI64($l2 + 312)));
namespace\__storeI64($l2 + 712, (namespace\__loadI64($l2 + 304)));
F1062::run(($l2 + 664) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 59);
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B28; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
B28:
$l3 = ((($l2 + 328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l2 + 680));
$l5 = (namespace\__loadI64($l2 + 672));
$l6 = $l5;
$l7 = (namespace\__loadI32($l2 + 664));
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B46; }
namespace\f65(($l2 + 280) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l2 + 296));
namespace\__storeI64($l2 + 656, $l8);
$l9 = (namespace\__loadI64($l2 + 288));
namespace\__storeI64($l2 + 648, $l9);
namespace\__storeI64($l2 + 640, (namespace\__loadI64($l2 + 280)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) === 0))) === 0))) { goto B61; }
if ((($l8 < 1))) { goto B60; }
namespace\f64(($l2 + 640) & 0xFFFFFFFF);
goto B60;
B61:
F1118::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 1241760);
if ((((namespace\__loadI64($l2 + 264)) !== 0))) { goto B74; }
$l10 = (namespace\__loadI64($l2 + 272));
namespace\f67(($l2 + 240) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, $l10);
namespace\__storeI64($l2 + 488, (namespace\__loadI64($l2 + 256)));
namespace\__storeI64($l2 + 480, (namespace\__loadI64($l2 + 248)));
namespace\__storeI64($l2 + 472, (namespace\__loadI64($l2 + 240)));
namespace\f65(($l2 + 216) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 232));
$l9 = (namespace\__loadI64($l2 + 224));
$l11 = (namespace\__loadI32($l2 + 220));
$l12 = (namespace\__loadI32($l2 + 216));
if ((((namespace\__loadI64($l2 + 488)) < 1))) { goto B96; }
namespace\f64(($l2 + 472) & 0xFFFFFFFF);
B96:
namespace\__storeI64($l2 + 632, $l8);
namespace\__storeI64($l2 + 624, $l9);
namespace\__storeI32($l2 + 620, $l11);
namespace\__storeI32($l2 + 616, $l12);
if (((namespace\f66(($l2 + 616) & 0xFFFFFFFF, 1241568)) & 1)) { goto B106; }
F284::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l2 + 208));
$l13 = (namespace\__loadI64($l2 + 200));
$l11 = (namespace\__loadI32($l2 + 196));
$l12 = (namespace\__loadI32($l2 + 192));
if ((($l8 < 1))) { goto B119; }
namespace\f64(($l2 + 616) & 0xFFFFFFFF);
B119:
namespace\__storeI64($l2 + 464, $l9);
namespace\__storeI64($l2 + 456, $l13);
namespace\__storeI32($l2 + 452, $l11);
namespace\__storeI32($l2 + 448, $l12);
F2005::run(($l2 + 168) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 184));
$l9 = (namespace\__loadI64($l2 + 176));
$l11 = (namespace\__loadI32($l2 + 172));
$l12 = (namespace\__loadI32($l2 + 168));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B106; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B106:
namespace\__storeI64($l2 + 608, $l8);
namespace\__storeI64($l2 + 600, $l9);
namespace\__storeI32($l2 + 596, $l11);
namespace\__storeI32($l2 + 592, $l12);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((($l10 === 0))) { goto B45; }
$l13 = (namespace\__loadI64($l2 + 656));
$t41 = namespace\__loadI64($l2 + 648);
namespace\f67(($l2 + 144) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, $l10, (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t41);
$l10 = (namespace\__loadI64($l2 + 160));
$l13 = (namespace\__loadI64($l2 + 152));
$l11 = (namespace\__loadI32($l2 + 148));
$l12 = (namespace\__loadI32($l2 + 144));
if ((((namespace\__loadI64($l2 + 656)) < 1))) { goto B161; }
namespace\f64(($l2 + 640) & 0xFFFFFFFF);
B161:
namespace\__storeI64($l2 + 440, $l10);
namespace\__storeI64($l2 + 432, $l13);
namespace\__storeI32($l2 + 428, $l11);
namespace\__storeI32($l2 + 424, $l12);
namespace\f65(($l2 + 120) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l2 + 584, $l10);
$l13 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 576, $l13);
namespace\__storeI64($l2 + 568, (namespace\__loadI64($l2 + 120)));
if ((((namespace\__loadI64($l2 + 440)) < 1))) { goto B180; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
B180:
$l11 = (namespace\f66(($l2 + 592) & 0xFFFFFFFF, 1241568));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) === 0))) { goto B73; }
if ((((int)((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l13) === 0))) & ($l11 ^ 1))) { goto B73; }
namespace\__storeI64($l2 + 560, (namespace\__loadI64($l2 + 584)));
namespace\__storeI64($l2 + 552, (namespace\__loadI64($l2 + 576)));
namespace\__storeI64($l2 + 544, (namespace\__loadI64($l2 + 568)));
F284::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 536, $l9);
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 96)));
$l12 = (namespace\f923(($l2 + 520) & 0xFFFFFFFF, 1241904));
if ((($l9 < 1))) { goto B208; }
namespace\f64(($l2 + 520) & 0xFFFFFFFF);
B208:
if (((($l12 & 1) === 0))) { goto B71; }
$l9 = (namespace\__loadI64($l2 + 560));
$t66 = namespace\__loadI64($l2 + 552);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t66;
$l10 = (\is_int($v64 = $l9 + -9) ? $v64 : namespace\__add64($l9, -9));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B44; }
namespace\f67(($l2 + 72) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l10);
namespace\__storeI64($l2 + 416, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 400, (namespace\__loadI64($l2 + 72)));
namespace\f65(($l2 + 48) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l2 + 64));
$l10 = (namespace\__loadI64($l2 + 56));
$l12 = (namespace\__loadI32($l2 + 52));
$l14 = (namespace\__loadI32($l2 + 48));
if ((((namespace\__loadI64($l2 + 416)) < 1))) { goto B238; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B238:
namespace\__storeI64($l2 + 512, $l9);
namespace\__storeI64($l2 + 504, $l10);
namespace\__storeI32($l2 + 500, $l12);
namespace\__storeI32($l2 + 496, $l14);
if (((((namespace\f923(($l2 + 496) & 0xFFFFFFFF, 1241544)) & 1) === 0))) { goto B72; }
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B43; }
namespace\f67(($l2 + 24) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, 0, $l10);
$l9 = (namespace\__loadI64($l2 + 40));
$l10 = (namespace\__loadI64($l2 + 32));
$l12 = (namespace\__loadI32($l2 + 28));
$l14 = (namespace\__loadI32($l2 + 24));
if ((((namespace\__loadI64($l2 + 512)) < 1))) { goto B264; }
namespace\f64(($l2 + 496) & 0xFFFFFFFF);
B264:
namespace\__storeI64($l2 + 392, $l9);
namespace\__storeI64($l2 + 384, $l10);
namespace\__storeI32($l2 + 380, $l12);
namespace\__storeI32($l2 + 376, $l14);
namespace\f65($l2, ($l2 + 376) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l2 + 16));
$l10 = (namespace\__loadI64($l2 + 8));
$l12 = (namespace\__loadI32($l2 + 4));
$l14 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 392)) < 1))) { goto B283; }
namespace\f64(($l2 + 376) & 0xFFFFFFFF);
B283:
if ((((namespace\__loadI64($l2 + 560)) < 1))) { goto B289; }
namespace\f64(($l2 + 544) & 0xFFFFFFFF);
B289:
namespace\__storeI64($l2 + 560, $l9);
namespace\__storeI64($l2 + 552, $l10);
namespace\__storeI32($l2 + 548, $l12);
namespace\__storeI32($l2 + 544, $l14);
$l12 = 1;
goto B70;
B74:
if ((((namespace\__loadI64($l2 + 656)) < 1))) { goto B60; }
namespace\f64(($l2 + 640) & 0xFFFFFFFF);
goto B60;
B73:
if ((($l10 < 1))) { goto B308; }
namespace\f64(($l2 + 568) & 0xFFFFFFFF);
B308:
if ((($l8 < 1))) { goto B60; }
namespace\f64(($l2 + 592) & 0xFFFFFFFF);
goto B60;
B72:
if ((($l9 < 1))) { goto B71; }
namespace\f64(($l2 + 496) & 0xFFFFFFFF);
B71:
$l12 = 0;
$l9 = (namespace\__loadI64($l2 + 560));
B70:
$t100 = namespace\__loadI64($l2 + 552);
if ((($l11 ^ 4294967295) & ((int)((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t100) === 0))))) { goto B326; }
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 544)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 552)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 560)));
namespace\__storeI64($l2 + 344, (namespace\__loadI64($l2 + 608)));
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 600)));
namespace\__storeI64($l2 + 328, (namespace\__loadI64($l2 + 592)));
$l11 = (namespace\f69(($l2 + 688) & 0xFFFFFFFF, 56, 3852920507));
namespace\__copy($__bloodpdfEngineM, $l11, ($l2 + 328) & 0xFFFFFFFF, 48);
namespace\__storeI328($l11 + 48, $l12);
goto B60;
B326:
if ((($l9 < 1))) { goto B348; }
namespace\f64(($l2 + 544) & 0xFFFFFFFF);
B348:
if ((($l8 < 1))) { goto B60; }
namespace\f64(($l2 + 592) & 0xFFFFFFFF);
B60:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B46:
namespace\f315($l7, $l5, $l4);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 704)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 696)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 688)));
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
return;
B45:
namespace\f45(1926460253, 47);
namespace\__trap();
B44:
namespace\f45(1926460253, 85);
namespace\__trap();
B43:
namespace\f45(1926460253, 103);
namespace\__trap();
}
}
