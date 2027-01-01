<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F815 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32($l1 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l6 = ((namespace\__loadI32($l0 + 1560)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l6 + 3082));
$l2 = (F814::run($l2, $l7));
$l6 = (namespace\__loadI328U($l6 + 3083));
$l3 = (F814::run($l3, $l6)) & 255;
$l2 = $l2 & 255;
if ((($l2 !== $l7))) { goto B23; }
if ((($l3 === ($l6 & 255)))) { goto B22; }
B23:
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F497::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l5);
namespace\__storeI328($l4 + 3091, $l3);
namespace\__storeI328($l4 + 3090, $l2);
namespace\__storeI32($l1 + 84, (F139::run($l0, ($l4 + 8) & 0xFFFFFFFF)));
B22:
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
return;
B6:
namespace\f48(537781272, 5);
namespace\__trap();
}
}
