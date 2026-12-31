<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F656 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l1 & 255;
$l7 = $l2 & 255;
F520::run(($l5 + 32) & 0xFFFFFFFF, __add64((__add64((__add64($l4, ($l6 << (8 & 63)))), ($l7 << (8 & 63)))), 48));
$l8 = 0;
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 4);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, 301198);
F89::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F88::run(($l5 + 32) & 0xFFFFFFFF, $l1);
F88::run(($l5 + 32) & 0xFFFFFFFF, $l2);
F88::run(($l5 + 32) & 0xFFFFFFFF, 2);
F88::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 256);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 256);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 0);
F122::run(($l5 + 32) & 0xFFFFFFFF, 256);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t0 = ($l8 === $l6);
if ($t0) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l9 === 256);
if ($t1) { break 3; }
F88::run(($l5 + 32) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F90::run(($l5 + 32) & 0xFFFFFFFF, $l3, $l4);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t2 = ($l8 === $l7);
if ($t2) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l9 === 256);
if ($t3) { break 3; }
F88::run(($l5 + 32) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t4 = __loadI32($l5 + 32);
$l2 = $t4;
__storeI32($l0, $l2);
$t5 = __loadI64($l5 + 48);
__storeI64($l0 + 16, $t5);
$t6 = __loadI64($l5 + 56);
$l8 = $t6;
$t7 = __loadI64($l5 + 40);
$l9 = $t7;
__storeI64($l0 + 8, ($l2) ? ((__ltu64($l8, $l9)) ? $l8 : $l9) : $l9);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
}
}
