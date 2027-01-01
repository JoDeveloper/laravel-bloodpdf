<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1493 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F1592::run(($l12 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l3 + 1520) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
do {
$t0 = __loadI64($l12 + 16);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l12 + 24);
$t3 = F157::run($l4, \unpack('e', \pack('q', $t2))[1]);
$l4 = $t3;
} while (false);
F1592::run($l12, $l0, $l1, $l2, $l3, ($l3 + 1496) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
do {
$t4 = __loadI64($l12);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI64($l12 + 8);
$t7 = F152::run($l4, \unpack('e', \pack('q', $t6))[1]);
$l4 = $t7;
} while (false);
$t8 = F152::run(0.0, $l4);
$l4 = $t8;
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
return $l4;
}
}
