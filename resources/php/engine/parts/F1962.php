<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1962 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l11 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F136::run(($l11 + 13) & 0xFFFFFFFF, $l2, $l3);
$l12 = 0;
do {
$t0 = __loadI328U($l11 + 13);
$t1 = $t0;
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l11 + 14);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI328U($l11 + 15);
$t5 = F100::run($l0, $l1, __fdiv(((float)$t4), (255.0)), 1.0);
$l2 = $t5;
break 2;
} while (false);
$t6 = F1963::run($l0, $l2, $l3, 1);
$t7 = F1964::run($l0, $l4, 1, $l5, $l6, $t6);
$t8 = F1171::run($l0, $l1, $t7, $l7, $l8, $l9, $l10);
$l2 = $t8;
} while (false);
$l12 = ($l2 << (32 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l11 + 16) & 0xFFFFFFFF;
return $l12;
}
}
