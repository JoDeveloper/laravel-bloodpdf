<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2703 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = !__ltu64($l5, $l2);
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t2 = ($t1 === 92);
if ($t2) { break 1; }
$l3 = __add64($l5, $l3);
$l6 = 13;
break 3;
} while (false);
$l7 = 0;
$t3 = !__ltu64($l4, $l5);
if ($t3) { break 3; }
$l6 = 6;
$t4 = F2619::run(($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l5, $l4));
$t5 = (($t4 & 1) === 0);
if ($t5) { break 2; }
break 3;
} while (false);
F48::run(1597138025, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 64, $l3);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, $l6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
}
}
