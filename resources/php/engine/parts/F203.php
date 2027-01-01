<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F203 {
public static function run($l0, $l1) {
$t0 = namespace\__loadF64($l0 + 8);
$t1 = namespace\__loadF64($l0 + 24);
$l2 = (namespace\__loadF64($l0 + 48));
$t3 = namespace\__loadF64($l0 + 56);
$l1 = namespace\__fdiv(($l1 - $l2), ($t3 - $l2));
$l1 = (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1);
$t4 = namespace\__loadI328U($l0 + 81);
return $t0 + ($t1 * (($t4) ? $l1 : ((1.0) - $l1)));
}
}
