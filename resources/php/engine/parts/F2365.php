<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2365 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l4 + 16));
$t1 = namespace\__loadI64($l4 + 8);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1) !== 0))) { goto B12; }
$l1 = (namespace\__loadI32($l3));
$l4 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B11; }
namespace\__storeI32($l3, $l4);
$l8 = (namespace\__loadI64($l5 + 16));
$t6 = namespace\__loadI64($l5 + 8);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t6) !== 0))) { goto B25; }
namespace\__store24($l6 + 120, 0, 7, 1061063);
$l4 = ($l6 + 120) & 0xFFFFFFFF;
goto B24;
B25:
namespace\__storeI64($l6 + 100, 0);
namespace\__storeI32($l6 + 96, 1098293);
namespace\__storeI64($l6 + 108, 0);
namespace\__storeI32($l6 + 116, 0);
namespace\f184($l5, ($l6 + 96) & 0xFFFFFFFF);
namespace\f179(($l6 + 96) & 0xFFFFFFFF, 1061062, 8, 527275745);
$l4 = ($l6 + 96) & 0xFFFFFFFF;
B24:
F904::run($l1, $l4);
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l6 + 88, $l8);
$l9 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l6 + 80, $l9);
$l10 = (namespace\__loadI64($l4));
namespace\__storeI64($l6 + 72, $l10);
namespace\__storeI64($l6 + 64, $l8);
namespace\__storeI64($l6 + 48, $l10);
namespace\__storeI64($l6 + 56, $l9);
if ((($l8 > 0))) { goto B60; }
if ((($l8 !== -5764607523034234880))) { goto B59; }
B60:
namespace\f115(($l6 + 48) & 0xFFFFFFFF);
B59:
$l4 = (namespace\f69($l2, 24, 527275745));
namespace\__storeI32($l0, $l1);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l6 + 64)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l6 + 56)));
namespace\__storeI64($l4, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l7, (namespace\__loadI64($l6 + 72)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l6 + 80)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l6 + 88)));
goto B8;
B12:
$l8 = (F334::run($l1, $l4));
if (((($l8 & 255) === 1))) { goto B9; }
$l5 = (namespace\__loadI32($l3));
$l11 = ($l5 + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B10; }
namespace\__storeI32($l3, $l11);
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l4)));
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l6 + 40, $l8);
if ((($l8 > 0))) { goto B103; }
if ((($l8 !== -5764607523034234880))) { goto B102; }
B103:
namespace\f115(($l6 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 40));
B102:
$t30 = namespace\__loadI32($l6 + 24);
$t31 = namespace\__loadI32($l6 + 28);
$t32 = namespace\__loadI64($l6 + 32);
F338::run($l1, $t30, $t31, $t32, $l8, $l5);
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l6 + 16, $l8);
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B125; }
if ((($l8 !== -5764607523034234880))) { goto B124; }
B125:
namespace\f115($l6);
B124:
$l3 = (namespace\f69($l2, 24, 527275745));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l6)));
namespace\__storeI64($l7, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l0 + 24));
if ((($l8 > 0))) { goto B148; }
if ((($l8 !== -5764607523034234880))) { goto B147; }
B148:
namespace\f115($l7);
B147:
namespace\__storeI32($l0, $l5);
goto B8;
B11:
namespace\f45(263637872, 9);
namespace\__trap();
B10:
namespace\f45(263637872, 62);
namespace\__trap();
B9:
$l3 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l4)));
$l8 = (namespace\__loadI64($l0 + 24));
if ((($l8 > 0))) { goto B175; }
if ((($l8 !== -5764607523034234880))) { goto B174; }
B175:
namespace\f115($l7);
B174:
namespace\__storeI32($l0, $l3);
B8:
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
