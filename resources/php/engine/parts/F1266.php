<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1266 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 3312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l0 + 736);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$t2 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l4 + 160) & 0xFFFFFFFF, ($t2 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l4 + 160) & 0xFFFFFFFF);
$l5 = (namespace\__loadI328U($l4 + 3220));
$t4 = namespace\__loadI328U($l4 + 3270);
$t5 = namespace\__loadI328U($l4 + 3219);
$l6 = (((int)((($l5 & 6) === 2))) & $t4) & ((int)((($t5 & 255) !== 20)));
if (($l6)) { goto B20; }
namespace\f888(($l4 + 160) & 0xFFFFFFFF);
goto B12;
B20:
$t7 = namespace\__loadI32($l4 + 2328);
$l7 = (namespace\__loadI64($l4 + 2336));
F1261::run($l4, $l0, ($l4 + 160) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $t7, $l7, $l2);
$l7 = (namespace\__loadI64($l4 + 16));
$l8 = (namespace\__loadI64($l4 + 8));
$l9 = (namespace\__loadI32($l4 + 4));
$l10 = (namespace\__loadI32($l4));
$l11 = ($l4 + 64) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l11, (namespace\__loadI64($l3)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI328($l4 + 24, 0);
$l12 = (namespace\__loadI64($l4 + 80));
if ((($l12 > 0))) { goto B52; }
if ((($l12 !== -5764607523034234880))) { goto B51; }
B52:
namespace\f115($l11);
B51:
namespace\__storeI32($l4 + 144, $l2);
namespace\__storeI32($l4 + 148, $l1);
namespace\__storeI3216($l4 + 156, 1);
namespace\__storeI64($l4 + 104, $l7);
namespace\__storeI64($l4 + 96, $l8);
namespace\__storeI32($l4 + 92, $l9);
namespace\__storeI32($l4 + 88, $l10);
namespace\__storeI32($l4 + 152, 0);
namespace\__storeI64($l4 + 112, 0);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 136, 0);
namespace\f888(($l4 + 160) & 0xFFFFFFFF);
if ((($l5 !== 3))) { goto B75; }
F539::run(($l0 + 4472) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
goto B12;
B75:
F539::run(($l0 + 4448) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
goto B12;
B13:
namespace\f48(519711675, 1);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l4 + 3312) & 0xFFFFFFFF;
return $l6;
}
}
