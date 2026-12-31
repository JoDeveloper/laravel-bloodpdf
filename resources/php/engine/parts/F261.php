<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F261 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
do {
$t0 = __loadI328U($l0 + 72);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 96);
$l3 = $t2;
$t3 = __loadI64($l0 + 88);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$l2 = ($l0 + 80) & 0xFFFFFFFF;
$l3 = 0;
$l0 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l3, $l4);
if ($t5) { break 2; }
F273::run($l1, $l2, $l3);
$t6 = __loadI64($l1 + 8);
$l5 = __add64($l3, $t6);
$t7 = __ltu64($l5, $l3);
if ($t7) { break 4; }
$t8 = __loadI32($l1);
$l0 = $t8;
$l3 = $l5;
continue 1;
}
} while (false);
$l2 = 0;
$t9 = ($l0 === 0);
if ($t9) { break 1; }
$t10 = F274::run($l0);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$t12 = F275::run($l0);
$l2 = $t12 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F38::run(524991548, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
