<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2243 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 152));
$l4 = 0;
$t1 = namespace\__loadI32($l0 + 2832);
$t2 = namespace\__loadI32($l0 + 2836);
$t3 = namespace\__loadI328U($l0 + 456);
$t4 = namespace\__loadI328U($l0 + 457);
$t5 = namespace\__loadI328U($l0 + 458);
$t6 = namespace\__loadI328U($l0 + 459);
F1644::run(($l2 + 672) & 0xFFFFFFFF, $l1, ($l0 + 256) & 0xFFFFFFFF, 4294967295, 0, $t1, $t2, $t3, $t4, $t5, $t6);
if ((($l3 === 0))) { goto B16; }
$l4 = ((namespace\f267($l3, 4, 1580435971)) & 0xFFFFFFFF);
B16:
if ((((namespace\__loadI64($l0 + 2312)) === 0))) { goto B22; }
namespace\f85((namespace\__loadI6432U($l0 + 2296)));
B22:
namespace\__store24($l0 + 2296, $l3, $l3, $l4);
$l5 = (namespace\__loadI32($l1 + 276));
$l6 = (namespace\__loadI32($l1 + 272));
namespace\f75(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, 1580435971);
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI32($l2 + 8));
namespace\__storeI64($l4 + 8, -4294967296);
namespace\__storeI32($l4 + 4, $l6);
namespace\__storeI32($l4, (($l5 === 4294967295)) ? $l6 : $l5);
namespace\__storeI64($l2 + 656, 1);
namespace\__storeI32($l2 + 652, 0);
namespace\__storeI64($l2 + 664, $l3);
namespace\__storeI32($l2 + 648, $l4);
F437::run(($l2 + 24) & 0xFFFFFFFF);
$l4 = ($l0 + 464) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, $l4, 312);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 24) & 0xFFFFFFFF, 312);
F1641::run($l0, $l1, ($l2 + 672) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 648) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 664)) === 0))) { goto B54; }
namespace\f85((namespace\__loadI6432U($l2 + 648)));
B54:
F1642::run(($l2 + 672) & 0xFFFFFFFF);
F438::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 336) & 0xFFFFFFFF, 312);
$__bloodpdfEngineG0 = ($l2 + 912) & 0xFFFFFFFF;
}
}
