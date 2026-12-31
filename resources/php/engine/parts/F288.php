<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F288 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F615::run(($l2 + 8) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t0 = __loadI64($l2 + 8);
$t1 = __loadI64($l2 + 16);
$t2 = F616::run($l1, 1, $t0, $t1);
$l3 = $t2;
$t3 = (((int)(($l3 === 0))) === 0);
if ($t3) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l4 = __add64($l3, 32);
$t4 = __ltu64($l4, $l3);
if ($t4) { break 2; }
$l5 = ($l4 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, $l5, 312);
__fill($__bloodpdfEngineM, $l5, 0, 312);
$l4 = $l1 & 65535;
$l5 = 1;
do {
$t5 = __loadI64(0 + 436040);
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$l6 = ($l3 & 0xFFFFFFFF);
$t7 = __loadI64((($l6 + 56) & 0xFFFFFFFF));
$t8 = ($t7 !== 5210476010630239315);
if ($t8) { break 1; }
$t9 = __loadI64($l6);
$l5 = (int)(!__ltu64($l4, $t9));
} while (false);
do {
$t10 = (($l1 & 68719411200) === 0);
if ($t10) { break 1; }
$t11 = ($l4 === 0);
if ($t11) { break 1; }
$t12 = $l5;
if ($t12) { break 1; }
$l4 = __add64($l3, ($l4 << (6 & 63)));
$t13 = __ltu64($l4, $l3);
if ($t13) { break 4; }
$l3 = __add64($l4, 40);
$t14 = __ltu64($l3, $l4);
if ($t14) { break 5; }
__storeI64((($l3 & 0xFFFFFFFF)), 437312);
__storeI64((($l4 & 0xFFFFFFFF)), ($l1 & -65536) | 2);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 312);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 336) & 0xFFFFFFFF;
return;
} while (false);
F38::run(526420697, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(24062195, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(24062195, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
