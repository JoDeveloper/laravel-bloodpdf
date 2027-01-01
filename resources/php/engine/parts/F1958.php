<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1958 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = $l3 & 255;
if ($t0) { break 1; }
if (($addr = $l0 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = F1202::run($t1);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$t4 = __loadI328U((($l0 + 1680) & 0xFFFFFFFF));
$t5 = __loadI328U((($l0 + 1632) & 0xFFFFFFFF));
F511::run((int)(($t4 === 0)), (int)(($t5 === 0)), $l1, $l2, $l4);
} while (false);
}
}
