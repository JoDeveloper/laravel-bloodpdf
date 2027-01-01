<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1086 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F887::run(($l3 + 96) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 112));
namespace\__storeI64($l3 + 232, $l4);
namespace\__storeI64($l3 + 224, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l3 + 216, (namespace\__loadI64($l3 + 96)));
$l5 = 0;
if (((namespace\f66(($l3 + 216) & 0xFFFFFFFF, 1221112)) & 1)) { goto B22; }
F1084::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 1221040);
if ((((namespace\__loadI64($l3 + 80)) !== 0))) { goto B27; }
$l5 = (namespace\__loadI64($l3 + 88));
goto B22;
B27:
$l5 = (namespace\__loadI64($l1 + 16));
$t9 = namespace\__loadI64($l1 + 8);
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t9;
B22:
namespace\f67(($l3 + 56) & 0xFFFFFFFF, $l1, 0, $l5);
$l6 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 160, $l6);
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 56)));
namespace\f65(($l3 + 32) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 48));
$l8 = (namespace\__loadI64($l3 + 40));
$l9 = (namespace\__loadI32($l3 + 36));
$l10 = (namespace\__loadI32($l3 + 32));
if ((($l6 < 1))) { goto B57; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
B57:
$l11 = ($l3 + 192) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l1 + 16));
$t19 = namespace\__loadI64($l1 + 8);
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t19;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B67; }
if (((((int)(($l5 === 0))) === 0))) { goto B66; }
$l12 = (namespace\f66(($l3 + 216) & 0xFFFFFFFF, 1221112));
if ((($l4 < 1))) { goto B78; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B78:
$l4 = 3;
if (((($l12 & 1) === 0))) { goto B65; }
goto B64;
B67:
if ((($l4 < 1))) { goto B88; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B88:
namespace\__storeI328($l3 + 208, 2);
namespace\__storeI64($l3 + 176, 4632233691727265792);
namespace\__storeI64($l3 + 168, 0);
namespace\__storeI328($l3 + 184, 2);
namespace\__storeI64($l3 + 200, 4632233691727265792);
namespace\__storeI64($l3 + 192, 0);
goto B63;
B66:
if ((($l4 < 1))) { goto B65; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B65:
$l4 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
B64:
namespace\f67(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l6);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 136, $l5);
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 8)));
F1070::run(($l3 + 168) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2, 50.0);
if ((($l5 < 1))) { goto B63; }
namespace\f64(($l3 + 120) & 0xFFFFFFFF);
B63:
namespace\__storeI32($l0, $l10);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 168)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 176)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 184)));
namespace\__storeI32($l0 + 4, $l9);
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l11)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
