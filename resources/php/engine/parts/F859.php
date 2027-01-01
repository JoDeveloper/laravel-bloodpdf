<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F859 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l0 = (int)(($t2 === 0));
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 56);
$l0 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = F858::run(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l0 = $t5;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}
}
