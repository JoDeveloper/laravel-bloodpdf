<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F594 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l12 = 0;
$l13 = 0;
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l12 = __add64($l1, -1);
$l4 = $l4 + $l5;
$l13 = 0;
$l7 = $l7 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l13);
if ($t0) { break 1; }
$l13 = $l1;
break 3;
} while (false);
$l5 = 0.0;
do {
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = __loadF64((($l0 + 4294967280) & 0xFFFFFFFF));
$t3 = F152::run(0.0, $t2 - $l6);
$l5 = $t3;
} while (false);
$t4 = __loadF64($l0);
$t5 = $l2 + $l5;
$l5 = $t4;
$l2 = $t5 + $l5;
$t6 = (((int)(((((($l12 === $l13)) ? $l3 : (0.0)) + $l2) <= $l4))) === 0);
if ($t6) { break 2; }
$l13 = __add64($l13, 1);
$t7 = __loadF64((($l0 + 4294967280) & 0xFFFFFFFF));
$l6 = $l5 + $t7;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = ($l13 === 0);
if ($t8) { break 1; }
$t9 = $l10 & 1;
if ($t9) { break 3; }
$t10 = !__ltu64($l13, $l8);
if ($t10) { break 3; }
$t11 = __ltu64($l13, $l1);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = $l10 & 1;
if ($t12) { break 2; }
} while (false);
$l1 = -1;
break 2;
} while (false);
$l12 = (__ltu64(1, $l13)) ? $l13 : 1;
$t13 = !__ltu64($l12, $l1);
if ($t13) { break 1; }
$l1 = __sub64($l1, $l12);
$t14 = __ltu64($l1, $l9);
if ($t14) { break 2; }
break 3;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l1 = __sub64($l9, $l1);
do {
$t15 = (($l11 & 1) === 0);
if ($t15) { break 1; }
$t16 = !__ltu64($l8, $l13);
if ($t16) { break 2; }
$l13 = __sub64($l12, $l1);
$l13 = (__ltu64($l8, $l13)) ? $l13 : $l8;
$s0 = (__ltu64($l1, $l12)) ? ((__ltu64($l13, $l12)) ? $l13 : $l12) : $l8;
return $s0;
} while (false);
$t17 = !__ltu64($l1, $l12);
if ($t17) { break 1; }
$l13 = __sub64($l12, $l1);
$s0 = (__ltu64($l13, $l8)) ? $l12 : $l13;
return $s0;
} while (false);
return $l12;
}
}
