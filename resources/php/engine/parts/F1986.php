<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1986 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = (((int)(($l2 === 0))) === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t3 = __loadI32($l1);
$l1 = ($l3) ? $l1 : $t3;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l2 === 0))) === 0);
if ($t4) { break 1; }
$l4 = 1;
$l6 = $l5;
break 4;
} while (false);
$l4 = 0;
$t5 = __loadI328U($l1);
$l3 = $t5;
$t6 = (((($l3 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t6) { break 2; }
$l6 = 0;
$l7 = ((($l3 + 4294967248) & 0xFFFFFFFF)) & 255;
$t7 = __ltu64((__divu64(($l7 ^ -1), 10)), $l5);
if ($t7) { break 3; }
$l2 = __add64($l2, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64((__mul64($l5, 10)), $l7);
continue 1;
}
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
}
}
