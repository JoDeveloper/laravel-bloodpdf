<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1942 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 2592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI64($l0 + 2648);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = 0;
$l5 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 26)) !== 1))) { goto B8; }
$l5 = (namespace\__loadI328U($l5 + 27));
$l6 = ($l0 + 2496) & 0xFFFFFFFF;
F906::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l1);
$l7 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 48, $l7);
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 8)));
$l0 = (F1292::run(($l3 + 32) & 0xFFFFFFFF, $l5));
if ((($l7 < 1))) { goto B34; }
namespace\f64(($l3 + 32) & 0xFFFFFFFF);
B34:
if (((($l0 & 1) === 0))) { goto B8; }
$l4 = 0;
F1387::run(($l3 + 56) & 0xFFFFFFFF, $l6, $l1, 0);
if ((((namespace\__loadI328U($l3 + 2586)) !== 1))) { goto B10; }
if (((namespace\__loadI328U($l3 + 2584)))) { goto B9; }
$l1 = (namespace\__loadI328U($l3 + 2585));
F1388::run(($l3 + 56) & 0xFFFFFFFF);
if (($l1)) { goto B8; }
if (((namespace\__loadI328U((($l2 + 1512) & 0xFFFFFFFF))))) { goto B8; }
if (((((int)(((namespace\__loadF64($l2 + 2952)) <= (0.001)))) === 0))) { goto B8; }
$l4 = 1;
goto B8;
B11:
namespace\f48(1303717084, 1);
namespace\__trap();
B10:
F1388::run(($l3 + 56) & 0xFFFFFFFF);
goto B8;
B9:
F1388::run(($l3 + 56) & 0xFFFFFFFF);
B8:
$__bloodpdfEngineG0 = ($l3 + 2592) & 0xFFFFFFFF;
return $l4;
}
}
