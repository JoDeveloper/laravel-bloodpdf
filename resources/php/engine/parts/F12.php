<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F12 {
public static function run() {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l0 = 0;
$l1 = 0;
__storeI64(0 + 435168, 0);
__storeI64(0 + 435176, 0);
__storeI328(0 + 435696, 0);
$t0 = __loadI32(0 + 435164);
$l0 = $t0;
__storeI32(0 + 435164, 0);
do {
$t1 = ($l0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32(0 + 435700);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$l1])($l0);
} while (false);
}
}
