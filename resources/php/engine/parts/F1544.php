<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1544 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F511::run(($l7 + 16) & 0xFFFFFFFF, $l0, $l3);
F511::run($l7, $l2, $l3);
$l8 = ($l6 & 1) ? (0.0) : $l5;
$t0 = __loadF64($l7 + 24);
$t1 = __loadI64($l7 + 16);
$l4 = (($t1 === 1)) ? ($l8 + $t0) : $l4;
do {
$t2 = __loadI64($l7);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l7 + 8);
$t5 = F157::run($l4, $l8 + (\unpack('e', \pack('q', $t4))[1]));
$l4 = $t5;
} while (false);
$t6 = F255::run($l1, $l3);
$t7 = F152::run($l8 + $t6, $l4);
$t8 = F152::run($l5, $t7);
$l3 = $t8;
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l3;
}
}
