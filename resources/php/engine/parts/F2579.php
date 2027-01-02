<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2579 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 152) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 408, $l3);
$l4 = (namespace\__loadI64($l2 + 160));
namespace\__storeI64($l2 + 400, $l4);
namespace\__storeI32($l2 + 396, (namespace\__loadI32($l2 + 156)));
$l5 = (namespace\__loadI32($l2 + 152));
namespace\__storeI32($l2 + 392, $l5);
F1910::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 372, 0);
$l6 = (namespace\__loadI64($l2 + 144));
namespace\__storeI64($l2 + 384, $l6);
namespace\__storeI64($l2 + 376, (namespace\__loadI64($l2 + 136)));
namespace\__storeI32($l2 + 368, (namespace\__loadI32($l2 + 128)));
$l1 = (namespace\f66(($l2 + 368) & 0xFFFFFFFF, 1240776));
if ((($l6 < 1))) { goto B33; }
namespace\f64(($l2 + 368) & 0xFFFFFFFF);
B33:
if (($l1 & 1)) { goto B39; }
if ((($l3 < 1))) { goto B42; }
namespace\f64(($l2 + 392) & 0xFFFFFFFF);
B42:
namespace\__storeI328($l0, 0);
goto B38;
B39:
$l1 = (int)(($l3 < -6917529027641081856));
$l4 = ($l1) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$l6 = $l4;
if (((((namespace\f923(($l2 + 392) & 0xFFFFFFFF, 1245272)) & 1) === 0))) { goto B56; }
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B55; }
B56:
namespace\__storeI64($l2 + 256, $l4);
namespace\__storeI32($l2 + 252, 0);
namespace\__storeI64($l2 + 264, (($l3 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l2 + 248, ($l1) ? (($l2 + 392) & 0xFFFFFFFF) : $l5);
if (((($l6 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B54; }
if (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B54; }
namespace\f574(($l2 + 104) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF, 4, $l6, 1, 271958141);
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 304, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 296, (namespace\__loadI64($l2 + 104)));
namespace\f65(($l2 + 80) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 96));
$l6 = (namespace\__loadI64($l2 + 88));
$l5 = (namespace\__loadI32($l2 + 84));
$l1 = (namespace\__loadI32($l2 + 80));
if ((((namespace\__loadI64($l2 + 408)) < 1))) { goto B88; }
namespace\f64(($l2 + 392) & 0xFFFFFFFF);
B88:
namespace\__storeI32($l2 + 348, $l5);
namespace\__storeI32($l2 + 344, $l1);
namespace\__storeI64($l2 + 360, $l3);
namespace\__storeI64($l2 + 352, $l6);
$l4 = (($l3 >> 56) & 255);
$l5 = (int)(($l3 < -6917529027641081856));
if ((namespace\__ltu64((($l5) ? ($l4 & 30) : $l6), 2))) { goto B98; }
$l7 = ($l5) ? (($l2 + 344) & 0xFFFFFFFF) : $l1;
$l4 = ($l5) ? ($l4 & 31) : $l6;
$l5 = (namespace\__loadI328U((((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI328U($l7));
if ((($l8 !== 34))) { goto B108; }
if (((($l5 & 255) === 34))) { goto B107; }
goto B98;
B108:
if ((($l8 !== 39))) { goto B98; }
if (((($l5 & 255) !== 39))) { goto B98; }
B107:
namespace\__storeI32($l2 + 228, 0);
namespace\__storeI32($l2 + 224, $l7);
namespace\__storeI64($l2 + 240, (($l3 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l2 + 232, $l4);
namespace\f574(($l2 + 56) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 1, (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1)), 1, 271958141);
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 272, (namespace\__loadI64($l2 + 56)));
namespace\f65(($l2 + 32) & 0xFFFFFFFF, ($l2 + 272) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
$l6 = (namespace\__loadI64($l2 + 40));
$l5 = (namespace\__loadI32($l2 + 36));
$l1 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 360)) < 1))) { goto B142; }
namespace\f64(($l2 + 344) & 0xFFFFFFFF);
B142:
namespace\__storeI64($l2 + 360, $l3);
namespace\__storeI64($l2 + 352, $l6);
namespace\__storeI32($l2 + 348, $l5);
namespace\__storeI32($l2 + 344, $l1);
B98:
if (((((namespace\f66(($l2 + 344) & 0xFFFFFFFF, 1241304)) & 1) === 0))) { goto B153; }
namespace\__storeI32($l2 + 204, 0);
namespace\__storeI64($l2 + 216, (($l3 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l3 < -6917529027641081856));
namespace\__storeI32($l2 + 200, ($l5) ? (($l2 + 344) & 0xFFFFFFFF) : $l1);
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $l6;
namespace\__storeI64($l2 + 208, $l3);
if ((($l3 === 0))) { goto B53; }
namespace\f574(($l2 + 8) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF, 1, $l3, 0, 271958141);
$l6 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 320, $l6);
$l3 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 336, $l3);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 328, $l4);
namespace\__storeI64($l2 + 192, $l3);
namespace\__storeI64($l2 + 176, $l6);
namespace\__storeI64($l2 + 184, $l4);
if ((($l3 > 0))) { goto B179; }
if ((($l3 !== -5764607523034234880))) { goto B178; }
B179:
namespace\f115(($l2 + 176) & 0xFFFFFFFF);
B178:
if ((($l3 < 1))) { goto B187; }
namespace\f64(($l2 + 320) & 0xFFFFFFFF);
B187:
if ((((namespace\__loadI64($l2 + 360)) < 1))) { goto B192; }
namespace\f64(($l2 + 344) & 0xFFFFFFFF);
B192:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 176)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 192)));
goto B38;
B153:
if ((($l3 < 1))) { goto B207; }
namespace\f64(($l2 + 344) & 0xFFFFFFFF);
B207:
namespace\__storeI328($l0, 0);
goto B38;
B55:
namespace\f45(135979070, 20);
namespace\__trap();
B54:
namespace\f48(135979070, 28);
namespace\__trap();
B53:
namespace\f48(135979070, 83);
namespace\__trap();
B38:
$__bloodpdfEngineG0 = ($l2 + 416) & 0xFFFFFFFF;
}
}
