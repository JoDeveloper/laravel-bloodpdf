<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F592 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$l5 = $l4;
$t2 = __loadI32($l1);
$l6 = $t2;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 104);
do {
$t4 = ($l3 !== 0);
if ($t4) { break 1; }
F332::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
F409::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t5 = __loadI64(0 + 1298136);
$l5 = $t5;
$l7 = $l5 & 4294967295;
__storeI64(0 + 1298136, ((($l7 === 4294967295)) ? 4294967295 : (__add64($l7, 1))) | ($l5 & -4294967296));
F154::run($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
__storeI6432(0 + 1298136, $l5);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
