<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1972 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0))) { goto B8; }
$l6 = ($l1 + 3224) & 0xFFFFFFFF;
$l5 = (F334::run($l6, $l2));
if (((($l5 & 255) !== 1))) { goto B16; }
$l7 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B15;
B16:
F1385::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI328U($l3 + 32)) === 0))) { goto B14; }
$t8 = (namespace\__loadI328U($l3 + 40));
if ($t8 === 0) { goto B29; } elseif ($t8 === 1) { goto B30; } else { goto B31; }
B31:
F256::run(($l3 + 40) & 0xFFFFFFFF);
goto B14;
B30:
$l4 = 1;
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 64)));
goto B8;
B29:
$l7 = (namespace\__loadI32($l3 + 120));
if (((F688::run($l1, ($l3 + 48) & 0xFFFFFFFF)) & 1)) { goto B51; }
$l4 = 0;
F327::run(($l1 + 4664) & 0xFFFFFFFF, 1060413, 0, 49, 0);
goto B8;
B51:
$l5 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l3 + 24, $l5);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2)));
if ((($l5 > 0))) { goto B67; }
if ((($l5 !== -5764607523034234880))) { goto B66; }
B67:
namespace\f115(($l3 + 8) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 24));
B66:
$t21 = namespace\__loadI32($l3 + 8);
$t22 = namespace\__loadI32($l3 + 12);
$t23 = namespace\__loadI64($l3 + 16);
F338::run($l6, $t21, $t22, $t23, $l5, $l7);
B15:
$l2 = (namespace\__loadI32($l1 + 4400));
$l5 = (namespace\__loadI64($l1 + 4408));
$l8 = (F2242::run((($l5 === 0)) ? 1299584 : $l2, $l5, $l7));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B8; }
namespace\__storeI32($l0 + 32, $l7);
namespace\__storeI328($l0 + 8, 0);
$l2 = ($l2 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t28 = namespace\__loadI32($l2 + 80);
namespace\__storeF64($l0 + 24, (float)$t28);
$t29 = namespace\__loadI32($l2 + 76);
namespace\__storeF64($l0 + 16, (float)$t29);
$l4 = 1;
goto B8;
B14:
$l4 = 0;
B8:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
