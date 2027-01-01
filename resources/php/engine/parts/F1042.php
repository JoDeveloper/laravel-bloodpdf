<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1042 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F511::run(($l7 + 16) & 0xFFFFFFFF, ($l0 + 1568) & 0xFFFFFFFF, $l2);
do {
$t0 = __loadI64($l7 + 16);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t3 = __loadI64($l7 + 24);
$t4 = F1117::run($t2, \unpack('e', \pack('q', $t3))[1], $l3, $l4, $l5, $l6);
$t5 = F157::run($l1, $t4);
$l1 = $t5;
} while (false);
F511::run($l7, ($l0 + 1544) & 0xFFFFFFFF, $l2);
do {
$t6 = __loadI64($l7);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t9 = __loadI64($l7 + 8);
$t10 = F1117::run($t8, \unpack('e', \pack('q', $t9))[1], $l3, $l4, $l5, $l6);
$t11 = F152::run($l1, $t10);
$l1 = $t11;
} while (false);
$t12 = F152::run(0.0, $l1);
$l1 = $t12;
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l1;
}
}
