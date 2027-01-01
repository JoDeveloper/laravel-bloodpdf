<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1203 {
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
$l4 = ($__bloodpdfEngineG0 - 3296) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l0 + 736);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$t2 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l4 + 168) & 0xFFFFFFFF, ($t2 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l4 + 168) & 0xFFFFFFFF);
$l5 = (namespace\__loadI328U($l4 + 3204));
$t4 = namespace\__loadI328U($l4 + 3254);
$t5 = namespace\__loadI328U($l4 + 3203);
$l6 = (((int)((($l5 & 6) === 2))) & $t4) & ((int)(($t5 !== 20)));
if (($l6)) { goto B20; }
namespace\f854(($l4 + 168) & 0xFFFFFFFF);
goto B12;
B20:
$t7 = namespace\__loadI32($l4 + 2312);
$l7 = (namespace\__loadI64($l4 + 2320));
F1198::run(($l4 + 8) & 0xFFFFFFFF, $l0, ($l4 + 168) & 0xFFFFFFFF, (($l7 === 0)) ? 1299392 : $t7, $l7, $l2);
$l7 = (namespace\__loadI64($l4 + 24));
$l8 = (namespace\__loadI64($l4 + 16));
$l9 = (namespace\__loadI32($l4 + 12));
$l10 = (namespace\__loadI32($l4 + 8));
$l11 = ($l4 + 72) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l11, (namespace\__loadI64($l3)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI328($l4 + 32, 0);
$l12 = (namespace\__loadI64($l4 + 88));
if ((($l12 > 0))) { goto B52; }
if ((($l12 !== -5764607523034234880))) { goto B51; }
B52:
namespace\f73($l11);
B51:
namespace\__storeI32($l4 + 152, $l2);
namespace\__storeI32($l4 + 156, $l1);
namespace\__storeI3216($l4 + 164, 1);
namespace\__storeI64($l4 + 112, $l7);
namespace\__storeI64($l4 + 104, $l8);
namespace\__storeI32($l4 + 100, $l9);
namespace\__storeI32($l4 + 96, $l10);
namespace\__storeI32($l4 + 160, 0);
namespace\__storeI64($l4 + 120, 0);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 136, 0);
namespace\__storeI64($l4 + 144, 0);
namespace\f854(($l4 + 168) & 0xFFFFFFFF);
if ((($l5 !== 3))) { goto B75; }
F530::run(($l0 + 4224) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
goto B12;
B75:
F530::run(($l0 + 4200) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
goto B12;
B13:
namespace\f48(519711675, 1);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l4 + 3296) & 0xFFFFFFFF;
return $l6;
}
}
