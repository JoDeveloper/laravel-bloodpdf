<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F197 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F241::run(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = __loadI64($l2 + 8);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 16);
$l1 = \unpack('e', \pack('q', $t2))[1];
break 2;
} while (false);
F238::run(($l2 + 24) & 0xFFFFFFFF, $l0);
$t3 = __loadI328U($l2 + 24);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l2 + 48);
__storeI64($l2 + 72, $t5);
$t6 = __loadI64($l2 + 40);
__storeI64($l2 + 64, $t6);
$t7 = __loadI64($l2 + 32);
__storeI64($l2 + 56, $t7);
$t8 = F2353::run(($l2 + 56) & 0xFFFFFFFF, $l1);
$l1 = $t8;
$t9 = __loadI64($l2 + 72);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l1;
}
}
