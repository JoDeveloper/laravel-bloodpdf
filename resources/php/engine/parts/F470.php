<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F470 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l1 + 92));
if ((($l3 === 4294967295))) { goto B6; }
$t2 = namespace\__loadI64($l0 + 2624);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = ((namespace\__loadI32($l0 + 2616)) + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l3 + 676) & 0xFFFFFFFF)));
if ((($l4 === 4294967295))) { goto B6; }
namespace\__storeI32($l0 + 3240, $l4);
namespace\__storeI32($l0 + 3244, (namespace\__loadI32((($l3 + 680) & 0xFFFFFFFF))));
goto B5;
B6:
$t8 = namespace\__loadI64($l0 + 1568);
$l3 = (namespace\__loadI32($l1 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B5; }
$l4 = ((namespace\__loadI32($l0 + 1560)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + 3027) & 0xFFFFFFFF))) === 0))) { goto B5; }
namespace\__storeI32($l0 + 3264, (namespace\__loadI32((($l4 + 3024) & 0xFFFFFFFF))));
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F561::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l3);
namespace\__storeI32($l2 + 3032, 0);
namespace\__storeI32($l1 + 84, (F140::run($l0, ($l2 + 8) & 0xFFFFFFFF)));
B5:
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
