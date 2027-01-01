<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2385 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 & 1) === 0))) { goto B8; }
namespace\__storeI64($l4 + 220, 0);
namespace\__storeI32($l4 + 216, 1098060);
namespace\__storeI64($l4 + 228, 0);
namespace\__storeI32($l4 + 236, 0);
F209::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 184, $l5);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 24)));
namespace\f192(($l4 + 168) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B24; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B24:
namespace\f187(($l4 + 216) & 0xFFFFFFFF, 1094620, 1, 1122630775);
F209::run($l4, $l2);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 160, $l5);
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4)));
namespace\f192(($l4 + 144) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B39; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B39:
$l1 = ($l4 + 216) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l4 + 232));
$l6 = (namespace\__loadI64($l4 + 224));
$l7 = (namespace\__loadI32($l4 + 220));
goto B7;
B8:
namespace\__storeI64($l4 + 196, 0);
namespace\__storeI32($l4 + 192, 1098060);
namespace\__storeI64($l4 + 204, 0);
namespace\__storeI32($l4 + 212, 0);
F209::run(($l4 + 72) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 136, $l5);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l4 + 72)));
namespace\f192(($l4 + 120) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B66; }
namespace\f64(($l4 + 120) & 0xFFFFFFFF);
B66:
namespace\f187(($l4 + 192) & 0xFFFFFFFF, 1094620, 1, 1122630775);
F209::run(($l4 + 48) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 112, $l5);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l4 + 48)));
namespace\f192(($l4 + 96) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B81; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
B81:
$l1 = ($l4 + 192) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l4 + 208));
$l6 = (namespace\__loadI64($l4 + 200));
$l7 = (namespace\__loadI32($l4 + 196));
B7:
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI32($l0 + 4, $l7);
namespace\__storeI32($l0, (namespace\__loadI32($l1)));
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
