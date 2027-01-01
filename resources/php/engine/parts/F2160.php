<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2160 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI64($l0 + 88);
F545::run($l1, $l0, $t0);
do {
$t1 = __loadI64($l1);
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 8);
$l3 = $t3;
F546::run(($l0 + 80) & 0xFFFFFFFF, $l3);
F2161::run(($l0 + 104) & 0xFFFFFFFF, $l3);
F547::run($l0, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
