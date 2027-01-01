<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F569 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
$t0 = __loadI328U($l0 + 102);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 16);
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l0 + 24);
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
$t6 = __loadI3216U($l0 + 100);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI32($l0 + 84);
$t11 = __loadI32($l1 + 304);
$l2 = (int)(($t10 === $t11));
} while (false);
return $l2;
}
}
