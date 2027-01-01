<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F602 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
$t0 = __loadI64($l1 + 5456);
$l4 = $t0;
$l5 = __sub64($l4, $l2);
$l4 = (__ltu64($l4, $l5)) ? 0 : $l5;
$l2 = ((__mul32($l2, 920)) + 600) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l1 + 5448);
$t3 = __loadI64((($t2 + $l2) & 0xFFFFFFFF));
F755::run(($l3 + 8) & 0xFFFFFFFF, $t3);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t4 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l3 + 16);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l3 + 8);
__storeI64($l0, $t6);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
