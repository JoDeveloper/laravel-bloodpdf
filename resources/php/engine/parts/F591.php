<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F591 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 56));
$l4 = (((13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : 13;
$l5 = (namespace\__loadI64($l0 + 64));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$t3 = namespace\__loadI6432U($l0 + 48);
$l6 = $l5 << (1 & 63);
namespace\f73(($l2 + 8) & 0xFFFFFFFF, $t3, $l3, $l5, 4, (($l5 < 1)) ? $l4 : (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l6), 0, 4048674437);
$l4 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l2 + 24)));
namespace\__storeI32($l0 + 52, 0);
namespace\__storeI6432($l0 + 48, $l4);
B6:
$l7 = ($l0 + 48) & 0xFFFFFFFF;
if ((($l3 === 0))) { goto B25; }
namespace\__storeI64($l0 + 56, 0);
B25:
namespace\__storeI6432((namespace\f69($l7, 4, 4048674437)), $l1);
$l7 = ((F265::run(2, 8, 4048674437)) & 0xFFFFFFFF);
namespace\__storeI64($l7, (((($l1 >> 25) & 549755813887)) & 127) | -9187201950435737600);
namespace\__storeI64($l7 + 8, -9187201950435737472);
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B36; }
namespace\f80((namespace\__loadI6432U($l0)));
B36:
namespace\__store24($l0, 2, 2, $l7);
$l3 = (namespace\f266(16, 4, 4048674437));
if ((((namespace\__loadI64($l0 + 40)) === 0))) { goto B49; }
namespace\f80((namespace\__loadI6432U($l0 + 24)));
B49:
namespace\__storeI64($l0 + 72, 11);
namespace\__storeI64($l0 + 40, 16);
namespace\__storeI64($l0 + 32, 16);
namespace\__storeI32($l0 + 28, 0);
namespace\__storeI6432($l0 + 24, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
