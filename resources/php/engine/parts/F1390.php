<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1390 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 8);
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t2 = __loadI64($l0 + 8);
$l1 = __add64($t2, -1);
__storeI64($l0 + 8, $l1);
$t3 = __loadI32($l0);
$t4 = __loadI6432U((($t3 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
return $t4 << (32 & 63);
}
}
