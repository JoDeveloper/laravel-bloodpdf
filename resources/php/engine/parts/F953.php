<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F953 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B8; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B8:
$t4 = namespace\__loadI64($l0 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B18; }
$l6 = 4294967295;
$l7 = ((namespace\__loadI32($l0 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l7 + 1512) & 0xFFFFFFFF))))) { goto B23; }
$l6 = ((namespace\__loadI328U($l7 + 336))) ? 4294967295 : $l1;
B23:
namespace\__storeI32($l0 + 4904, $l6);
$l6 = (F1775::run($l0, $l4, $l2));
$l8 = (namespace\__loadI64($l0 + 2432));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B17; }
$l4 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B41; }
namespace\__store24($l3 + 8, 0, $l8, $l4);
namespace\f579(($l3 + 8) & 0xFFFFFFFF, $l8, $l8, 2131424785);
$l4 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l3 + 24)), $l5, $l4);
B41:
namespace\__storeI32((($l4 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B18:
namespace\f48(1065712392, 7);
namespace\__trap();
B17:
namespace\f48(1065712392, 33);
namespace\__trap();
}
}
