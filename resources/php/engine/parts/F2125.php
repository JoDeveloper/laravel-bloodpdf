<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2125 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
F97::run(($l2 + 8) & 0xFFFFFFFF, __add64($l3, 91));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1059900, 4);
F655::run(($l2 + 8) & 0xFFFFFFFF, 0);
F260::run(($l2 + 8) & 0xFFFFFFFF, ((($l3 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF);
$t2 = __loadI32($l1);
F98::run(($l2 + 8) & 0xFFFFFFFF, ($l4) ? $l1 : $t2, $l3);
F99::run(($l2 + 8) & 0xFFFFFFFF, 0);
F655::run(($l2 + 8) & 0xFFFFFFFF, 0);
F655::run(($l2 + 8) & 0xFFFFFFFF, 0);
F657::run(($l2 + 8) & 0xFFFFFFFF, 0);
$l3 = 68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F99::run(($l2 + 8) & 0xFFFFFFFF, 0);
$l3 = __add64($l3, -1);
$t3 = ($l3 !== 0);
if ($t3) { continue 1; }
break;
}
$t4 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l2 + 8);
__storeI64($l0, $t6);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
