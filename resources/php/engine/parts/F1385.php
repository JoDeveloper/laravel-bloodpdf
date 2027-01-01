<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1385 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 >= 14))) { goto B11; }
namespace\__storeI328($l0, 0);
goto B10;
B11:
$t1 = namespace\__loadI64($l1 + 32);
$l2 = ($l2 + 4294967282) & 0xFFFFFFFF;
if (((($l2 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\__storeI328($l0, 0);
goto B10;
B17:
$l2 = ((namespace\__loadI32($l1 + 24)) + ((($l2 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = namespace\__loadI64($l2 + 1168);
$l5 = $l3 & 65535;
if (((($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B25; }
namespace\__storeI328($l0, 0);
goto B10;
B25:
$t6 = namespace\__loadI32($l2 + 1160);
$l3 = (($l3 & 65535) << (1 & 31)) & 0xFFFFFFFF;
$l1 = (namespace\__loadI3216U((($t6 + $l3) & 0xFFFFFFFF)));
$t8 = namespace\__loadI64($l2 + 1192);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B40; }
$l3 = (namespace\__loadI3216U((((namespace\__loadI32($l2 + 1184)) + $l3) & 0xFFFFFFFF)));
if ((($l3 !== 65535))) { goto B39; }
B40:
$l3 = (F708::run($l2, $l1));
B39:
$l6 = (float)($l3 & 65535);
if (((($l1 & 65535) !== 65535))) { goto B54; }
namespace\__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, $l6);
goto B10;
B54:
F1408::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l1);
if ((((namespace\__loadI328U($l4 + 8)) !== 1))) { goto B63; }
$l7 = (namespace\__loadF64($l4 + 32));
$l8 = (namespace\__loadF64($l4 + 24));
$l9 = (namespace\__loadF64($l4 + 16));
$l10 = (namespace\__loadF64($l4 + 40));
namespace\__storeF64($l0 + 40, $l10);
namespace\__storeF64($l0 + 32, $l7);
namespace\__storeF64($l0 + 24, $l8);
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 48, ((int)(($l7 > $l9))) & ((int)(($l10 > $l8))));
goto B10;
B63:
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeI328($l0, 1);
namespace\__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
B10:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
