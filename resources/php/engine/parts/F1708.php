<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1708 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = __loadI64($l0 + 128);
$l1 = $t0;
$t1 = __loadI64($l0 + 120);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = __loadI64($l0 + 168);
$l1 = $t2;
$l4 = (__ltu64($l1, $l3)) ? $l3 : $l1;
$t3 = __loadI32($l0 + 112);
$l2 = ((($l2) ? (($l0 + 112) & 0xFFFFFFFF) : $t3) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l1);
if ($t4) { break 2; }
$t5 = __loadI648U($l2);
$l3 = $t5;
$t6 = __ltu64(32, $l3);
if ($t6) { break 2; }
$t7 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t7) { break 2; }
$l1 = __add64($l1, 1);
__storeI64($l0 + 168, $l1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
