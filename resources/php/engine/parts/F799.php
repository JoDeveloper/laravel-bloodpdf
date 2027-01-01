<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F799 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI328U($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI328U($l1);
$l0 = (int)(($t2 === 0));
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 56);
do {
$t3 = __loadI328U($l1);
$t4 = $t3;
if ($t4) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t5 = F798::run(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l0 = $t5;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}
}
