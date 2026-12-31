<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2036 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
do {
do {
$l5 = __sub64($l1, $l2);
$t1 = !__ltu64($l5, $l4);
if ($t1) { break 1; }
$t2 = __ltu64($l5, 9);
if ($t2) { break 2; }
} while (false);
$l6 = ((((__add64($l4, $l2)) & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967294) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l1 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = __ltu64(9, $l3);
if ($t3) { break 1; }
$l1 = __add64($l1, -1);
$t4 = !__ltu64($l1, $l5);
if ($t4) { break 4; }
__storeI328((($l0 + (((__add64($l1, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l3 & 0xFFFFFFFF)) | 48);
break 4;
} while (false);
$l8 = __divu64($l3, 100);
$l9 = (__add64((__mul64($l8, -100)), $l3)) << (1 & 63);
do {
$l10 = __add64($l1, -2);
$t5 = !__ltu64($l10, $l5);
if ($t5) { break 1; }
$t6 = __loadI328U((((($l9 & 0xFFFFFFFF)) + 416832) & 0xFFFFFFFF));
__storeI328($l7, $t6);
} while (false);
do {
$t7 = !__ltu64((__add64($l1, -1)), $l5);
if ($t7) { break 1; }
$t8 = __loadI328U((((($l9 & 0xFFFFFFFF)) + 416833) & 0xFFFFFFFF));
__storeI328($l6, $t8);
} while (false);
$l7 = ($l7 + 4294967294) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967294) & 0xFFFFFFFF;
$l11 = (int)(__ltu64($l3, 100));
$l3 = $l8;
$l1 = $l10;
$t9 = ($l11 === 0);
if ($t9) { continue 1; }
break 3;
}
} while (false);
$l8 = __sub64($l4, $l5);
$t10 = !__ltu64($l8, 20);
if ($t10) { break 2; }
$t11 = __loadI64((((((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 406720) & 0xFFFFFFFF));
$t12 = F2039::run(((__divu64($l3, $t11)) & 0xFFFFFFFF));
$l3 = __shru64($t12, (__mul64($l5, 56)));
do {
$t13 = __ltu64($l5, 3);
if ($t13) { break 1; }
F2040::run($l0, $l1, $l2, $l3, $l5);
break 2;
} while (false);
$l7 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t14 = ($l5 !== 2);
if ($t14) { break 1; }
__storeI6416($l7, $l3);
break 2;
} while (false);
__storeI648($l7, $l3);
} while (false);
$s0 = __add64($l4, $l2);
return $s0;
} while (false);
F41::run(826492548, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
