<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1078 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
$t0 = __loadI64($l0 + 464);
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l0 + 712) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 832);
$l5 = $t2;
__storeI64($l0 + 464, 0);
$t3 = __loadI32($l0 + 456);
$l6 = $t3;
__storeI64($l0 + 456, 0);
$t4 = __loadI64($l0 + 472);
$l7 = $t4;
__storeI64($l0 + 472, 0);
$l8 = $l2;
$l0 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 24);
__storeI64($l1 + 24, $t6);
$t7 = __loadI64($l0 + 16);
__storeI64($l1 + 16, $t7);
$t8 = __loadI64($l0 + 8);
__storeI64($l1 + 8, $t8);
$t9 = __loadI64($l0);
__storeI64($l1, $t9);
do {
$t10 = ($l7 !== 0);
if ($t10) { break 1; }
F287::run($l1);
} while (false);
$t11 = __loadI32($l1 + 24);
F2236::run($l4, $l5, $l3, $t11);
$t12 = __loadI32($l1);
$t13 = __loadI64($l1 + 8);
$l9 = $t13;
F214::run($l4, (($l9 === 0)) ? 1298368 : $t12, $l9);
F660::run($l1);
F98::run($l4, 1094114, 8);
$l8 = __add64($l8, -1);
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t14 = __loadI64(0 + 1298136);
$l8 = $t14;
$l9 = $l8 & 4294967295;
__storeI64(0 + 1298136, ((($l9 === 4294967295)) ? 4294967295 : (__add64($l9, 1))) | ($l8 & -4294967296));
F662::run($l6, ($l6) ? ((($l7 === 0)) ? $l2 : 0) : $l2, $l7);
__storeI6432(0 + 1298136, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
