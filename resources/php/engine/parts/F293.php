<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F293 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F615::run($l2);
$t0 = __loadI64($l2);
$t1 = __loadI64($l2 + 8);
$t2 = F616::run($l0, 2, $t0, $t1);
$l3 = $t2;
F617::run((int)(($l3 !== 0)));
do {
do {
do {
$l4 = __add64($l3, 32);
$t3 = __ltu64($l4, $l3);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), $l1, 312);
$l4 = $l0 & 65535;
$l1 = 1;
do {
$t4 = __loadI64(0 + 436040);
$l3 = $t4;
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$l5 = ($l3 & 0xFFFFFFFF);
$t6 = __loadI64((($l5 + 56) & 0xFFFFFFFF));
$t7 = ($t6 !== 5210476010630239315);
if ($t7) { break 1; }
$t8 = __loadI64($l5);
$l1 = (int)(!__ltu64($l4, $t8));
} while (false);
do {
$t9 = (($l0 & 68719411200) === 0);
if ($t9) { break 1; }
$t10 = ($l4 === 0);
if ($t10) { break 1; }
$t11 = $l1;
if ($t11) { break 1; }
$l4 = __add64($l3, ($l4 << (6 & 63)));
$t12 = __ltu64($l4, $l3);
if ($t12) { break 3; }
$l3 = __add64($l4, 56);
$t13 = __ltu64($l3, $l4);
if ($t13) { break 4; }
$l1 = ($l4 & 0xFFFFFFFF);
do {
$t14 = __loadI64((($l3 & 0xFFFFFFFF)));
$t15 = ($t14 !== 4777280506600573010);
if ($t15) { break 1; }
__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
} while (false);
__storeI64($l1, ($l0 & -65536) | 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
F38::run(178801789, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1363945515, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1363945515, 42);
throw new \RuntimeException('wasm trap: unreachable');
}
}
