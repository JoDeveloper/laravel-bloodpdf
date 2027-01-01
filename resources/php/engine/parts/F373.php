<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F373 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l0);
$l2 = $t0;
$t1 = __loadI32($l0 + 8);
$l3 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 < 8);
if ($t2) { break 2; }
$t3 = F74::run($l1, 1, 445888933);
$l4 = $t3;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l3);
$l5 = __shru64($l2, 8);
__storeI64($l0, $l5);
__storeI648($l4, $l2);
$l2 = $l5;
continue 1;
}
} while (false);
}
}
