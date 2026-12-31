<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F196 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F197::run(($l13 + 16) & 0xFFFFFFFF, $l5, $l6);
$l14 = 1;
do {
do {
$t0 = __loadI64($l13 + 16);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l4 + 2853) & 0xFFFFFFFF));
$t3 = __loadI64($l13 + 24);
$t4 = F151::run($t2, \unpack('e', \pack('q', $t3))[1], $l7, $l8, $l9, $l10);
$l15 = \unpack('q', \pack('e', $t4))[1];
break 2;
} while (false);
$l14 = 0;
$l15 = 0;
$t5 = __loadI328U($l5 + 16);
$t6 = (((($t5 + 4294967291) & 0xFFFFFFFF) & 255) > 3);
if ($t6) { break 1; }
F1707::run($l13, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12);
$t7 = __loadI64($l13 + 8);
$l15 = $t7;
$t8 = __loadI64($l13);
$l14 = $t8;
} while (false);
__storeI64($l0 + 8, $l15);
__storeI64($l0, $l14);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
}
}
