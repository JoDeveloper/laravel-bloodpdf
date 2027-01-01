<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2415 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64($l3, $l1);
if ($t0) { break 2; }
$t1 = F74::run($l2, 1, 2848388151);
$l4 = __sub64($l1, $l3);
$l4 = (__ltu64($l4, 65535)) ? $l4 : 65535;
$l5 = __add64($l4, $l3);
__storeI328($t1, (int)(!__ltu64($l5, $l1)));
$t2 = F74::run($l2, 1, 2848388151);
__storeI648($t2, $l4);
$t3 = F74::run($l2, 1, 2848388151);
__storeI648($t3, __shru64($l4, 8));
$t4 = F74::run($l2, 1, 2848388151);
$l6 = (($l4 & 0xFFFFFFFF)) ^ 65535;
__storeI328($t4, $l6);
$l7 = $l6 >> (8 & 31);
$l6 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = F74::run($l2, 1, 2848388151);
__storeI328($t5, $l7);
do {
$t6 = (((int)(($l4 === 0))) === 0);
if ($t6) { break 1; }
$l3 = $l5;
continue 3;
} while (false);
$l4 = __add64($l4, -1);
$t7 = __loadI328U($l6);
$l7 = $t7;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
}
}
