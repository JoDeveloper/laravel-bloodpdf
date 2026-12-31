<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2274 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
$t0 = __loadI6432U($l0);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
do {
$t2 = (($l1 & 1) === 0);
if ($t2) { break 1; }
$t3 = F1641::run(0, 240, 1);
__storeI32($l0, (($t3 & 0xFFFFFFFF)) | 1);
return;
} while (false);
$t4 = F1641::run($l1, 240, 1);
$l2 = ($t4 & 0xFFFFFFFF);
__storeI32($l0, $l2);
F179::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
}
}
