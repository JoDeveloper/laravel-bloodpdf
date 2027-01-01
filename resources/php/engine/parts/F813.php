<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F813 {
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
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = !__ltu64(15, $l5);
if ($t2) { break 1; }
$l6 = $l5 ^ -6884282663029611473;
$t3 = __loadI32($l0);
$l4 = ($l4) ? $l0 : $t3;
$t4 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$t5 = __loadI64($l4);
F20::run(($l1 + 32) & 0xFFFFFFFF, $l6 ^ $t4, 0, $t5 ^ -6884282663029611473, 0);
$l0 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = 16;
$t6 = __loadI64($l1 + 40);
$l2 = $t6;
$t7 = __loadI64($l1 + 32);
$l7 = $t7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l2 ^ $l7;
$l8 = __add64($l3, 8);
$t8 = __ltu64($l5, $l8);
if ($t8) { break 2; }
$t9 = __loadI64($l0);
F20::run(($l1 + 16) & 0xFFFFFFFF, ($t9 ^ $l2) ^ -6884282663029611473, 0, $l3 ^ $l6, 0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t10 = __loadI64($l1 + 24);
$l2 = $t10;
$t11 = __loadI64($l1 + 16);
$l7 = $t11;
$l3 = $l8;
continue 1;
}
} while (false);
$t12 = !__ltu64($l3, $l5);
if ($t12) { break 1; }
$t13 = __loadI64((((($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
F20::run($l1, ($t13 ^ $l2) ^ -6884282663029611473, 0, ($l5 ^ $l3) ^ -6884282663029611473, 0);
$t14 = __loadI64($l1 + 8);
$t15 = __loadI64($l1);
$l2 = $t14 ^ $t15;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l2;
}
}
