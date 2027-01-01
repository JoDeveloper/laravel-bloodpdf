<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F147 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI32($l0 + 92);
$l3 = $t0;
$t1 = ($l3 !== 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$l4 = $t2;
F484::run(($l2 + 8) & 0xFFFFFFFF);
$t3 = F74::run($l1, 696, 2699387437);
__copy($__bloodpdfEngineM, $t3, ($l2 + 8) & 0xFFFFFFFF, 696);
__storeI6432($l0 + 92, $l4);
$l4 = $l4 & 4294967295;
break 2;
} while (false);
$l4 = $l3;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
return $l4;
}
}
