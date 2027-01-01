<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2649 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
do {
do {
do {
do {
do {
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), $l4);
if ($t1) { break 1; }
do {
$t2 = __ltu64(3, $l4);
if ($t2) { break 1; }
$t3 = ($l4 === 2);
if ($t3) { break 7; }
$l5 = 0;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U($l0);
$t5 = __loadI328U($l3);
$t6 = ($t4 !== $t5);
if ($t6) { break 6; }
$t7 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t8 = __loadI328U((($l3 + 1) & 0xFFFFFFFF));
$t9 = ($t7 !== $t8);
if ($t9) { break 6; }
$t10 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t11 = __loadI328U((($l3 + 2) & 0xFFFFFFFF));
$s0 = (int)(($t10 === $t11));
return $s0;
} while (false);
$t12 = __ltu64($l4, 9);
if ($t12) { break 2; }
do {
$t13 = !__ltu64($l4, 17);
if ($t13) { break 1; }
$t14 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = __loadI64($l3);
$t16 = ($t14 !== $t15);
if ($t16) { break 4; }
$t17 = __loadI64((((($l0 + (((__add64($l4, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t18 = __loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$s0 = (int)(($t17 === $t18));
return $s0;
} while (false);
$t19 = __loadI64((((($l0 + (((__add64($l4, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t20 = __loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = (int)(($t19 === $t20));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = (($l5 & 1) === 0);
if ($t21) { break 4; }
$t22 = __ltu64($l4, $l2);
if ($t22) { break 7; }
$l2 = __add64($l2, 8);
$t23 = __loadI64($l0);
$t24 = __loadI64($l3);
$l5 = (int)(($t23 === $t24));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F49::run(1392129244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t26 = __loadI32($l3);
$t27 = ($t25 === $t26);
if ($t27) { break 2; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t28 = __loadI32((((($l0 + (((__add64($l4, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t29 = __loadI32((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = (int)(($t28 === $t29));
} while (false);
$s0 = $l5;
return $s0;
} while (false);
return 1;
}
}
