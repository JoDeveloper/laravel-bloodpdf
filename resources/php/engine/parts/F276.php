<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F276 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = __divu64($l1, 3);
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = __ltu64($l3, $l2);
if ($t0) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$l4 = (__ltu64($l1, $l3)) ? $l3 : $l1;
$l5 = ((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l6 = (0 - $l5) & 0xFFFFFFFF;
$l7 = $l0;
$l2 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === $l4);
if ($t2) { break 2; }
$l8 = __add64($l2, 1);
$t3 = __loadI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t3;
$l10 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = __ltu64($l2, $l3);
if ($t4) { break 2; }
$t5 = __loadI64($l10);
$l11 = $t5;
$t6 = !__ltu64($l9, $l11);
if ($t6) { break 2; }
$l2 = __sub64($l2, $l3);
__storeI64((($l10 + $l5) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + $l6) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l2 = $l8;
continue 1;
}
} while (false);
$l3 = __divu64($l3, 3);
continue 1;
}
} while (false);
return;
} while (false);
$l3 = __add64((__mul64($l3, 3)), 1);
continue 1;
}
}
}
