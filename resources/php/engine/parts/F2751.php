<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2751 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l2 & 255) === ($l3 & 255)))) { goto B11; }
$l5 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2;
if ((($l6 === 0))) { goto B11; }
$t4 = namespace\__loadI32($l1);
$l7 = (($l5 < -6917529027641081856)) ? $l1 : $t4;
if ((((F2705::run($l7, $l6, 0, $l6, $l2)) !== $l6))) { goto B10; }
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 88, $l5);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B33; }
if ((($l5 !== -5764607523034234880))) { goto B32; }
B33:
namespace\f115(($l4 + 72) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 88));
B32:
$l8 = (namespace\__loadI64($l4 + 80));
$l2 = (namespace\__loadI32($l4 + 76));
$l1 = (namespace\__loadI32($l4 + 72));
goto B9;
B11:
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 112, $l5);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B59; }
if ((($l5 !== -5764607523034234880))) { goto B58; }
B59:
namespace\f115(($l4 + 96) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 112));
B58:
$l8 = (namespace\__loadI64($l4 + 104));
$l2 = (namespace\__loadI32($l4 + 100));
$l1 = (namespace\__loadI32($l4 + 96));
goto B9;
B10:
namespace\__storeI64($l4 + 160, $l6);
namespace\__storeI32($l4 + 152, $l7);
namespace\__storeI64($l4 + 144, $l6);
namespace\__storeI328($l4 + 143, $l2);
namespace\__storeI328($l4 + 142, $l3);
namespace\__storeI32($l4 + 136, ($l4 + 142) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 132, ($l4 + 143) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 128, ($l4 + 144) & 0xFFFFFFFF);
namespace\__storeI32($l4 + 124, ($l4 + 152) & 0xFFFFFFFF);
if ((((23 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B88; }
namespace\__zero24($l4 + 168);
$l5 = (F2757::run(($l4 + 168) & 0xFFFFFFFF, $l6, ($l4 + 124) & 0xFFFFFFFF));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B87; }
F710::run($l4, ($l4 + 168) & 0xFFFFFFFF, $l5, 2095534377);
$l5 = (namespace\__loadI64($l4 + 16));
$l8 = (namespace\__loadI64($l4 + 8));
$l2 = (namespace\__loadI32($l4 + 4));
$l1 = (namespace\__loadI32($l4));
goto B9;
B88:
namespace\f73(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 2095534377);
$l5 = (namespace\__loadI64($l4 + 64));
$l9 = (namespace\__loadI64($l4 + 48));
$l1 = ($l9 & 0xFFFFFFFF);
$l8 = (F2757::run($l1, $l6, ($l4 + 124) & 0xFFFFFFFF));
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B86; }
if ((($l8 !== 0))) { goto B119; }
namespace\f80($l9 & 4294967295);
$l8 = 0;
$l2 = 0;
$l1 = 1098293;
$l5 = 0;
goto B9;
B119:
if ((((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B129; }
F710::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l8, 2095534377);
$l5 = (namespace\__loadI64($l4 + 40));
$l8 = (namespace\__loadI64($l4 + 32));
$l2 = (namespace\__loadI32($l4 + 28));
$l1 = (namespace\__loadI32($l4 + 24));
namespace\f80($l9 & 4294967295);
goto B9;
B129:
$l2 = 0;
goto B9;
B87:
F51::run(1047767188, 22);
namespace\__trap();
B86:
namespace\f80($l9 & 4294967295);
F51::run(1047767188, 49);
namespace\__trap();
B9:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l2);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
