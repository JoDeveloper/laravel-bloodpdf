<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2581 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = __ltu64($l1, $l3);
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l2);
$l2 = $t2;
do {
$t3 = __ltu64(15, $l1);
if ($t3) { break 1; }
$t4 = F2588::run($l0, $l1, 0, $l1, $l2);
$s0 = $t4;
return $s0;
} while (false);
$t5 = F2644::run($l0, $l1, $l2);
$s0 = $t5;
return $s0;
} while (false);
$l4 = __sub64($l1, $l3);
do {
$l5 = __add64($l3, -4);
$t6 = __ltu64(4, $l5);
if ($t6) { break 1; }
do {
$t7 = __ltu64(30, $l4);
if ($t7) { break 1; }
$t8 = __loadI32($l2);
$t9 = __loadI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = F2645::run($l0, $l1, 0, $l5, $t8, $t9);
$s0 = $t10;
return $s0;
} while (false);
$t11 = F2646::run($l0, $l1, $l2, $l3);
$s0 = $t11;
return $s0;
} while (false);
do {
$t12 = __ltu64($l4, 31);
if ($t12) { break 1; }
$t13 = F2647::run($l0, $l1, $l2, $l3);
$s0 = $t13;
return $s0;
} while (false);
do {
$t14 = __ltu64(3, $l3);
if ($t14) { break 1; }
$t15 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$l6 = $t15;
$t16 = __loadI328U($l2);
$l7 = $t16;
do {
$t17 = ($l3 !== 2);
if ($t17) { break 1; }
$l3 = 0;
$l2 = $l7 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = __ltu64($l4, $l3);
if ($t18) { break 4; }
do {
$t19 = __loadI328U($l0);
$t20 = ($t19 !== $l2);
if ($t20) { break 1; }
$t21 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t22 = ($t21 !== ($l6 & 255));
if ($t22) { break 1; }
$s0 = $l3;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$l3 = 0;
$l7 = $l7 & 255;
$t23 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$l2 = $t23 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = __ltu64($l4, $l3);
if ($t24) { break 3; }
do {
$t25 = __loadI328U($l0);
$t26 = ($t25 !== $l7);
if ($t26) { break 1; }
$t27 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t28 = ($t27 !== ($l6 & 255));
if ($t28) { break 1; }
$t29 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t30 = ($t29 !== $l2);
if ($t30) { break 1; }
$s0 = $l3;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
do {
$t31 = ($l1 !== $l3);
if ($t31) { break 1; }
$t32 = F2648::run($l0, $l1, $l2, $l1);
$s0 = ($t32 & 1) ? 0 : $l1;
return $s0;
} while (false);
$t33 = F2649::run($l0, $l1, $l2, $l3);
$l1 = $t33;
} while (false);
return $l1;
}
}
