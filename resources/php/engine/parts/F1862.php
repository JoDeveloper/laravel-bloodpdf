<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1862 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 0);
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l3, $l4);
if ($t2) { break 2; }
F1846::run($l2, $l1, $l3);
$t3 = __loadI328U($l2);
$t4 = ($t3 !== 1);
if ($t4) { break 2; }
$t5 = __loadI64($l2 + 16);
$l3 = $t5;
$t6 = __loadF64($l2 + 8);
$l5 = $t6;
$t7 = F74::run(($l2 + 24) & 0xFFFFFFFF, 8, 3579407263);
__storeF64($t7, $l5);
continue 1;
}
} while (false);
$t8 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t8);
$t9 = __loadI64($l2 + 32);
__storeI64($l0 + 8, $t9);
$t10 = __loadI64($l2 + 24);
__storeI64($l0, $t10);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
