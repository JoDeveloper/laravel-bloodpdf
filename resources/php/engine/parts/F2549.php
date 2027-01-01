<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2549 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __ltu64(16, $l1);
if ($t0) { break 1; }
$t1 = F15::run((__ltu64(2147483647, $l0)) ? 4294967295 : (($l0 & 0xFFFFFFFF)));
$l1 = $t1;
break 2;
} while (false);
__storeI64($l2 + 8, 0);
$t2 = F17::run(($l2 + 8) & 0xFFFFFFFF, (__ltu64(2147483647, $l1)) ? 4294967295 : (($l1 & 0xFFFFFFFF)), (__ltu64(2147483647, $l0)) ? 4294967295 : (($l0 & 0xFFFFFFFF)));
$l3 = $t2;
$t3 = __loadI64($l2 + 8);
$l1 = ($l3) ? 0 : $t3;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
