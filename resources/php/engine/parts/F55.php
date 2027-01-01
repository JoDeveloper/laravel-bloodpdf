<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F55 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI32(0 + 1296776);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 2; }
$t2 = __loadI64($l1 + 8);
$t3 = __ltu64($t2, $l0);
if ($t3) { break 2; }
$t4 = __loadI32($l1);
__storeI32(0 + 1296776, $t4);
$t5 = __loadI32($l1 + 16);
$t6 = __loadI64($l1 + 24);
$t7 = __loadI32($l1 + 32);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t7])($t5, $t6);
continue 1;
}
} while (false);
__storeI64(0 + 1296784, $l0);
}
}
