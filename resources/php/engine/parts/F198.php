<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F198 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l4 = 0.0;
do {
$t0 = __loadF64($l0 + 2752);
$l5 = $t0;
$t1 = ($l5 <= (0.001));
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l2);
$t5 = __loadF64($l2 + 16);
$t6 = __loadF64($l3);
$t7 = __loadF64($l3 + 16);
$t8 = F55::run($l1, (($t4 + $t5) + $t6) + $t7);
$t9 = __loadF64($l2 + 8);
$t10 = __loadF64($l2 + 24);
$t11 = __loadF64($l3 + 8);
$t12 = __loadF64($l3 + 24);
$t13 = F151::run(1, $l5 * $t8, $t9, $t10, $t11, $t12);
$s0 = $t13;
return $s0;
} while (false);
$l4 = $l5 * ((($l1 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807))) ? (0.0) : $l1) : (0.0));
} while (false);
return $l4;
}
}
