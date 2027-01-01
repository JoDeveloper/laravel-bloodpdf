<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2353 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 16) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l2 + 32);
$l3 = $t0;
__storeI64($l2 + 56, $l3);
$t1 = __loadI64($l2 + 24);
__storeI64($l2 + 48, $t1);
$t2 = __loadI64($l2 + 16);
__storeI64($l2 + 40, $t2);
F648::run($l2, ($l2 + 40) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 8);
$l4 = $t3;
$t4 = __loadI64($l2);
$l5 = $t4;
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t6 = ($l5 !== 0);
if ($t6) { break 1; }
$l6 = \unpack('e', \pack('q', $l4))[1];
$t7 = $l6;
$l6 = \abs($l6);
$l1 = (__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l6))[1]))) ? $l1 : ((($l6 == (INF))) ? $l1 : $t7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l1;
}
}
