<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1204 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = $l3 & 255;
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 2851);
$t2 = F982::run($t1);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$t4 = __loadI328U((($l0 + 1552) & 0xFFFFFFFF));
$t5 = __loadI328U((($l0 + 1504) & 0xFFFFFFFF));
F948::run((int)(($t4 === 0)), (int)(($t5 === 0)), $l1, $l2, $l4);
} while (false);
}
}
