<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F270 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
$t0 = F279::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 1832) & 0xFFFFFFFF));
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 1712) & 0xFFFFFFFF));
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 2863);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 2864);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = __loadI328U($l0 + 2862);
$l1 = $t10;
} while (false);
return $l1;
}
}
