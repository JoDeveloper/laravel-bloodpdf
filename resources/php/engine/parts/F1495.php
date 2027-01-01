<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1495 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadF64($l2 + 8);
$t1 = __loadF64($l2 + 24);
$t2 = __loadF64($l3 + 8);
$t3 = __loadF64($l3 + 24);
F1172::run($l4, $l0, $l1, $t0, $t1, $t2, $t3);
$l1 = 0.0;
do {
$t4 = __loadI64($l4);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t7 = __loadI64($l4 + 8);
$t8 = __loadF64($l2);
$t9 = __loadF64($l2 + 16);
$t10 = __loadF64($l3);
$t11 = __loadF64($l3 + 16);
$t12 = F1117::run($t6, \unpack('e', \pack('q', $t7))[1], $t8, $t9, $t10, $t11);
$l1 = $t12;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
}
}
