<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2130 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l4 = 320;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l5 = 0;
$l6 = ($l3 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = $l6;
$l7 = $l1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l7 !== 0);
if ($t1) { break 1; }
$l7 = __add64($l1, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 1);
if ($t2) { break 4; }
$t3 = !__ltu64($l1, 41);
if ($t3) { break 10; }
$l7 = __add64($l7, -1);
$t4 = __loadI32($l6);
$l0 = $t4;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t5 = ($l0 === 0);
if ($t5) { continue 1; }
break 5;
}
} while (false);
$t6 = !__ltu64($l1, 41);
if ($t6) { break 7; }
$t7 = __loadI6432U($l0);
$l5 = ($l5 << (32 & 63)) | $t7;
$l8 = __divu64($l5, 1000000000);
__storeI6432($l0, $l8);
$l5 = __add64((__mul64($l8, -1000000000)), $l5);
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$l7 = 0;
$t8 = __ltu64($l5, 100000000);
if ($t8) { break 2; }
} while (false);
$l8 = __add64($l4, -9);
$t9 = !__ltu64($l8, 352);
if ($t9) { break 6; }
$l1 = __divu64($l5, 100000000);
__storeI328((($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l1 & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF);
$t10 = !__ltu64($l4, 353);
if ($t10) { break 7; }
$t11 = F1345::run(((__add64((__mul64($l1, 4194967296)), $l5)) & 0xFFFFFFFF));
__storeI64((((($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $t11 | 3472328296227680304);
$l4 = $l8;
$l1 = $l7;
continue 2;
} while (false);
$t12 = F2038::run($l5);
$l4 = __sub64($l4, $t12);
F2033::run($l2, 352, $l4, $l5);
$l1 = 0;
continue 1;
}
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F41::run(28269510, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(28269510, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(28269510, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(28269510, 111);
throw new \RuntimeException('wasm trap: unreachable');
}
}
