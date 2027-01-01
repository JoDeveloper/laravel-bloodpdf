<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2481 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l1 & 255;
$l7 = $l2 & 255;
F97::run(($l5 + 8) & 0xFFFFFFFF, __add64((__add64((__add64($l4, ($l6 << (8 & 63)))), ($l7 << (8 & 63)))), 48));
F98::run(($l5 + 8) & 0xFFFFFFFF, 1088232, 4);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F99::run(($l5 + 8) & 0xFFFFFFFF, $l1);
F99::run(($l5 + 8) & 0xFFFFFFFF, $l2);
F99::run(($l5 + 8) & 0xFFFFFFFF, 2);
F99::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 256);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 256);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 0);
F656::run(($l5 + 8) & 0xFFFFFFFF, 256);
$l8 = 0;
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
F99::run(($l5 + 8) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F214::run(($l5 + 8) & 0xFFFFFFFF, $l3, $l4);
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
F99::run(($l5 + 8) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t4 = __loadI64($l5 + 24);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l5 + 16);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l5 + 8);
__storeI64($l0, $t6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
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
