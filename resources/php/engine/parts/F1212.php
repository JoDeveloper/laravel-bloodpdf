<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1212 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l7 = 0;
do {
do {
$t0 = (((int)(($l2 <= (0.0)))) === 0);
if ($t0) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$t1 = __loadF64($l1 + 2752);
$l9 = $t1;
$t2 = ($l9 <= (0.001));
if ($t2) { break 1; }
$t3 = __loadI328U($l1 + 2853);
$l8 = \unpack('q', \pack('e', (__fdiv((($t3) ? (((($l2 + $l4) + $l3) + $l6) + $l5) : $l2), $l9))))[1];
$l7 = 1;
} while (false);
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l7);
}
}
