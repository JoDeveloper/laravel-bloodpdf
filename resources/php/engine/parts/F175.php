<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F175 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l3);
$l7 = (F2605::run($l1, $l2, $t0));
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\__storeI64($l0 + 64, $l7);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l3, $l7);
namespace\__storeI328($l0 + 72, 11);
namespace\__store24($l0 + 40, 0, 12, 1057544);
goto B12;
B13:
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328U($l10));
if ((($l11 === 123))) { goto B38; }
if ((($l11 === 45))) { goto B35; }
if ((($l11 === 91))) { goto B37; }
if ((($l11 !== 34))) { goto B36; }
$l5 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = (F2623::run($l1, $l2, $l5));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B50; }
if ((((namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B50; }
namespace\__storeI64($l3, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B33; }
F642::run(($l6 + 32) & 0xFFFFFFFF, ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5)), 3037630051);
$l1 = (namespace\__loadI32($l6 + 32));
$l3 = (namespace\__loadI32($l6 + 36));
$l2 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI32($l0 + 20, $l3);
namespace\__storeI32($l0 + 16, $l1);
namespace\__storeI328($l0 + 8, 3);
$l11 = 0;
goto B11;
B50:
F2706::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l7, $l4, 1276664);
$l1 = ($l6 + 64) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l6 + 56)))) { goto B80; }
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l1)));
namespace\__storeI328($l9, 3);
$l11 = 0;
goto B11;
B80:
namespace\__copy($__bloodpdfEngineM, $l9, $l1, 72);
goto B12;
B38:
$l12 = 0;
namespace\__storeI64($l6 + 240, 0);
$l11 = 0;
namespace\__storeI328($l6 + 264, 0);
namespace\__storeI64($l6 + 248, 0);
namespace\__storeI64($l6 + 256, $l5);
namespace\__storeI64($l6 + 216, 0);
namespace\__storeI64($l6 + 224, 0);
namespace\__storeI64($l6 + 232, 0);
namespace\__storeI64($l6 + 192, 0);
namespace\__storeI64($l6 + 200, 0);
namespace\__storeI64($l6 + 208, 0);
$l5 = 0;
$l13 = 0;
$l14 = 0;
$l10 = 0;
$l7 = (F2674::run($l1, $l2, $l7, $l4, ($l6 + 240) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B113; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B118; }
if ((((namespace\__loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 125))) { goto B118; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
goto B31;
B118:
$l7 = (F2693::run($l1, $l2, $l7, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)), ($l6 + 216) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF));
if ((($l7 !== 0))) { goto B31; }
$l12 = (namespace\__loadI64($l6 + 232));
$l5 = (namespace\__loadI64($l6 + 224));
$l11 = (namespace\__loadI32($l6 + 216));
$l13 = (namespace\__loadI64($l6 + 208));
$l14 = (namespace\__loadI64($l6 + 200));
$l10 = (namespace\__loadI32($l6 + 192));
B113:
F2681::run($l10, $l14, $l13);
F2694::run($l11, $l5, $l12);
F2718::run($l9, $l1, $l2, $l3, ($l6 + 240) & 0xFFFFFFFF);
goto B12;
B37:
namespace\__storeI64($l6 + 160, 0);
$l11 = 0;
namespace\__storeI328($l6 + 184, 0);
namespace\__storeI64($l6 + 168, 0);
namespace\__storeI64($l6 + 176, $l5);
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeI64($l6 + 152, 0);
$l7 = (F2680::run($l1, $l2, $l7, $l4, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 160) & 0xFFFFFFFF));
if ((($l7 !== 0))) { goto B157; }
$t37 = namespace\__loadI32($l6 + 136);
$t38 = namespace\__loadI64($l6 + 144);
$t39 = namespace\__loadI64($l6 + 152);
F2681::run($t37, $t38, $t39);
F2718::run($l9, $l1, $l2, $l3, ($l6 + 160) & 0xFFFFFFFF);
goto B12;
B157:
namespace\__storeI64($l3, $l7);
namespace\__storeI64($l8, (namespace\__loadI64($l6 + 136)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l6 + 144)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l6 + 152)));
namespace\__storeI328($l9, 4);
goto B11;
B36:
if (((((($l11 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B34; }
B35:
$l4 = (F2661::run($l1, $l2, $l7));
if ((($l4 === 0))) { goto B182; }
if (((((F2609::run($l1, $l2, $l4)) & 1) === 0))) { goto B182; }
namespace\__storeI64($l3, $l4);
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B32; }
F642::run(($l6 + 8) & 0xFFFFFFFF, $l10, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)), 3037630051);
$l1 = (namespace\__loadI32($l6 + 8));
$l3 = (namespace\__loadI32($l6 + 12));
$l2 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI32($l0 + 20, $l3);
namespace\__storeI32($l0 + 16, $l1);
namespace\__storeI328($l0 + 8, 2);
$l11 = 0;
goto B11;
B182:
F2673::run($l9, $l1, $l2, $l3, $l7, 1276664);
goto B12;
B34:
if ((($l11 === 102))) { goto B216; }
if ((($l11 === 110))) { goto B215; }
if ((($l11 !== 116))) { goto B214; }
if ((namespace\__ltu64(((\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7))), 4))) { goto B214; }
if ((((namespace\__loadI32($l10)) !== 1702195828))) { goto B214; }
$l4 = (\is_int($v64 = $l7 + 4) ? $v64 : namespace\__add64($l7, 4));
if (((((F2609::run($l1, $l2, $l4)) & 1) === 0))) { goto B214; }
namespace\__storeI328($l9, 1);
namespace\__storeI64($l3, $l4);
namespace\__storeI328($l8, 1);
$l11 = 0;
goto B11;
B216:
if (((((F2713::run($l1, $l2, $l7)) & 1) === 0))) { goto B214; }
$l4 = (\is_int($v64 = $l7 + 5) ? $v64 : namespace\__add64($l7, 5));
if (((((F2609::run($l1, $l2, $l4)) & 1) === 0))) { goto B214; }
namespace\__storeI328($l9, 1);
namespace\__storeI64($l3, $l4);
$l11 = 0;
namespace\__storeI328($l8, 0);
goto B11;
B215:
if ((namespace\__ltu64(((\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7))), 4))) { goto B214; }
if ((((namespace\__loadI32($l10)) !== 1819047278))) { goto B214; }
$l4 = (\is_int($v64 = $l7 + 4) ? $v64 : namespace\__add64($l7, 4));
if (((((F2609::run($l1, $l2, $l4)) & 1) === 0))) { goto B214; }
$l11 = 0;
namespace\__storeI328($l9, 0);
namespace\__storeI64($l3, $l4);
goto B11;
B214:
F2673::run($l9, $l1, $l2, $l3, $l7, 1276664);
goto B12;
B33:
namespace\f48(1518815025, 58);
namespace\__trap();
B32:
namespace\f48(1518815025, 184);
namespace\__trap();
B31:
namespace\__storeI64($l3, $l7);
namespace\__storeI64($l8, (namespace\__loadI64($l6 + 216)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l6 + 224)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l6 + 232)));
$l1 = ($l0 + 40) & 0xFFFFFFFF;
namespace\__storeI64($l1, (namespace\__loadI64($l6 + 192)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l6 + 200)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l6 + 208)));
namespace\__storeI328($l9, 5);
$l11 = 0;
goto B11;
B12:
$l11 = 1;
B11:
namespace\__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
