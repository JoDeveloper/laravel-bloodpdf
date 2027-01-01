<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F919 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 6256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$t0 = namespace\__loadI64($l0 + 1424);
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B7:
F497::run(($l3 + 3128) & 0xFFFFFFFF, $l0, $l4);
$t4 = namespace\__loadI328U($l3 + 4616);
$l6 = (namespace\__loadI328U($l3 + 3464));
namespace\__storeI32($l0 + 3576, (($t4 | $l6) & 255) ? 4294967295 : $l1);
$l4 = ($l3 + 4600) & 0xFFFFFFFF;
if ((($l6 !== 1))) { goto B22; }
F920::run(($l3 + 3464) & 0xFFFFFFFF);
B22:
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI328($l3 + 3464, 0);
namespace\__copy($__bloodpdfEngineM, $l3, ($l3 + 3128) & 0xFFFFFFFF, 3128);
$l4 = (F139::run($l0, $l3));
$l7 = (namespace\__loadI64($l0 + 1424));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B37; }
$l2 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B44; }
namespace\__store24($l3, 0, $l7, $l2);
F527::run($l3, $l7, $l7, 2131424785);
$l2 = (namespace\__loadI32($l3));
$l5 = (namespace\__loadI64($l3 + 8));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l3 + 16)), $l5, $l2);
B44:
namespace\__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$__bloodpdfEngineG0 = ($l3 + 6256) & 0xFFFFFFFF;
return;
B37:
namespace\f48(1065712392, 31);
namespace\__trap();
}
}
