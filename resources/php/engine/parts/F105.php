<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F105 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l3 = $t0;
$t1 = __loadI64($l2 + 8);
$l4 = $t1;
$l5 = (int)(($l3 < -6917529027641081856));
$l4 = ($l5) ? ((__shru64($l3, 56)) & 31) : ((__ltu64($l4, 65535)) ? $l4 : 65535);
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l2);
$l2 = ($l5) ? $l2 : $t3;
$l6 = ($l0 + 72) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 80);
$l7 = $t4;
$l3 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$t6 = __loadI328U($l2);
$l5 = $t6;
$t7 = F74::run($l6, 1, 207963299);
__storeI328($t7, $l5);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t8 = F74::run(($l0 + 96) & 0xFFFFFFFF, 12, 207963299);
$l2 = $t8;
__storeI6416($l2 + 8, $l4);
__storeI6432($l2 + 4, $l7);
__storeI32($l2, $l1);
} while (false);
}
}
