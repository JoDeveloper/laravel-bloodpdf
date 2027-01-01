<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1896 {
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
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 680);
F1236::run(($l2 + 656) & 0xFFFFFFFF, $l1, 59);
$l3 = ((($l2 + 272) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l2 + 664));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B23; }
$t2 = namespace\__loadI32($l2 + 656);
namespace\f65(($l2 + 248) & 0xFFFFFFFF, ($t2 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 264));
namespace\__storeI64($l2 + 648, $l6);
$l7 = (namespace\__loadI64($l2 + 256));
namespace\__storeI64($l2 + 640, $l7);
namespace\__storeI32($l2 + 636, (namespace\__loadI32($l2 + 252)));
$l1 = (namespace\__loadI32($l2 + 248));
namespace\__storeI32($l2 + 632, $l1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l8 = (int)(($l6 < -6917529027641081856));
$l9 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if (((((int)(($l9 === 0))) === 0))) { goto B42; }
if ((($l6 < 1))) { continue 1; }
namespace\f64(($l2 + 632) & 0xFFFFFFFF);
continue 1;
B42:
$l7 = 0;
$l8 = ($l8) ? (($l2 + 632) & 0xFFFFFFFF) : $l1;
$l1 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l7))) { goto B57; }
if ((((namespace\__loadI328U($l1)) === 58))) { goto B62; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B62:
break;
}
namespace\__storeI64($l2 + 400, $l9);
namespace\__storeI32($l2 + 396, 0);
namespace\__storeI32($l2 + 392, $l8);
namespace\__storeI64($l2 + 408, (($l6 === 0)) ? 0 : -5764607523034234880);
namespace\f521(($l2 + 224) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 0, $l7, 1, 872228409);
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 240)));
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l2 + 512, (namespace\__loadI64($l2 + 224)));
namespace\f65(($l2 + 200) & 0xFFFFFFFF, ($l2 + 512) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 216));
namespace\__storeI64($l2 + 504, $l6);
namespace\__storeI64($l2 + 496, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l2 + 488, (namespace\__loadI64($l2 + 200)));
F1744::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 612, 0);
$l9 = (namespace\__loadI64($l2 + 192));
namespace\__storeI64($l2 + 624, $l9);
$l10 = (namespace\__loadI64($l2 + 184));
namespace\__storeI64($l2 + 616, $l10);
namespace\__storeI32($l2 + 608, (namespace\__loadI32($l2 + 176)));
if ((($l6 < 1))) { goto B101; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
B101:
namespace\__storeI32($l2 + 372, 0);
$l6 = (namespace\__loadI64($l2 + 648));
namespace\__storeI64($l2 + 384, (($l6 === 0)) ? 0 : -5764607523034234880);
$t23 = namespace\__loadI32($l2 + 632);
$l1 = (int)(($l6 < -6917529027641081856));
namespace\__storeI32($l2 + 368, ($l1) ? (($l2 + 632) & 0xFFFFFFFF) : $t23);
$t24 = namespace\__loadI64($l2 + 640);
$l6 = ($l1) ? (((($l6 >> 56) & 255)) & 31) : $t24;
namespace\__storeI64($l2 + 376, $l6);
namespace\f521(($l2 + 152) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)), $l6, 1, 872228409);
namespace\__storeI64($l2 + 480, (namespace\__loadI64($l2 + 168)));
namespace\__storeI64($l2 + 472, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 464, (namespace\__loadI64($l2 + 152)));
namespace\f65(($l2 + 128) & 0xFFFFFFFF, ($l2 + 464) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 144));
$l6 = (namespace\__loadI64($l2 + 136));
$l1 = (namespace\__loadI32($l2 + 132));
$l8 = (namespace\__loadI32($l2 + 128));
if ((((namespace\__loadI64($l2 + 648)) < 1))) { goto B132; }
namespace\f64(($l2 + 632) & 0xFFFFFFFF);
B132:
namespace\__storeI64($l2 + 600, $l7);
namespace\__storeI64($l2 + 592, $l6);
namespace\__storeI32($l2 + 588, $l1);
namespace\__storeI32($l2 + 584, $l8);
F1744::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 564, 0);
$l7 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 576, $l7);
namespace\__storeI64($l2 + 568, (namespace\__loadI64($l2 + 112)));
namespace\__storeI32($l2 + 560, (namespace\__loadI32($l2 + 104)));
$l1 = (namespace\f887(($l2 + 560) & 0xFFFFFFFF, 1240960));
if ((($l7 < 1))) { goto B153; }
namespace\f64(($l2 + 560) & 0xFFFFFFFF);
B153:
if (((($l1 & 1) === 0))) { goto B55; }
namespace\__storeI32($l2 + 348, 0);
$l7 = (namespace\__loadI64($l2 + 600));
namespace\__storeI64($l2 + 360, (($l7 === 0)) ? 0 : -5764607523034234880);
$t41 = namespace\__loadI32($l2 + 584);
$l1 = (int)(($l7 < -6917529027641081856));
namespace\__storeI32($l2 + 344, ($l1) ? (($l2 + 584) & 0xFFFFFFFF) : $t41);
$t42 = namespace\__loadI64($l2 + 592);
$l7 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t42;
namespace\__storeI64($l2 + 352, $l7);
$l6 = (\is_int($v64 = $l7 + -9) ? $v64 : namespace\__add64($l7, -9));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\f521(($l2 + 80) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
namespace\__storeI64($l2 + 456, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l2 + 448, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 440, (namespace\__loadI64($l2 + 80)));
namespace\f65(($l2 + 56) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 552, $l7);
$l6 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 544, $l6);
namespace\__storeI32($l2 + 540, (namespace\__loadI32($l2 + 60)));
$l1 = (namespace\__loadI32($l2 + 56));
namespace\__storeI32($l2 + 536, $l1);
if (((((namespace\f887(($l2 + 536) & 0xFFFFFFFF, 1240624)) & 1) === 0))) { goto B56; }
namespace\__storeI32($l2 + 324, 0);
namespace\__storeI64($l2 + 336, (($l7 === 0)) ? 0 : -5764607523034234880);
$l8 = (int)(($l7 < -6917529027641081856));
namespace\__storeI32($l2 + 320, ($l8) ? (($l2 + 536) & 0xFFFFFFFF) : $l1);
$l7 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $l6;
namespace\__storeI64($l2 + 328, $l7);
$l6 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B21; }
namespace\f521(($l2 + 32) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
namespace\__storeI64($l2 + 432, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l2 + 424, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 416, (namespace\__loadI64($l2 + 32)));
namespace\f65(($l2 + 8) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 24));
$l6 = (namespace\__loadI64($l2 + 16));
$l1 = (namespace\__loadI32($l2 + 12));
$l8 = (namespace\__loadI32($l2 + 8));
if ((((namespace\__loadI64($l2 + 552)) < 1))) { goto B220; }
namespace\f64(($l2 + 536) & 0xFFFFFFFF);
B220:
if ((((namespace\__loadI64($l2 + 600)) < 1))) { goto B226; }
namespace\f64(($l2 + 584) & 0xFFFFFFFF);
B226:
namespace\__storeI64($l2 + 600, $l7);
namespace\__storeI64($l2 + 592, $l6);
namespace\__storeI32($l2 + 588, $l1);
namespace\__storeI32($l2 + 584, $l8);
goto B55;
B57:
if ((($l6 < 1))) { continue 1; }
namespace\f64(($l2 + 632) & 0xFFFFFFFF);
continue 1;
B56:
if ((($l7 < 1))) { goto B55; }
namespace\f64(($l2 + 536) & 0xFFFFFFFF);
B55:
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) { goto B248; }
$l7 = (namespace\__loadI64($l2 + 600));
$t69 = namespace\__loadI64($l2 + 592);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t69) === 0))) { goto B247; }
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 600)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 592)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 584)));
namespace\__storeI64($l2 + 272, (namespace\__loadI64($l2 + 608)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 616)));
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 624)));
$t77 = namespace\f74(($l2 + 680) & 0xFFFFFFFF, 48, 872228409);
namespace\__copy($__bloodpdfEngineM, $t77, ($l2 + 272) & 0xFFFFFFFF, 48);
continue 1;
B248:
if ((((namespace\__loadI64($l2 + 600)) < 1))) { goto B272; }
namespace\f64(($l2 + 584) & 0xFFFFFFFF);
B272:
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l2 + 608) & 0xFFFFFFFF);
continue 1;
B247:
if ((($l7 < 1))) { goto B283; }
namespace\f64(($l2 + 584) & 0xFFFFFFFF);
B283:
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l2 + 608) & 0xFFFFFFFF);
continue 1;
}
B23:
$t83 = namespace\__loadI32($l2 + 656);
$t84 = namespace\__loadI64($l2 + 672);
namespace\f344($t83, $l4, $t84);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 696)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 688)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 680)));
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
return;
B22:
namespace\f45(436114204, 72);
namespace\__trap();
B21:
namespace\f45(436114204, 86);
namespace\__trap();
}
}
