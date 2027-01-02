<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F960 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI64($l0 + 736);
$l6 = (namespace\__loadI32($l1 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B4; }
$t3 = namespace\__loadI32($l0 + 728);
F961::run($l5, ($t3 + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l3, $l4);
$l3 = (namespace\__loadF64($l5 + 8));
$l2 = (namespace\__loadF64($l5));
if ((($l2 != (0.0)))) { goto B15; }
if ((($l3 == (0.0)))) { goto B14; }
B15:
F580::run($l0, $l1, $l2, $l3);
B14:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
B4:
namespace\f48(2113620798, 1);
namespace\__trap();
}
}
