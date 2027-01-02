<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1214 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F1182::run(($l8 + 8) & 0xFFFFFFFF, $l0);
$l9 = 0;
if ((((namespace\__loadF64($l8 + 8)) != (0.0)))) { goto B8; }
if (($l2 & 1)) { goto B12; }
$t3 = namespace\__loadF64($l1 + 24);
$t4 = namespace\__loadF64($l8 + 16);
if (((((int)(($t3 > ((($t4 - $l7) - ((($l4 > (0.0))) ? ($l4 + ($l6 * (namespace\__u64tof($l5)))) : (0.0))) + (0.02))))) === 0))) { goto B8; }
B12:
$t6 = namespace\__loadI64($l0 + 1592);
$l2 = (namespace\__loadI32($l1 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B7; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l2 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3108)) === 2))) { goto B8; }
$l9 = (F842::run($l0, $l1, $l3));
B8:
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
$s0 = $l9;
return $s0;
B7:
namespace\f48(1031285988, 24);
namespace\__trap();
}
}
