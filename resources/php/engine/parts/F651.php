<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F651 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
F520::run(($l2 + 32) & 0xFFFFFFFF, __add64($l3, 91));
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 272236);
F89::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
F122::run(($l2 + 32) & 0xFFFFFFFF, 0);
F657::run(($l2 + 32) & 0xFFFFFFFF, ((($l3 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF);
F89::run(($l2 + 32) & 0xFFFFFFFF, $l1);
F88::run(($l2 + 32) & 0xFFFFFFFF, 0);
F122::run(($l2 + 32) & 0xFFFFFFFF, 0);
F122::run(($l2 + 32) & 0xFFFFFFFF, 0);
F658::run(($l2 + 32) & 0xFFFFFFFF, 0);
$l3 = 68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F88::run(($l2 + 32) & 0xFFFFFFFF, 0);
$l3 = __add64($l3, -1);
$t2 = ($l3 !== 0);
if ($t2) { continue 1; }
break;
}
$t3 = __loadI32($l2 + 32);
$l1 = $t3;
__storeI32($l0, $l1);
$t4 = __loadI64($l2 + 48);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l2 + 56);
$l4 = $t5;
$t6 = __loadI64($l2 + 40);
$l3 = $t6;
__storeI64($l0 + 8, ($l1) ? ((__ltu64($l4, $l3)) ? $l4 : $l3) : $l3);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
